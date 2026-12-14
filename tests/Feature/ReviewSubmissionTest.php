<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Review;
use App\Models\ReviewMedia;
use App\Models\User;
use App\Services\RatingCalculationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReviewSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected User $member;

    protected User $otherMember;

    protected Place $place;

    private function fakePngFile(string $name = 'sample.png'): UploadedFile
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->member = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        $this->otherMember = User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        $category = Category::create([
            'name' => 'Coffee Shop & Cafe',
            'slug' => 'coffee-shop-cafe',
        ]);

        $this->place = Place::create([
            'category_id' => $category->id,
            'name' => 'Kopi Selasar Cimahi',
            'slug' => 'kopi-selasar-cimahi',
            'address' => 'Jl. Gandawijaya No. 88, Cimahi Tengah',
            'city' => 'Cimahi',
            'avg_rating' => 0.00,
            'total_reviews' => 0,
        ]);
    }

    public function test_guest_cannot_access_create_review_or_submit(): void
    {
        $this->get("/places/{$this->place->id}/reviews/create")->assertRedirect('/login');
        $this->post("/places/{$this->place->id}/reviews", [])->assertRedirect('/login');
    }

    public function test_modul_4_review_views_render_cleanly_and_enforce_receipt_authorization(): void
    {
        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Kopi enak, suasana tenang, Wi-Fi cepat dan stabil.',
            'overall_rating' => 4.5,
            'status' => 'unverified',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $review->id,
            'taste_score' => 4.5,
            'ambience_score' => 4.5,
            'wifi_socket_score' => 4.5,
            'price_value_score' => 4.5,
        ]);

        $this->get(route('places.reviews.index', $this->place))
            ->assertOk()
            ->assertSee($this->place->name)
            ->assertSee($review->content);

        $this->actingAs($this->member)
            ->get(route('places.reviews.create', $this->place))
            ->assertOk()
            ->assertSee('Tulis Ulasan Multi-Kriteria')
            ->assertSee('shadcn-slider');

        $this->actingAs($this->member)
            ->get(route('reviews.edit', $review))
            ->assertOk()
            ->assertSee('Perbarui Skor & Ulasan Anda');

        $this->actingAs($this->member)
            ->get(route('reviews.receipt', $review))
            ->assertOk()
            ->assertSee('Upload Bukti Struk Pembayaran');

        $this->actingAs($this->otherMember)
            ->get(route('reviews.receipt', $review))
            ->assertStatus(403);
    }

    public function test_member_can_submit_multi_criteria_review_with_place_photos(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->member)->post("/places/{$this->place->id}/reviews", [
            'taste_score' => 4.8,
            'ambience_score' => 4.5,
            'wifi_socket_score' => 4.2,
            'price_value_score' => 4.5,
            'content' => 'Tempatnya cozy banget buat nugas dan WFA di Cimahi.',
            'place_photos' => [$this->fakePngFile('interior.png')],
        ]);

        $review = Review::first();
        $this->assertNotNull($review);
        $response->assertRedirect(route('reviews.receipt', $review));

        // (4.8 + 4.5 + 4.2 + 4.5) / 4 = 4.5
        $this->assertEquals(4.5, (float) $review->overall_rating);
        $this->assertEquals('unverified', $review->status);
        $this->assertDatabaseHas('multi_criteria_scores', [
            'review_id' => $review->id,
            'taste_score' => 4.8,
            'wifi_socket_score' => 4.2,
        ]);
        $this->assertDatabaseHas('review_media', [
            'review_id' => $review->id,
            'media_type' => 'place_photo',
        ]);

        $this->place->refresh();
        $this->assertEquals(4.50, (float) $this->place->avg_rating);
        $this->assertEquals(1, $this->place->total_reviews);
    }

    public function test_member_can_upload_receipt_and_pending_review_is_excluded_from_place_average(): void
    {
        Storage::fake('public');

        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Wi-Fi stabil 40 Mbps dan banyak colokan listrik.',
            'overall_rating' => 4.5,
            'status' => 'unverified',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $review->id,
            'taste_score' => 4.5,
            'ambience_score' => 4.5,
            'wifi_socket_score' => 4.5,
            'price_value_score' => 4.5,
        ]);

        $response = $this->actingAs($this->member)->post("/reviews/{$review->id}/receipt", [
            'receipt' => $this->fakePngFile('struk.png'),
        ]);

        $response->assertRedirect(route('places.reviews.index', $this->place->id));
        $review->refresh();
        $this->assertEquals('pending', $review->status);
        $this->assertDatabaseHas('review_media', [
            'review_id' => $review->id,
            'media_type' => 'receipt',
            'status' => 'pending',
        ]);

        // Pending reviews are excluded until admin decision
        $this->place->refresh();
        $this->assertEquals(0.00, (float) $this->place->avg_rating);
        $this->assertEquals(0, $this->place->total_reviews);
    }

    public function test_other_member_cannot_edit_update_delete_or_upload_receipt_for_another_users_review(): void
    {
        Storage::fake('public');

        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan asli milik Budi Santoso untuk test otorisasi.',
            'overall_rating' => 4.0,
            'status' => 'unverified',
        ]);

        $this->actingAs($this->otherMember)->get("/reviews/{$review->id}/edit")->assertStatus(403);
        $this->actingAs($this->otherMember)->put("/reviews/{$review->id}", [
            'taste_score' => 1.0,
            'ambience_score' => 1.0,
            'wifi_socket_score' => 1.0,
            'price_value_score' => 1.0,
            'content' => 'Mencoba membajak ulasan milik pengguna lain.',
        ])->assertStatus(403);
        $this->actingAs($this->otherMember)->delete("/reviews/{$review->id}")->assertStatus(403);
        $this->actingAs($this->otherMember)->post("/reviews/{$review->id}/receipt", [
            'receipt' => $this->fakePngFile('fake.png'),
        ])->assertStatus(403);
    }

    public function test_owner_can_update_and_delete_own_review_recalculating_weighted_average(): void
    {
        $reviewVerified = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan verified berbobot 1.5x dengan skor sempurna.',
            'overall_rating' => 5.0,
            'status' => 'verified',
        ]);

        $reviewOwned = Review::create([
            'user_id' => $this->otherMember->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan awal Siti sebelum diubah nilainya.',
            'overall_rating' => 2.0,
            'status' => 'unverified',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $reviewOwned->id,
            'taste_score' => 2.0,
            'ambience_score' => 2.0,
            'wifi_socket_score' => 2.0,
            'price_value_score' => 2.0,
        ]);

        // Update Siti's unverified review to 3.0 -> weighted avg: (5.0*1.5 + 3.0*1.0) / 2.5 = 4.20
        $this->actingAs($this->otherMember)->put("/reviews/{$reviewOwned->id}", [
            'taste_score' => 3.0,
            'ambience_score' => 3.0,
            'wifi_socket_score' => 3.0,
            'price_value_score' => 3.0,
            'content' => 'Ulasan diperbarui dengan pengalaman kunjungan kedua.',
        ])->assertRedirect(route('places.reviews.index', $this->place->id));

        $this->place->refresh();
        $this->assertEquals(4.20, (float) $this->place->avg_rating);

        // Delete Siti's review -> only Budi's 5.0 verified remains
        $this->actingAs($this->otherMember)->delete("/reviews/{$reviewOwned->id}")
            ->assertRedirect(route('places.reviews.index', $this->place->id));

        $this->assertSoftDeleted('reviews', ['id' => $reviewOwned->id]);
        $this->place->refresh();
        $this->assertEquals(5.00, (float) $this->place->avg_rating);
        $this->assertEquals(1, $this->place->total_reviews);

        // Verify RatingCalculationService::weightFor directly
        $service = app(RatingCalculationService::class);
        $this->assertEquals(1.5, $service->weightFor($reviewVerified));
        $this->assertEquals(1.0, $service->weightFor($reviewOwned));
    }

    public function test_upload_receipt_rejects_invalid_mime_type_and_oversized_file(): void
    {
        Storage::fake('public');

        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan valid untuk uji validasi upload struk.',
            'overall_rating' => 4.0,
            'status' => 'unverified',
        ]);

        $this->actingAs($this->member)
            ->post("/reviews/{$review->id}/receipt", [
                'receipt' => UploadedFile::fake()->create('malware.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('receipt');

        $this->actingAs($this->member)
            ->post("/reviews/{$review->id}/receipt", [
                'receipt' => UploadedFile::fake()->create('oversized.png', 2500, 'image/png'),
            ])
            ->assertSessionHasErrors('receipt');
    }

    public function test_summarize_place_scores_computes_weighted_criteria_and_excludes_pending(): void
    {
        $verified = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan terverifikasi berbobot 1.5x untuk hitung 4 kriteria.',
            'overall_rating' => 4.5,
            'status' => 'verified',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $verified->id,
            'taste_score' => 5.0,
            'ambience_score' => 5.0,
            'wifi_socket_score' => 4.0,
            'price_value_score' => 4.0,
        ]);

        $unverified = Review::create([
            'user_id' => $this->otherMember->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan reguler berbobot 1.0x untuk pembanding kriteria.',
            'overall_rating' => 2.0,
            'status' => 'unverified',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $unverified->id,
            'taste_score' => 2.0,
            'ambience_score' => 2.0,
            'wifi_socket_score' => 2.0,
            'price_value_score' => 2.0,
        ]);

        $pending = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan pending yang tidak boleh masuk perhitungan skor.',
            'overall_rating' => 1.0,
            'status' => 'pending',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $pending->id,
            'taste_score' => 1.0,
            'ambience_score' => 1.0,
            'wifi_socket_score' => 1.0,
            'price_value_score' => 1.0,
        ]);

        $summary = app(RatingCalculationService::class)->summarizePlaceScores($this->place);

        $this->assertEquals(3.50, $summary['overall']);
        $this->assertEquals(3.8, $summary['criteria']['taste']);
        $this->assertEquals(3.2, $summary['criteria']['wifi_socket']);
        $this->assertEquals(1, $summary['verified_count']);
        $this->assertEquals(1, $summary['unverified_count']);
        $this->assertEquals(1, $summary['pending_count']);
        $this->assertEquals(50, $summary['verified_pct']);
        $this->assertEquals(2.5, $summary['total_weight']);
    }

    public function test_reviews_index_supports_filter_and_sort_without_lazy_loading(): void
    {
        $verified = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan verified dengan upvote terbanyak di kafe ini.',
            'overall_rating' => 4.2,
            'status' => 'verified',
        ]);
        $verified->upvotes()->create(['user_id' => $this->member->id]);

        Review::create([
            'user_id' => $this->otherMember->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan reguler belum verified tetapi rating tinggi.',
            'overall_rating' => 4.9,
            'status' => 'unverified',
        ]);

        Model::preventLazyLoading(true);
        try {
            $this->actingAs($this->member)
                ->get(route('places.reviews.index', [$this->place, 'status' => 'verified', 'sort' => 'helpful']))
                ->assertOk()
                ->assertSee($verified->content)
                ->assertDontSee('Ulasan reguler belum verified');

            $this->actingAs($this->member)
                ->get(route('places.reviews.index', [$this->place, 'sort' => 'highest']))
                ->assertOk()
                ->assertSeeInOrder(['Ulasan reguler belum verified', $verified->content]);
        } finally {
            Model::preventLazyLoading(false);
        }
    }

    public function test_editing_verified_review_resets_status_for_reverification_and_recalculates(): void
    {
        $withReceipt = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan awal sudah verified lengkap dengan bukti struk.',
            'overall_rating' => 5.0,
            'status' => 'verified',
            'verified_by' => $this->otherMember->id,
            'verified_at' => now(),
        ]);
        MultiCriteriaScore::create([
            'review_id' => $withReceipt->id,
            'taste_score' => 5.0,
            'ambience_score' => 5.0,
            'wifi_socket_score' => 5.0,
            'price_value_score' => 5.0,
        ]);
        ReviewMedia::create([
            'review_id' => $withReceipt->id,
            'media_type' => 'receipt',
            'file_path' => 'receipts/old-receipt.png',
            'status' => 'verified',
        ]);

        $this->actingAs($this->member)->put("/reviews/{$withReceipt->id}", [
            'taste_score' => 4.0,
            'ambience_score' => 4.0,
            'wifi_socket_score' => 4.0,
            'price_value_score' => 4.0,
            'content' => 'Ulasan diedit ulang setelah kunjungan kedua bersama teman.',
        ])->assertRedirect(route('places.reviews.index', $this->place->id));

        $withReceipt->refresh();
        $this->assertEquals('pending', $withReceipt->status);
        $this->assertNull($withReceipt->verified_by);
        $this->assertNull($withReceipt->verified_at);
        $this->assertDatabaseHas('review_media', [
            'review_id' => $withReceipt->id,
            'media_type' => 'receipt',
            'status' => 'pending',
        ]);

        $this->place->refresh();
        $this->assertEquals(0.00, (float) $this->place->avg_rating);
        $this->assertEquals(0, $this->place->total_reviews);

        $withoutReceipt = Review::create([
            'user_id' => $this->otherMember->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan verified tanpa media struk untuk uji fallback.',
            'overall_rating' => 5.0,
            'status' => 'verified',
        ]);
        $this->actingAs($this->otherMember)->put("/reviews/{$withoutReceipt->id}", [
            'taste_score' => 3.5,
            'ambience_score' => 3.5,
            'wifi_socket_score' => 3.5,
            'price_value_score' => 3.5,
            'content' => 'Edit ulasan tanpa struk harus kembali ke status unverified.',
        ])->assertRedirect(route('places.reviews.index', $this->place->id));

        $this->assertEquals('unverified', $withoutReceipt->fresh()->status);
    }

    public function test_owner_can_remove_existing_photos_and_cannot_exceed_four_photos_on_update(): void
    {
        Storage::fake('public');

        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan dengan tiga foto tempat yang siap diperbarui.',
            'overall_rating' => 4.0,
            'status' => 'unverified',
        ]);
        $paths = [
            $this->fakePngFile('p1.png')->store('place-photos', 'public'),
            $this->fakePngFile('p2.png')->store('place-photos', 'public'),
            $this->fakePngFile('p3.png')->store('place-photos', 'public'),
        ];
        $media = collect($paths)->map(fn (string $path) => ReviewMedia::create([
            'review_id' => $review->id,
            'media_type' => 'place_photo',
            'file_path' => $path,
            'status' => 'unverified',
        ]));

        // 3 existing + 2 new = 5 (> 4) must fail validation
        $this->actingAs($this->member)->put("/reviews/{$review->id}", [
            'taste_score' => 4.0,
            'ambience_score' => 4.0,
            'wifi_socket_score' => 4.0,
            'price_value_score' => 4.0,
            'content' => 'Mencoba upload melebihi kuota 4 foto total pada ulasan.',
            'place_photos' => [$this->fakePngFile('n1.png'), $this->fakePngFile('n2.png')],
        ])->assertSessionHasErrors('place_photos');

        // Remove 1 existing + add 2 new = 4 total must succeed
        $removed = $media->first();
        $this->actingAs($this->member)->put("/reviews/{$review->id}", [
            'taste_score' => 4.5,
            'ambience_score' => 4.5,
            'wifi_socket_score' => 4.5,
            'price_value_score' => 4.5,
            'content' => 'Foto lama dihapus satu dan ditambah dua foto baru yang jelas.',
            'remove_media_ids' => [$removed->id],
            'place_photos' => [$this->fakePngFile('n1.png'), $this->fakePngFile('n2.png')],
        ])->assertRedirect(route('places.reviews.index', $this->place->id));

        $this->assertDatabaseMissing('review_media', ['id' => $removed->id]);
        Storage::disk('public')->assertMissing($removed->file_path);
        $this->assertEquals(4, $review->media()->where('media_type', 'place_photo')->count());
    }
}
