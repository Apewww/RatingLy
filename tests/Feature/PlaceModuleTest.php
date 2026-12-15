<?php

namespace Tests\Feature;

use App\Http\Controllers\PlaceDetailController;
use App\Models\Category;
use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlaceModuleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $member;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::create([
            'name' => 'Admin Modul 3',
            'email' => 'admin-module-3@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->member = User::create([
            'name' => 'Member Modul 3',
            'email' => 'member-module-3@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        $this->category = Category::create([
            'name' => 'Coffee Shop',
            'slug' => 'coffee-shop',
        ]);
    }

    public function test_admin_can_create_place_with_profile_details(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/places', [
            'category_id' => $this->category->id,
            'name' => 'Titik Temu Cimahi',
            'address' => 'Jl. Jenderal Sudirman No. 10',
            'city' => 'Cimahi',
            'description' => 'Tempat nyaman untuk bekerja.',
            'latitude' => '-6.886800',
            'longitude' => '107.537800',
            'price_range' => 'Rp 20.000 - 50.000',
            'operational_hours' => '08.00 - 22.00 WIB',
            'phone' => '081234567890',
            'facilities' => ['Wi-Fi Cepat', 'Stopkontak Tersedia'],
            'cover_image' => UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg'),
            'gallery' => [
                UploadedFile::fake()->create('gallery-1.jpg', 100, 'image/jpeg'),
            ],
        ]);

        $response->assertRedirect('/admin/places');

        $place = Place::where('name', 'Titik Temu Cimahi')->firstOrFail();
        $this->assertEquals('-6.88680000', (string) $place->latitude);
        $this->assertEquals('107.53780000', (string) $place->longitude);
        $this->assertEquals(['Wi-Fi Cepat', 'Stopkontak Tersedia'], $place->facilities);
        $this->assertCount(1, $place->gallery);
        Storage::disk('public')->assertExists($place->cover_image);
    }

    public function test_place_profile_shows_details_and_criteria_scores(): void
    {
        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Coffee Profile',
            'slug' => 'coffee-profile',
            'address' => 'Jl. Test No. 1',
            'city' => 'Cimahi',
            'description' => 'Profil lengkap tempat.',
            'latitude' => '-6.886800',
            'longitude' => '107.537800',
            'price_range' => 'Rp 15.000 - 40.000',
            'operational_hours' => '09.00 - 21.00',
            'facilities' => ['Wi-Fi Cepat'],
            'avg_rating' => 4.25,
            'avg_total_score' => 4.25,
            'total_reviews' => 1,
        ]);

        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $place->id,
            'content' => 'Ulasan lengkap.',
            'overall_rating' => 4.3,
            'status' => 'verified',
        ]);

        MultiCriteriaScore::create([
            'review_id' => $review->id,
            'taste_score' => 4.5,
            'ambience_score' => 4.0,
            'wifi_socket_score' => 4.5,
            'price_value_score' => 4.0,
        ]);

        $this->get("/places/{$place->id}")
            ->assertOk()
            ->assertSee('Coffee Profile')
            ->assertSee('Jl. Test No. 1')
            ->assertSee('09.00 - 21.00')
            ->assertSee('Wi-Fi Cepat')
            ->assertSee('Rasa');
    }

    public function test_adding_verified_and_unverified_reviews_recalculates_place_score(): void
    {
        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Score Place',
            'slug' => 'score-place',
            'address' => 'Jl. Score',
            'city' => 'Cimahi',
            'avg_rating' => 0,
            'avg_total_score' => 0,
            'total_reviews' => 0,
        ]);

        Review::create([
            'user_id' => $this->member->id,
            'place_id' => $place->id,
            'content' => 'Verified',
            'overall_rating' => 5.0,
            'status' => 'verified',
        ]);

        Review::create([
            'user_id' => $this->member->id,
            'place_id' => $place->id,
            'content' => 'Unverified',
            'overall_rating' => 3.0,
            'status' => 'unverified',
        ]);

        $place->refresh();
        $this->assertEquals(4.20, (float) $place->avg_total_score);
        $this->assertEquals(2, $place->total_reviews);
    }

    public function test_member_can_toggle_place_bookmark(): void
    {
        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Bookmark Place',
            'slug' => 'bookmark-place',
            'address' => 'Jl. Bookmark',
            'city' => 'Cimahi',
        ]);

        $this->actingAs($this->member)
            ->post("/places/{$place->id}/bookmark")
            ->assertRedirect();

        $this->assertDatabaseHas('bookmarks', [
            'user_id' => $this->member->id,
            'place_id' => $place->id,
        ]);

        $this->actingAs($this->member)
            ->post("/places/{$place->id}/bookmark")
            ->assertRedirect();

        $this->assertDatabaseMissing('bookmarks', [
            'user_id' => $this->member->id,
            'place_id' => $place->id,
        ]);
    }

    public function test_non_admin_cannot_access_admin_place_management(): void
    {
        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Place Guard',
            'slug' => 'place-guard',
            'address' => 'Jl. Guard',
            'city' => 'Cimahi',
        ]);

        $this->actingAs($this->member)->get('/admin/places')->assertStatus(403);
        $this->actingAs($this->member)->post('/admin/places', [])->assertStatus(403);
        $this->actingAs($this->member)->put("/admin/places/{$place->id}", [])->assertStatus(403);
        $this->actingAs($this->member)->delete("/admin/places/{$place->id}")->assertStatus(403);
    }

    public function test_admin_can_update_place_replace_cover_and_remove_gallery_photos(): void
    {
        $oldCover = UploadedFile::fake()->create('old-cover.jpg', 100, 'image/jpeg')->store('places/covers', 'public');
        $keepGallery = UploadedFile::fake()->create('keep.jpg', 100, 'image/jpeg')->store('places/gallery', 'public');
        $removeGallery = UploadedFile::fake()->create('remove.jpg', 100, 'image/jpeg')->store('places/gallery', 'public');

        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Kopi Lama',
            'slug' => 'kopi-lama',
            'address' => 'Jl. Lama No. 1',
            'city' => 'Bandung',
            'price_range' => 'Rp 15.000 - 30.000',
            'cover_image' => $oldCover,
            'gallery' => [$keepGallery, $removeGallery],
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/places/{$place->id}", [
            'category_id' => $this->category->id,
            'name' => 'Kopi Diperbarui',
            'address' => 'Jl. Baru No. 2',
            'city' => 'Cimahi',
            'description' => 'Sudah direnovasi.',
            'latitude' => '-6.885000',
            'longitude' => '107.535000',
            'price_range' => 'Rp 25.000 - 50.000',
            'operational_hours' => '09.00 - 23.00 WIB',
            'phone' => '081111222333',
            'facilities' => ['Wi-Fi Cepat', 'AC'],
            'cover_image' => UploadedFile::fake()->create('new-cover.webp', 120, 'image/webp'),
            'remove_gallery' => [$removeGallery],
            'gallery' => [
                UploadedFile::fake()->create('added-gallery.png', 120, 'image/png'),
            ],
        ]);

        $response->assertRedirect('/admin/places');

        $place->refresh();
        $this->assertEquals('Kopi Diperbarui', $place->name);
        $this->assertEquals('09.00 - 23.00 WIB', $place->operational_hours);
        $this->assertEquals(['Wi-Fi Cepat', 'AC'], $place->facilities);
        $this->assertNotEquals($oldCover, $place->cover_image);
        Storage::disk('public')->assertMissing($oldCover);
        Storage::disk('public')->assertMissing($removeGallery);
        Storage::disk('public')->assertExists($place->cover_image);
        Storage::disk('public')->assertExists($keepGallery);
        $this->assertCount(2, $place->gallery);
        $this->assertContains($keepGallery, $place->gallery);
    }

    public function test_admin_can_delete_place_and_clean_stored_images(): void
    {
        $cover = UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg')->store('places/covers', 'public');
        $gallery = UploadedFile::fake()->create('gallery.jpg', 100, 'image/jpeg')->store('places/gallery', 'public');

        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Tempat Dihapus',
            'slug' => 'tempat-dihapus',
            'address' => 'Jl. Hapus No. 9',
            'city' => 'Bandung',
            'cover_image' => $cover,
            'gallery' => [$gallery],
        ]);

        $this->actingAs($this->admin)
            ->delete("/admin/places/{$place->id}")
            ->assertRedirect('/admin/places');

        $this->assertDatabaseMissing('places', ['id' => $place->id]);
        Storage::disk('public')->assertMissing($cover);
        Storage::disk('public')->assertMissing($gallery);
    }

    public function test_place_detail_excludes_pending_reviews_from_weighted_criteria_summary(): void
    {
        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Detail Weighted Place',
            'slug' => 'detail-weighted-place',
            'address' => 'Jl. Detail No. 7',
            'city' => 'Bandung',
            'facilities' => ['Wi-Fi Cepat'],
            'avg_rating' => 5.00,
            'avg_total_score' => 5.00,
            'total_reviews' => 1,
        ]);

        $verified = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $place->id,
            'content' => 'Sempurna.',
            'overall_rating' => 5.0,
            'status' => 'verified',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $verified->id,
            'taste_score' => 5.0,
            'ambience_score' => 5.0,
            'wifi_socket_score' => 5.0,
            'price_value_score' => 5.0,
        ]);

        $pendingAuthor = User::create([
            'name' => 'Pending User',
            'email' => 'pending-user@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);
        $pending = Review::create([
            'user_id' => $pendingAuthor->id,
            'place_id' => $place->id,
            'content' => 'Masih pending.',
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

        $response = $this->get("/places/{$place->id}")->assertOk();
        $this->assertEquals(1, $response->viewData('totalReviews'));
        $this->assertEquals(100, $response->viewData('verifiedPercentage'));
        $this->assertEquals(5.0, $response->viewData('criteriaAverages')['taste']);
    }

    public function test_place_detail_route_uses_place_detail_controller_and_filters_reviews(): void
    {
        $route = app('router')->getRoutes()->getByName('places.show');
        $this->assertNotNull($route);
        $this->assertEquals(PlaceDetailController::class, $route->getControllerClass());

        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Kafe Remaster UI',
            'slug' => 'kafe-remaster-ui',
            'address' => 'Jl. Remaster No. 3',
            'city' => 'Bandung',
        ]);

        Review::create([
            'user_id' => $this->member->id,
            'place_id' => $place->id,
            'content' => 'Ulasan verified remaster.',
            'overall_rating' => 4.5,
            'status' => 'verified',
        ]);

        $other = User::create([
            'name' => 'Other User',
            'email' => 'other@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);
        Review::create([
            'user_id' => $other->id,
            'place_id' => $place->id,
            'content' => 'Ulasan pending tersembunyi dari filter verified.',
            'overall_rating' => 2.0,
            'status' => 'pending',
        ]);

        $this->get("/places/{$place->id}?status=verified")
            ->assertOk()
            ->assertSee('Kafe Remaster UI')
            ->assertSee('Ulasan verified remaster.')
            ->assertDontSee('Ulasan pending tersembunyi dari filter verified.')
            ->assertDontSee('★');
    }

    public function test_admin_places_views_render_and_reject_invalid_cover_upload(): void
    {
        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Spot Kelola Admin',
            'slug' => 'spot-kelola-admin',
            'address' => 'Jl. Admin No. 5',
            'city' => 'Cimahi',
        ]);

        $this->actingAs($this->admin)->get('/admin/places')->assertOk()->assertSee('Spot Kelola Admin');
        $this->actingAs($this->admin)->get('/admin/places/create')->assertOk();
        $this->actingAs($this->admin)->get("/admin/places/{$place->id}/edit")->assertOk()->assertSee('Spot Kelola Admin');

        $this->actingAs($this->admin)->post('/admin/places', [
            'category_id' => $this->category->id,
            'name' => 'Tempat Invalid File',
            'address' => 'Jl. Test',
            'city' => 'Bandung',
            'price_range' => 'Rp 20.000 - 40.000',
            'cover_image' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('cover_image');
    }

    public function test_admin_update_place_allows_blank_city_without_sql_error(): void
    {
        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Kota Fallback',
            'slug' => 'kota-fallback',
            'address' => 'Jl. Kota No. 1',
            'city' => 'Bandung',
            'price_range' => 'Rp 15.000 - 30.000',
        ]);

        $this->actingAs($this->admin)->put("/admin/places/{$place->id}", [
            'category_id' => $this->category->id,
            'name' => 'Kota Fallback',
            'address' => 'Jl. Kota No. 1',
            'city' => '',
            'price_range' => 'Rp 15.000 - 30.000',
        ])->assertRedirect('/admin/places');

        $place->refresh();
        $this->assertEquals('Bandung', $place->city);
    }

    public function test_place_detail_displays_computed_overall_score_even_when_stored_column_differs(): void
    {
        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Stale Stored Score Place',
            'slug' => 'stale-stored-score-place',
            'address' => 'Jl. Stale No. 1',
            'city' => 'Bandung',
            'avg_rating' => 1.00,
            'avg_total_score' => 1.00,
            'total_reviews' => 1,
        ]);

        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $place->id,
            'content' => 'Ulasan terhitung.',
            'overall_rating' => 4.6,
            'status' => 'verified',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $review->id,
            'taste_score' => 4.6,
            'ambience_score' => 4.6,
            'wifi_socket_score' => 4.6,
            'price_value_score' => 4.6,
        ]);

        $response = $this->get("/places/{$place->id}")->assertOk();
        $this->assertEquals(4.6, (float) $response->viewData('overallRating'));
        $response->assertSee('4.60');
    }

    public function test_place_resolves_local_public_images_and_protects_them_on_delete(): void
    {
        $admin = User::create([
            'name' => 'Seed Image Guard Admin',
            'email' => 'guard-admin@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $relativePath = 'images/places/test-seed-guard.png';
        $diskPath = public_path($relativePath);
        if (! is_dir(dirname($diskPath))) {
            mkdir(dirname($diskPath), 0777, true);
        }
        file_put_contents($diskPath, 'seed-image-bytes');

        try {
            $place = Place::create([
                'category_id' => $this->category->id,
                'name' => 'Resto Aset Lokal',
                'slug' => 'resto-aset-lokal',
                'address' => 'Jl. Lokal No. 10',
                'city' => 'Bandung',
                'cover_image' => $relativePath,
                'gallery' => [$relativePath],
            ]);

            $this->assertSame(asset($relativePath), $place->cover_image_url);
            $this->assertSame([asset($relativePath)], $place->gallery_urls);

            $this->get("/places/{$place->id}")
                ->assertOk()
                ->assertSee(asset($relativePath), false);

            $this->actingAs($admin)
                ->delete("/admin/places/{$place->id}")
                ->assertRedirect('/admin/places');

            $this->assertDatabaseMissing('places', ['id' => $place->id]);
            $this->assertFileExists($diskPath);
        } finally {
            @unlink($diskPath);
        }
    }

    public function test_place_detail_prefers_google_maps_url_over_coordinate_fallback(): void
    {
        $admin = User::create([
            'name' => 'Admin Maps URL',
            'email' => 'maps-admin@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post('/admin/places', [
            'category_id' => $this->category->id,
            'name' => 'Resto CID Akurat',
            'address' => 'Jl. Akurat No. 1',
            'city' => 'Bandung',
            'latitude' => '-6.917500',
            'longitude' => '107.619100',
            'google_maps_url' => 'https://maps.google.com/maps?cid=99887766',
            'price_range' => 'Rp 25.000 - 50.000',
            'cover_image' => UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg'),
        ]);
        $response->assertRedirect('/admin/places');

        $place = Place::where('name', 'Resto CID Akurat')->firstOrFail();
        $this->assertSame('https://maps.google.com/maps?cid=99887766', $place->maps_url);

        $this->get("/places/{$place->id}")
            ->assertOk()
            ->assertSee('href="https://maps.google.com/maps?cid=99887766"', false)
            ->assertDontSee('https://www.google.com/maps?q=-6.9175', false);
    }

    public function test_place_detail_supports_both_slug_and_id_binding(): void
    {
        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Kedai Slug Uji',
            'slug' => 'kedai-slug-uji',
            'address' => 'Jl. Slug No. 88',
            'city' => 'Bandung',
        ]);

        $this->get("/places/{$place->id}")->assertOk()->assertSee('Kedai Slug Uji');
        $this->get("/places/{$place->slug}")->assertOk()->assertSee('Kedai Slug Uji');
        $this->get('/places/tidak-pernah-ada')->assertNotFound();
    }

    public function test_admin_places_index_filters_by_search_keyword_and_category(): void
    {
        $secondCat = Category::create([
            'name' => 'Resto Sunda Uji',
            'slug' => 'resto-sunda-uji',
        ]);

        Place::create([
            'category_id' => $this->category->id,
            'name' => 'Kopi Nusantara Surabaya',
            'slug' => 'kopi-nusantara-surabaya',
            'address' => 'Jl. Tunjungan No. 1',
            'city' => 'Surabaya',
        ]);

        Place::create([
            'category_id' => $secondCat->id,
            'name' => 'Warung Sunda Bandung',
            'slug' => 'warung-sunda-bandung',
            'address' => 'Jl. Dago No. 2',
            'city' => 'Bandung',
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/places?q=Surabaya&category='.$this->category->id)
            ->assertOk()
            ->assertSee('Kopi Nusantara Surabaya')
            ->assertDontSee('Warung Sunda Bandung');
    }
}
