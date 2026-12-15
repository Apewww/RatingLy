<?php

namespace Tests\Feature;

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

    public function test_admin_can_update_place_details_and_gallery(): void
    {
        Storage::disk('public')->put('places/covers/current.jpg', 'cover');
        Storage::disk('public')->put('places/gallery/remove.jpg', 'old gallery');

        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Existing Place',
            'slug' => 'existing-place',
            'address' => 'Jl. Lama No. 1',
            'city' => 'Cimahi',
            'cover_image' => 'places/covers/current.jpg',
            'gallery' => ['places/gallery/remove.jpg'],
            'facilities' => ['Area Indoor'],
            'operational_hours' => '08.00 - 17.00',
        ]);

        $this->actingAs($this->admin)
            ->put("/admin/places/{$place->id}", [
                'category_id' => $this->category->id,
                'name' => 'Updated Place',
                'address' => 'Jl. Baru No. 2',
                'city' => 'Bandung',
                'price_range' => 'Rp 25.000 - 50.000',
                'operational_hours' => '09.00 - 21.00',
                'remove_gallery' => ['places/gallery/remove.jpg'],
                'gallery' => [
                    UploadedFile::fake()->create('new-gallery.jpg', 100, 'image/jpeg'),
                ],
            ])
            ->assertRedirect('/admin/places');

        $place->refresh();
        $this->assertSame('Updated Place', $place->name);
        $this->assertSame('updated-place', $place->slug);
        $this->assertSame('09.00 - 21.00', $place->operational_hours);
        $this->assertSame([], $place->facilities);
        $this->assertCount(1, $place->gallery);
        Storage::disk('public')->assertExists($place->cover_image);
        Storage::disk('public')->assertMissing('places/gallery/remove.jpg');
        Storage::disk('public')->assertExists($place->gallery[0]);
    }

    public function test_admin_can_delete_place_and_its_stored_photos(): void
    {
        Storage::disk('public')->put('places/covers/delete.jpg', 'cover');
        Storage::disk('public')->put('places/gallery/delete.jpg', 'gallery');

        $place = Place::create([
            'category_id' => $this->category->id,
            'name' => 'Place To Delete',
            'slug' => 'place-to-delete',
            'address' => 'Jl. Hapus No. 1',
            'cover_image' => 'places/covers/delete.jpg',
            'gallery' => ['places/gallery/delete.jpg'],
        ]);

        $this->actingAs($this->admin)
            ->delete("/admin/places/{$place->id}")
            ->assertRedirect('/admin/places');

        $this->assertDatabaseMissing('places', ['id' => $place->id]);
        Storage::disk('public')->assertMissing('places/covers/delete.jpg');
        Storage::disk('public')->assertMissing('places/gallery/delete.jpg');
    }

    public function test_member_cannot_access_admin_place_management(): void
    {
        $this->actingAs($this->member)
            ->get('/admin/places')
            ->assertForbidden();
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
            ->assertSee('Rasa')
            ->assertSee('Ulasan Komunitas');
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
}
