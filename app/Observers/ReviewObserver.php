<?php

namespace App\Observers;

use App\Models\Review;
use App\Services\RatingCalculationService;

class ReviewObserver
{
    public function __construct(protected RatingCalculationService $calculator)
    {
    }

    /**
     * Dipicu otomatis setiap kali ulasan baru dibuat atau status ulasan di-update.
     */
    public function saved(Review $review): void
    {
        if ($review->place) {
            $this->calculator->recalculatePlaceRating($review->place);
        }
    }

    /**
     * Dipicu otomatis saat ulasan dihapus / di-take down oleh Admin.
     */
    public function deleted(Review $review): void
    {
        if ($review->place) {
            $this->calculator->recalculatePlaceRating($review->place);
        }
    }
}