<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Report;
use App\Models\Review;
use App\Models\ReviewMedia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModerationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $member;

    protected Place $place;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Reqi',
            'email' => 'admin@ratingly.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->member = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        $category = Category::create([
            'name' => 'Cafe Cimahi',
            'slug' => 'cafe-cimahi',
        ]);

        $this->place = Place::create([
            'category_id' => $category->id,
            'name' => 'Kopi Selasar',
            'slug' => 'kopi-selasar',
            'address' => 'Jl. Gandawijaya No. 88',
            'city' => 'Cimahi',
            'avg_rating' => 0.00,
            'total_reviews' => 0,
        ]);
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_member_is_forbidden_from_accessing_admin(): void
    {
        $response = $this->actingAs($this->member)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_admin_can_access_dashboard_and_see_accurate_stats(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Ringkasan &amp; Dashboard Moderasi', false);
        $response->assertSee('Tempat Kuliner');
        $response->assertSee('Validasi Pending');
    }

    public function test_admin_can_approve_pending_review_and_recalculate_weighted_rating(): void
    {
        // Review A: 5.0 (pending with receipt)
        $reviewA = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Kopi mantap sekali',
            'overall_rating' => 5.0,
            'status' => 'pending',
        ]);
        MultiCriteriaScore::create([
            'review_id' => $reviewA->id,
            'taste_score' => 5.0,
            'ambience_score' => 5.0,
            'wifi_socket_score' => 5.0,
            'price_value_score' => 5.0,
        ]);
        ReviewMedia::create([
            'review_id' => $reviewA->id,
            'media_type' => 'receipt',
            'file_path' => 'receipts/sample-receipt-1.svg',
            'status' => 'pending',
        ]);

        // Review B: 3.0 (already unverified, weight 1)
        Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Biasa saja',
            'overall_rating' => 3.0,
            'status' => 'unverified',
        ]);

        // Approve Review A
        $response = $this->actingAs($this->admin)
            ->post("/admin/moderation/{$reviewA->id}/approve");

        $response->assertRedirect('/admin/moderation');

        // Check Review A is now verified
        $reviewA->refresh();
        $this->assertEquals('verified', $reviewA->status);
        $this->assertEquals($this->admin->id, $reviewA->verified_by);
        $this->assertNotNull($reviewA->verified_at);

        // Weighted calculation (PRD §5.4):
        // Review A (verified): 5.0 * 1.5 = 7.5
        // Review B (unverified): 3.0 * 1.0 = 3.0
        // Total = 10.5 / 2.5 = 4.20
        $this->place->refresh();
        $this->assertEquals(4.20, (float) $this->place->avg_rating);
        $this->assertEquals(2, $this->place->total_reviews);
    }

    public function test_admin_can_reject_pending_review_with_reason(): void
    {
        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Review dengan struk palsu',
            'overall_rating' => 4.0,
            'status' => 'pending',
        ]);
        ReviewMedia::create([
            'review_id' => $review->id,
            'media_type' => 'receipt',
            'file_path' => 'receipts/sample-receipt-1.svg',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/moderation/{$review->id}/reject", [
                'reason' => 'Foto struk buram dan tidak terbaca.',
            ]);

        $response->assertRedirect('/admin/moderation');

        $review->refresh();
        $this->assertEquals('unverified', $review->status);
        $this->assertEquals('Foto struk buram dan tidak terbaca.', $review->rejection_reason);

        // When rejected, it becomes unverified with weight 1
        $this->place->refresh();
        $this->assertEquals(4.00, (float) $this->place->avg_rating);
    }

    public function test_admin_can_dismiss_user_report(): void
    {
        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Review normal',
            'overall_rating' => 4.0,
            'status' => 'unverified',
        ]);

        $report = Report::create([
            'review_id' => $review->id,
            'user_id' => $this->member->id,
            'reason' => 'Tidak suka kata-katanya',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/reports/{$report->id}/dismiss", [
                'reason' => 'Tidak melanggar aturan.',
            ]);

        $response->assertRedirect();
        $report->refresh();
        $this->assertEquals('dismissed', $report->status);
    }

    public function test_admin_can_take_down_review_and_resolve_reports(): void
    {
        $violatingReview = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Spam judi online http://spam.xyz',
            'overall_rating' => 1.0,
            'status' => 'unverified',
        ]);

        $report = Report::create([
            'review_id' => $violatingReview->id,
            'user_id' => $this->member->id,
            'reason' => 'Spam link judi',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/reviews/{$violatingReview->id}/takedown", [
                'reason' => 'Ujaran kebencian & spam komersial ilegal.',
            ]);

        $response->assertRedirect();

        // Review is soft deleted
        $this->assertSoftDeleted('reviews', ['id' => $violatingReview->id]);

        // Report is resolved
        $report->refresh();
        $this->assertEquals('resolved', $report->status);
        $this->assertStringContainsString('Ujaran kebencian', $report->action_taken);
    }

    public function test_admin_cannot_approve_non_pending_review(): void
    {
        $verifiedReview = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Sudah terverifikasi sebelumnya',
            'overall_rating' => 4.5,
            'status' => 'verified',
            'verified_by' => $this->admin->id,
            'verified_at' => now()->subHour(),
        ]);
        ReviewMedia::create([
            'review_id' => $verifiedReview->id,
            'media_type' => 'receipt',
            'file_path' => 'receipts/sample-receipt-1.svg',
            'status' => 'verified',
        ]);

        $response = $this->actingAs($this->admin)
            ->from("/admin/moderation/{$verifiedReview->id}")
            ->post("/admin/moderation/{$verifiedReview->id}/approve");

        $response->assertRedirect("/admin/moderation/{$verifiedReview->id}");
        $response->assertSessionHas('error');

        $verifiedReview->refresh();
        $this->assertEquals('verified', $verifiedReview->status);
    }

    public function test_admin_cannot_reject_non_pending_review(): void
    {
        $verifiedReview = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan terverifikasi tidak boleh ditolak',
            'overall_rating' => 4.5,
            'status' => 'verified',
            'verified_by' => $this->admin->id,
            'verified_at' => now()->subHour(),
        ]);

        $response = $this->actingAs($this->admin)
            ->from("/admin/moderation/{$verifiedReview->id}")
            ->post("/admin/moderation/{$verifiedReview->id}/reject", [
                'reason' => 'Mencoba menolak ulang',
            ]);

        $response->assertRedirect("/admin/moderation/{$verifiedReview->id}");
        $response->assertSessionHas('error');

        $verifiedReview->refresh();
        $this->assertEquals('verified', $verifiedReview->status);
        $this->assertNull($verifiedReview->rejection_reason);
    }

    public function test_admin_cannot_approve_pending_review_without_receipt(): void
    {
        $reviewWithoutReceipt = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan pending tanpa bukti struk',
            'overall_rating' => 5.0,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->from("/admin/moderation/{$reviewWithoutReceipt->id}")
            ->post("/admin/moderation/{$reviewWithoutReceipt->id}/approve");

        $response->assertRedirect("/admin/moderation/{$reviewWithoutReceipt->id}");
        $response->assertSessionHas('error');

        $reviewWithoutReceipt->refresh();
        $this->assertEquals('pending', $reviewWithoutReceipt->status);
        $this->assertNull($reviewWithoutReceipt->verified_by);
    }

    public function test_admin_can_filter_all_reviews_by_status_including_hidden(): void
    {
        $verified = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Konten ulasan verified unik',
            'overall_rating' => 5.0,
            'status' => 'verified',
        ]);
        $pending = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Konten ulasan pending unik',
            'overall_rating' => 4.0,
            'status' => 'pending',
        ]);
        $hidden = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Konten ulasan disembunyikan unik',
            'overall_rating' => 1.0,
            'status' => 'unverified',
        ]);
        $hidden->delete();

        $this->actingAs($this->admin)
            ->get('/admin/reviews?status=all')
            ->assertStatus(200)
            ->assertSee($verified->content)
            ->assertSee($pending->content)
            ->assertSee($hidden->content);

        $this->actingAs($this->admin)
            ->get('/admin/reviews?status=verified')
            ->assertStatus(200)
            ->assertSee($verified->content)
            ->assertDontSee($pending->content)
            ->assertDontSee($hidden->content);

        $this->actingAs($this->admin)
            ->get('/admin/reviews?status=pending')
            ->assertStatus(200)
            ->assertSee($pending->content)
            ->assertDontSee($verified->content)
            ->assertDontSee($hidden->content);

        $this->actingAs($this->admin)
            ->get('/admin/reviews?status=hidden')
            ->assertStatus(200)
            ->assertSee($hidden->content)
            ->assertDontSee($verified->content)
            ->assertDontSee($pending->content);
    }

    public function test_admin_can_restore_taken_down_review_preserving_original_status(): void
    {
        $verifiedReview = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan verified yang akan dipulihkan',
            'overall_rating' => 5.0,
            'status' => 'verified',
            'verified_by' => $this->admin->id,
            'verified_at' => now()->subDay(),
        ]);

        $pendingReview = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan pending yang akan dipulihkan',
            'overall_rating' => 3.0,
            'status' => 'pending',
        ]);

        $verifiedReview->delete();
        $pendingReview->delete();

        $this->actingAs($this->admin)
            ->from('/admin/reviews?status=hidden')
            ->post("/admin/reviews/{$verifiedReview->id}/restore")
            ->assertRedirect('/admin/reviews?status=hidden')
            ->assertSessionHas('success');

        $this->actingAs($this->admin)
            ->from('/admin/reviews?status=hidden')
            ->post("/admin/reviews/{$pendingReview->id}/restore")
            ->assertRedirect('/admin/reviews?status=hidden')
            ->assertSessionHas('success');

        $this->assertNotSoftDeleted('reviews', ['id' => $verifiedReview->id]);
        $this->assertNotSoftDeleted('reviews', ['id' => $pendingReview->id]);

        $verifiedReview->refresh();
        $pendingReview->refresh();
        $this->assertEquals('verified', $verifiedReview->status);
        $this->assertEquals('pending', $pendingReview->status);

        // Only verifiedReview counts toward avg_rating (pendingReview remains excluded)
        $this->place->refresh();
        $this->assertEquals(5.00, (float) $this->place->avg_rating);
        $this->assertEquals(1, $this->place->total_reviews);
    }

    public function test_non_admin_cannot_restore_taken_down_review(): void
    {
        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan takedown',
            'overall_rating' => 2.0,
            'status' => 'unverified',
        ]);
        $review->delete();

        $this->actingAs($this->member)
            ->post("/admin/reviews/{$review->id}/restore")
            ->assertStatus(403);

        $this->assertSoftDeleted('reviews', ['id' => $review->id]);
    }

    public function test_admin_cannot_restore_review_that_is_not_taken_down(): void
    {
        $activeReview = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan aktif bukan takedown',
            'overall_rating' => 4.0,
            'status' => 'unverified',
        ]);

        $response = $this->actingAs($this->admin)
            ->from('/admin/reviews')
            ->post("/admin/reviews/{$activeReview->id}/restore");

        $response->assertRedirect('/admin/reviews');
        $response->assertSessionHas('error');
        $this->assertNotSoftDeleted('reviews', ['id' => $activeReview->id]);
    }

    public function test_admin_can_search_reports_by_keyword_and_empty_query(): void
    {
        $secondMember = User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        $reviewSpam = Review::create([
            'user_id' => $secondMember->id,
            'place_id' => $this->place->id,
            'content' => 'Promo slot gacor terpercaya hari ini',
            'overall_rating' => 1.0,
            'status' => 'unverified',
        ]);

        $reviewNormal = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Kopi susu gula aren lumayan enak',
            'overall_rating' => 4.0,
            'status' => 'unverified',
        ]);

        Report::create([
            'review_id' => $reviewSpam->id,
            'user_id' => $this->member->id,
            'reason' => 'Spam promosi judi ilegal',
            'status' => 'pending',
        ]);

        Report::create([
            'review_id' => $reviewNormal->id,
            'user_id' => $secondMember->id,
            'reason' => 'Keluhan tidak relevan menu',
            'status' => 'pending',
        ]);

        // Search by report reason
        $this->actingAs($this->admin)
            ->get('/admin/reports?status=pending&q=judi')
            ->assertStatus(200)
            ->assertSee('Spam promosi judi ilegal')
            ->assertDontSee('Keluhan tidak relevan menu');

        // Search by reporter name
        $this->actingAs($this->admin)
            ->get('/admin/reports?status=pending&q=Siti')
            ->assertStatus(200)
            ->assertSee('Keluhan tidak relevan menu');

        // Search by review content
        $this->actingAs($this->admin)
            ->get('/admin/reports?status=pending&q=gula+aren')
            ->assertStatus(200)
            ->assertSee('Keluhan tidak relevan menu')
            ->assertDontSee('Spam promosi judi ilegal');

        // Empty query returns all pending reports
        $this->actingAs($this->admin)
            ->get('/admin/reports?status=pending&q=')
            ->assertStatus(200)
            ->assertSee('Spam promosi judi ilegal')
            ->assertSee('Keluhan tidak relevan menu');
    }

    public function test_admin_dismiss_report_validates_reason_max_length(): void
    {
        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Review biasa',
            'overall_rating' => 4.0,
            'status' => 'unverified',
        ]);

        $report = Report::create([
            'review_id' => $review->id,
            'user_id' => $this->member->id,
            'reason' => 'Alasan laporan',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->from('/admin/reports')
            ->post("/admin/reports/{$report->id}/dismiss", [
                'reason' => str_repeat('a', 501),
            ]);

        $response->assertRedirect('/admin/reports');
        $response->assertSessionHasErrors('reason');

        $report->refresh();
        $this->assertEquals('pending', $report->status);
    }

    public function test_admin_views_display_1_5x_weight_and_preserve_report_search_in_pagination(): void
    {
        $review = Review::create([
            'user_id' => $this->member->id,
            'place_id' => $this->place->id,
            'content' => 'Ulasan terverifikasi untuk uji label bobot',
            'overall_rating' => 5.0,
            'status' => 'verified',
        ]);
        ReviewMedia::create([
            'review_id' => $review->id,
            'media_type' => 'receipt',
            'file_path' => 'receipts/sample-receipt-1.svg',
            'status' => 'verified',
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Bobot 1.5x dalam agregat')
            ->assertSee('Verified Review Bernilai 1.5x Lebih Tinggi')
            ->assertDontSee('Bobot 2x')
            ->assertDontSee('Bernilai 2x');

        $this->actingAs($this->admin)
            ->get('/admin/moderation?status=verified')
            ->assertStatus(200)
            ->assertSee('Verified (1.5x)')
            ->assertDontSee('Verified (2x)');

        $this->actingAs($this->admin)
            ->get("/admin/moderation/{$review->id}")
            ->assertStatus(200)
            ->assertSee('Verified (Bobot 1.5x)')
            ->assertSee('1 ulasan')
            ->assertDontSee('Bobot 2x');

        for ($i = 1; $i <= 12; $i++) {
            Report::create([
                'review_id' => $review->id,
                'user_id' => $this->member->id,
                'reason' => "Pelanggaran kata kunci khusus #{$i}",
                'status' => 'pending',
            ]);
        }

        $this->actingAs($this->admin)
            ->get('/admin/reports?status=pending&q=khusus')
            ->assertStatus(200)
            ->assertSee('q=khusus', false)
            ->assertSee('page=2', false);
    }
}
