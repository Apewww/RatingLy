<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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

    public function test_member_can_update_profile_and_cannot_escalate_role(): void
    {
        $otherUser = User::create([
            'name' => 'Pengguna Lain',
            'email' => 'lain@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        // Wrong current password rejected when setting new password
        $this->actingAs($this->member)
            ->from('/profile')
            ->put('/profile', [
                'name' => 'Ridwan Diubah',
                'email' => 'ridwan@ratingly.test',
                'current_password' => 'salah-sekali',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])
            ->assertRedirect('/profile')
            ->assertSessionHasErrors('current_password');

        // Duplicate email rejected
        $this->actingAs($this->member)
            ->from('/profile')
            ->put('/profile', [
                'name' => 'Ridwan Diubah',
                'email' => $otherUser->email,
            ])
            ->assertSessionHasErrors('email');

        // Happy path: update name, email, and password while ignoring role tampering
        $this->actingAs($this->member)
            ->put('/profile', [
                'name' => 'Ridwan Updated',
                'email' => 'ridwan.updated@ratingly.test',
                'current_password' => 'password',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
                'role' => 'admin',
            ])
            ->assertRedirect('/profile')
            ->assertSessionHas('success');

        $this->member->refresh();
        $this->assertSame('Ridwan Updated', $this->member->name);
        $this->assertSame('ridwan.updated@ratingly.test', $this->member->email);
        $this->assertSame('member', $this->member->role);
        $this->assertTrue(Hash::check('passwordbaru123', $this->member->password));
    }

    public function test_auth_and_report_form_requests_validate_payloads_and_user_role_scope(): void
    {
        $this->post('/register', [
            'name' => 'Bad User',
            'email' => 'bukan-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->post('/login', [
            'email' => 'invalid-email',
            'password' => '',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->actingAs($this->member)
            ->postJson("/reviews/{$this->review->id}/report", [
                'reason' => '',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('reason');

        $this->assertCount(1, User::role('member')->whereKey($this->member->id)->get());
        $this->assertCount(0, User::role('admin')->whereKey($this->member->id)->get());
    }

    public function test_public_auth_and_admin_pages_reference_brand_favicon_assets(): void
    {
        $this->assertFileExists(public_path('favicon.svg'));
        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertFileExists(public_path('apple-touch-icon.png'));
        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));

        foreach (['/', '/places', '/login', '/register'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('favicon.svg?v=2', false)
                ->assertSee('favicon.ico?v=2', false);
        }

        $admin = User::create([
            'name' => 'Admin Favicon Check',
            'email' => 'admin-favicon@ratingly.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('favicon.svg?v=2', false)
            ->assertSee('favicon.ico?v=2', false);
    }

    public function test_production_environment_hides_quick_login_and_credential_prefill(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Akses Demo Cepat')
            ->assertSee('rafly@ratingly.com');

        $originalEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $this->get('/login')
                ->assertOk()
                ->assertDontSee('Akses Demo Cepat')
                ->assertDontSee('rafly@ratingly.com')
                ->assertDontSee('value="admin"', false);

            $this->withSession(['_token' => 'prod-csrf-token'])
                ->post('/quick-login', [
                    '_token' => 'prod-csrf-token',
                    'role' => 'admin',
                ])
                ->assertNotFound();
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }
}
