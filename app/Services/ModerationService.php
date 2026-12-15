<?php

namespace App\Services;

use App\Models\Place;
use App\Models\Report;
use App\Models\Review;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ModerationService
{
    public function __construct(
        protected RatingCalculationService $ratingService
    ) {}

    public function getSidebarCounts(): array
    {
        return [
            'pending_reviews' => Review::pending()->count(),
            'pending_reports' => Report::pending()->count(),
            'total_places' => Place::count(),
            'total_reviews' => Review::withTrashed()->count(),
        ];
    }

    public function getDashboardStats(): array
    {
        return [
            'total_places' => Place::count(),
            'pending_reviews' => Review::pending()->count(),
            'active_reports' => Report::pending()->count(),
            'verified_reviews' => Review::verified()->count(),
            'unverified_reviews' => Review::unverified()->count(),
            'hidden_reviews' => Review::onlyTrashed()->count(),
            'total_reviews' => Review::withTrashed()->count(),
            'recent_pending' => Review::with(['user', 'place', 'receipt'])->pending()->latest()->take(5)->get(),
            'recent_reports' => Report::with(['reporter', 'review.place', 'review.user'])->pending()->latest()->take(5)->get(),
            'top_places' => Place::withCount([
                'reviews as verified_reviews_count' => fn ($q) => $q->where('status', 'verified'),
            ])->orderByDesc('avg_rating')->take(5)->get(),
        ];
    }

    public function getModerationQueue(string $status, ?string $search = null): LengthAwarePaginator
    {
        $query = Review::with(['user', 'place.category', 'receipt', 'criteriaScore', 'verifier'])
            ->withReceipt()
            ->search($search);

        if (in_array($status, ['pending', 'verified', 'unverified'], true)) {
            $query->where('status', $status);
        }

        return $query->latest()->paginate(10)->withQueryString();
    }

    public function getAllReviews(string $status, ?string $search = null): LengthAwarePaginator
    {
        $query = match ($status) {
            'verified' => Review::verified(),
            'pending' => Review::pending(),
            'unverified' => Review::unverified(),
            'hidden', 'trashed', 'disembunyikan' => Review::onlyTrashed(),
            default => Review::withTrashed(),
        };

        return $query->with(['user', 'place', 'receipt'])
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    public function getReviewStatusCounts(): array
    {
        return [
            'all' => Review::withTrashed()->count(),
            'verified' => Review::verified()->count(),
            'pending' => Review::pending()->count(),
            'unverified' => Review::unverified()->count(),
            'hidden' => Review::onlyTrashed()->count(),
        ];
    }

    public function getReports(string $status, ?string $search = null): LengthAwarePaginator
    {
        $query = Report::with([
            'reporter',
            'moderator',
            'review' => fn ($q) => $q->withTrashed()->with(['user', 'place']),
        ])->search($search);

        if (in_array($status, ['pending', 'resolved', 'dismissed'], true)) {
            $query->where('status', $status);
        }

        return $query->latest()->paginate(10)->withQueryString();
    }

    public function approveReview(Review $review, int $adminId): void
    {
        if (! $review->isPending()) {
            throw new InvalidArgumentException('Hanya ulasan berstatus pending yang dapat disetujui.');
        }

        if (! $review->hasReceipt()) {
            throw new InvalidArgumentException('Ulasan tidak memiliki bukti struk pembayaran.');
        }

        DB::transaction(function () use ($review, $adminId) {
            $review->update([
                'status' => 'verified',
                'verified_by' => $adminId,
                'verified_at' => now(),
                'rejection_reason' => null,
            ]);

            $review->media()->where('media_type', 'receipt')->update(['status' => 'verified']);
            $this->ratingService->recalculatePlaceRating($review->place);
        });
    }

    public function rejectReview(Review $review, int $adminId, ?string $reason = null): void
    {
        if (! $review->isPending()) {
            throw new InvalidArgumentException('Hanya ulasan berstatus pending yang dapat ditolak.');
        }

        DB::transaction(function () use ($review, $adminId, $reason) {
            $review->update([
                'status' => 'unverified',
                'verified_by' => $adminId,
                'verified_at' => now(),
                'rejection_reason' => $reason ?? 'Bukti struk pembayaran tidak valid atau tidak terbaca.',
            ]);

            $review->media()->where('media_type', 'receipt')->update(['status' => 'unverified']);
            $this->ratingService->recalculatePlaceRating($review->place);
        });
    }

    public function takeDownReview(Review $review, int $adminId, ?string $reason = null): void
    {
        if ($review->trashed()) {
            throw new InvalidArgumentException('Ulasan ini sudah disembunyikan sebelumnya.');
        }

        DB::transaction(function () use ($review, $adminId, $reason) {
            $note = $reason ?? 'Pelanggaran pedoman komunitas ulasan RatingLy.';

            $review->reports()->where('status', 'pending')->update([
                'status' => 'resolved',
                'action_taken' => 'Ulasan di-takedown oleh Admin. Alasan: '.$note,
                'moderated_by' => $adminId,
                'moderated_at' => now(),
            ]);

            $place = $review->place;
            $review->delete();
            $this->ratingService->recalculatePlaceRating($place);
        });
    }

    public function restoreReview(Review $review, int $adminId): void
    {
        if (! $review->trashed()) {
            throw new InvalidArgumentException('Ulasan tidak sedang dalam status disembunyikan.');
        }

        DB::transaction(function () use ($review) {
            $review->restore();
            $this->ratingService->recalculatePlaceRating($review->place);
        });
    }

    public function dismissReport(Report $report, int $adminId, ?string $reason = null): void
    {
        if (! $report->isPending()) {
            throw new InvalidArgumentException('Hanya laporan berstatus pending yang dapat diabaikan.');
        }

        $report->update([
            'status' => 'dismissed',
            'action_taken' => $reason ?? 'Laporan ulasan ditolak setelah verifikasi Admin.',
            'moderated_by' => $adminId,
            'moderated_at' => now(),
        ]);
    }
}
