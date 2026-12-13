<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use App\Services\RatingCalculationService;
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
}
