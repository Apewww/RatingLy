<?php

namespace App\Services;

use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Review;
use App\Models\ReviewMedia;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class RatingCalculationService
{
    public const WEIGHT_VERIFIED = 1.5;

    public const WEIGHT_UNVERIFIED = 1.0;

    public function calculateOverall(MultiCriteriaScore $score): float
    {
        $total = (float) $score->taste_score + (float) $score->ambience_score + (float) $score->wifi_socket_score + (float) $score->price_value_score;

        return round($total / 4, 1);
    }

    public function weightFor(Review $review): float
    {
        return match ($review->status) {
            'verified' => self::WEIGHT_VERIFIED,
            'unverified' => self::WEIGHT_UNVERIFIED,
            default => 0.0,
        };
    }

    public function recalculatePlaceRating(Place $place): void
    {
        $reviews = $place->reviews()->whereIn('status', ['verified', 'unverified'])->get();
        $totals = $this->computeWeightedMetrics($reviews);
        $payload = ['avg_rating' => $totals['overall'], 'total_reviews' => $reviews->count()];
        if (Schema::hasColumn('places', 'avg_total_score')) {
            $payload['avg_total_score'] = $totals['overall'];
        }
        $place->update($payload);
    }

    public function summarizePlaceScores(Place $place): array
    {
        $active = $place->reviews()->whereIn('status', ['verified', 'unverified'])->with('criteriaScore')->get();
        $metrics = $this->computeWeightedMetrics($active);
        $verified = $active->where('status', 'verified')->count();
        $total = $active->count();

        return [
            'overall' => $metrics['overall'], 'total_weight' => $metrics['total_weight'], 'criteria' => $metrics['criteria'],
            'total_reviews' => $total, 'verified_count' => $verified, 'unverified_count' => $total - $verified,
            'pending_count' => $place->reviews()->pending()->count(),
            'verified_pct' => $total > 0 ? (int) round(($verified / $total) * 100) : 0,
        ];
    }

    public function listPlaceReviews(Place $place, array $filters = [], ?int $userId = null): Collection
    {
        $relations = ['user', 'criteriaScore', 'media'];
        if ($userId !== null) {
            $relations['upvotes'] = fn ($q) => $q->where('user_id', $userId);
        }
        $query = $place->reviews()->with($relations)->withCount('upvotes');
        $status = $filters['status'] ?? 'all';
        if (in_array($status, ['verified', 'pending', 'unverified'], true)) {
            $query->where('status', $status);
        }

        return match ($filters['sort'] ?? 'latest') {
            'helpful' => $query->orderByDesc('upvotes_count')->latest()->get(),
            'highest' => $query->orderByDesc('overall_rating')->latest()->get(),
            default => $query->latest()->get(),
        };
    }

    public function createReview(Place $place, int $userId, array $data): Review
    {
        return DB::transaction(function () use ($place, $userId, $data): Review {
            $score = new MultiCriteriaScore($this->extractCriteria($data));
            $review = Review::create([
                'user_id' => $userId, 'place_id' => $place->id,
                'content' => $data['content'], 'overall_rating' => $this->calculateOverall($score), 'status' => 'unverified',
            ]);
            $review->criteriaScore()->save($score);
            $this->storePlacePhotos($review, $data['place_photos'] ?? []);
            $this->recalculatePlaceRating($place);

            return $review;
        });
    }

    public function updateReview(Review $review, array $data): Review
    {
        return DB::transaction(function () use ($review, $data): Review {
            $score = $review->criteriaScore()->updateOrCreate(['review_id' => $review->id], $this->extractCriteria($data));
            $review->update(array_merge(['content' => $data['content'], 'overall_rating' => $this->calculateOverall($score)], $this->verificationResetPayload($review)));
            $this->deleteRemovedPhotos($review, $data['remove_media_ids'] ?? []);
            $this->storePlacePhotos($review, $data['place_photos'] ?? []);
            $this->recalculatePlaceRating($review->place);

            return $review->fresh();
        });
    }

    public function deleteReview(Review $review): void
    {
        DB::transaction(function () use ($review): void {
            $place = $review->place;
            $review->delete();
            $this->recalculatePlaceRating($place);
        });
    }

    public function attachReceipt(Review $review, UploadedFile $file): ReviewMedia
    {
        return DB::transaction(function () use ($review, $file): ReviewMedia {
            if ($review->receipt) {
                Storage::disk('public')->delete($review->receipt->file_path);
            }
            $media = $review->media()->updateOrCreate(
                ['media_type' => 'receipt'],
                ['file_path' => $file->store('receipts', 'public'), 'status' => 'pending']
            );
            $review->update(['status' => 'pending', 'verified_by' => null, 'verified_at' => null, 'rejection_reason' => null]);
            $this->recalculatePlaceRating($review->place);

            return $media;
        });
    }

    private function computeWeightedMetrics(Collection $reviews): array
    {
        $map = ['taste_score' => 'taste', 'ambience_score' => 'ambience', 'wifi_socket_score' => 'wifi_socket', 'price_value_score' => 'price_value'];
        $sums = array_fill_keys(array_values($map), 0.0);
        [$weightedSum, $weightTotal, $criteriaWeight] = [0.0, 0.0, 0.0];
        foreach ($reviews as $review) {
            $weight = $this->weightFor($review);
            $weightTotal += $weight;
            $weightedSum += ((float) $review->overall_rating * $weight);
            if ($review->relationLoaded('criteriaScore') && $review->criteriaScore) {
                $criteriaWeight += $weight;
                foreach ($map as $col => $alias) {
                    $sums[$alias] += ((float) $review->criteriaScore->{$col} * $weight);
                }
            }
        }

        return [
            'overall' => $weightTotal > 0 ? round($weightedSum / $weightTotal, 2) : 0.00,
            'total_weight' => round($weightTotal, 1),
            'criteria' => array_map(fn (float $s) => $criteriaWeight > 0 ? round($s / $criteriaWeight, 1) : 0.0, $sums),
        ];
    }

    private function verificationResetPayload(Review $review): array
    {
        if (! $review->isVerified()) {
            return [];
        }
        $hasReceipt = $review->receipt()->exists();
        if ($hasReceipt) {
            $review->receipt()->update(['status' => 'pending']);
        }

        return ['status' => $hasReceipt ? 'pending' : 'unverified', 'verified_by' => null, 'verified_at' => null, 'rejection_reason' => null];
    }

    private function extractCriteria(array $data): array
    {
        return collect(['taste_score', 'ambience_score', 'wifi_socket_score', 'price_value_score'])
            ->mapWithKeys(fn (string $k) => [$k => round((float) $data[$k], 1)])->all();
    }

    private function deleteRemovedPhotos(Review $review, array $mediaIds): void
    {
        if ($mediaIds === []) {
            return;
        }
        $review->media()->where('media_type', 'place_photo')->whereIn('id', $mediaIds)->get()
            ->each(function (ReviewMedia $photo): void {
                Storage::disk('public')->delete($photo->file_path);
                $photo->delete();
            });
    }

    private function storePlacePhotos(Review $review, array $photos): void
    {
        collect($photos)->filter(fn ($p) => $p instanceof UploadedFile)
            ->each(fn (UploadedFile $p) => $review->media()->create(['media_type' => 'place_photo', 'file_path' => $p->store('place-photos', 'public'), 'status' => $review->status]));
    }
}
