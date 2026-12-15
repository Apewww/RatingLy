<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberInteractionTest extends TestCase
{
    use RefreshDatabase;

    protected User $member;

    protected Place $place;

    protected Review $review;

    protected function setUp(): void
    {
        parent::setUp();

        $this->member = User::create([
            'name' => 'Ridwan Member',
            'email' => 'ridwan@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        $category = Category::create([
            'name' => 'Coffee Shop',
            'slug' => 'coffee-shop',
        ]);

        $this->place = Place::create([
            'category_id' => $category->id,
            'name' => 'Kopi Selasar Cimahi',
            'slug' => 'kopi-selasar-cimahi',
            'address' => 'Jl. Gandawijaya No. 88',
            'city' => 'Cimahi',
            'avg_rating' => 4.50,
            'avg_total_score' => 4.50,
            'total_reviews' => 1,
        ]);

        $this->review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Tempat nugas nyaman dan Wi-Fi kencang.',
            'overall_rating' => 4.5,
            'status' => 'verified',
        ]);
    }

    public function test_guest_can_view_home_and_register_as_member_only(): void
    {
        $this->get('/')->assertOk()->assertSee('RatingLy');
        $this->get('/register')->assertOk();

        $response = $this->post('/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@ratingly.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'baru@ratingly.test',
            'role' => 'member',
        ]);
    }

    public function test_role_middleware_protects_member_routes_from_guests(): void
    {
        $this->get('/profile')->assertRedirect('/login');
        $this->get('/bookmarks')->assertRedirect('/login');
        $this->postJson("/reviews/{$this->review->id}/upvote")->assertStatus(401);
    }

    public function test_member_can_view_profile_and_toggle_bookmark(): void
    {
        $this->actingAs($this->member)->get('/profile')->assertOk()->assertSee('Ridwan Member');
        $this->actingAs($this->member)->get('/bookmarks')->assertOk();

        $this->actingAs($this->member)
            ->postJson("/places/{$this->place->id}/bookmark")
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 1, 'active' => true]);

        $this->actingAs($this->member)
            ->get('/bookmarks')
            ->assertOk()
            ->assertSee('Kopi Selasar Cimahi');

        $this->actingAs($this->member)
            ->postJson("/places/{$this->place->id}/bookmark")
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 0, 'active' => false]);
    }

    public function test_member_can_toggle_upvote_once_and_report_review(): void
    {
        $this->actingAs($this->member)
            ->postJson("/reviews/{$this->review->id}/upvote")
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 1, 'active' => true]);

        $this->assertDatabaseCount('upvotes', 1);

        $this->actingAs($this->member)
            ->postJson("/reviews/{$this->review->id}/upvote")
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 0, 'active' => false]);

        $this->assertDatabaseCount('upvotes', 0);

        $this->actingAs($this->member)
            ->postJson("/reviews/{$this->review->id}/report", [
                'reason' => 'Spam atau Promosi Berlebihan',
                'notes' => 'Link promosi mencurigakan',
            ])
            ->assertCreated()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('reports', [
            'review_id' => $this->review->id,
            'user_id' => $this->member->id,
            'status' => 'pending',
        ]);
    }

    public function test_auth_pages_use_vite_only_without_removed_assets_or_cdn_lucide(): void
    {
        foreach (['/login', '/register'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertDontSee('admin-ratingly.css')
                ->assertDontSee('admin-icons.js')
                ->assertDontSee('unpkg.com/lucide');
        }
    }

    public function test_authenticated_desktop_navbar_omits_duplicate_bookmarks_and_profile_links(): void
    {
        $html = $this->actingAs($this->member)->get('/places')->assertOk()->getContent();

        preg_match('/<nav[^>]*aria-label="Navigasi utama"[^>]*>.*?<\/nav>/s', $html, $matches);
        $this->assertNotEmpty($matches, 'Desktop nav landmark must exist.');

        $desktopNav = $matches[0];
        $this->assertStringContainsString('Beranda', $desktopNav);
        $this->assertStringContainsString('Katalog', $desktopNav);
        $this->assertStringNotContainsString('Tersimpan', $desktopNav);
        $this->assertStringNotContainsString('Profil', $desktopNav);

        $this->assertStringContainsString('Profil &amp; Ulasan Saya', $html);
        $this->assertStringContainsString('Tempat Tersimpan', $html);
    }
}
