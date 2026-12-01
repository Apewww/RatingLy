<?php

namespace App\Services;

use App\Models\MultiCriteriaScore;
use App\Models\Place;
use App\Models\Review;
use App\Models\ReviewMedia;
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
        $total = (float) $score->taste_score
            + (float) $score->ambience_score
            + (float) $score->wifi_socket_score
            + (float) $score->price_value_score;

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

    /**
     * Hitung ulang rata-rata tempat: verified 1.5x, unverified 1.0x, pending diabaikan.
     */
    public function recalculatePlaceRating(Place $place): void
    {
        $reviews = $place->reviews()
            ->whereIn('status', ['verified', 'unverified'])
            ->get();

        if ($reviews->isEmpty()) {
            $payload = ['avg_rating' => 0.00, 'total_reviews' => 0];
            if (Schema::hasColumn('places', 'avg_total_score')) {
                $payload['avg_total_score'] = 0.00;
            }
            $place->update($payload);

            return;
        }

        $weightedSum = 0.0;
        $weightTotal = 0.0;

        foreach ($reviews as $review) {
            $weight = $this->weightFor($review);
            $weightedSum += ((float) $review->overall_rating * $weight);
            $weightTotal += $weight;
        }

        $avgRating = $weightTotal > 0 ? round($weightedSum / $weightTotal, 2) : 0.00;
        $payload = ['avg_rating' => $avgRating, 'total_reviews' => $reviews->count()];
        if (Schema::hasColumn('places', 'avg_total_score')) {
            $payload['avg_total_score'] = $avgRating;
        }
        $place->update($payload);
    }

    public function createReview(Place $place, int $userId, array $data): Review
    {
        return DB::transaction(function () use ($place, $userId, $data): Review {
            $score = new MultiCriteriaScore($this->extractCriteria($data));
            $review = Review::create([
                'user_id' => $userId,
                'place_id' => $place->id,
                'content' => $data['content'],
                'overall_rating' => $this->calculateOverall($score),
                'status' => 'unverified',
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
            $score = $review->criteriaScore()->updateOrCreate(
                ['review_id' => $review->id],
                $this->extractCriteria($data)
            );

            $review->update([
                'content' => $data['content'],
                'overall_rating' => $this->calculateOverall($score),
            ]);

            $this->storePlacePhotos($review, $data['place_photos'] ?? []);
            $this->recalculatePlaceRating($review->place);

            return $review;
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
            $existing = $review->receipt;
            if ($existing) {
                Storage::disk('public')->delete($existing->file_path);
            }

            $path = $file->store('receipts', 'public');
            $media = $review->media()->updateOrCreate(
                ['media_type' => 'receipt'],
                ['file_path' => $path, 'status' => 'pending']
            );

            $review->update(['status' => 'pending', 'rejection_reason' => null]);
            $this->recalculatePlaceRating($review->place);

            return $media;
        });
    }

    private function extractCriteria(array $data): array
    {
        return [
            'taste_score' => round((float) $data['taste_score'], 1),
            'ambience_score' => round((float) $data['ambience_score'], 1),
            'wifi_socket_score' => round((float) $data['wifi_socket_score'], 1),
            'price_value_score' => round((float) $data['price_value_score'], 1),
        ];
    }

    private function storePlacePhotos(Review $review, array $photos): void
    {
        foreach ($photos as $photo) {
            if (! $photo instanceof UploadedFile) {
                continue;
            }
            $review->media()->create([
                'media_type' => 'place_photo',
                'file_path' => $photo->store('place-photos', 'public'),
                'status' => $review->status,
            ]);
        }
    }
}
