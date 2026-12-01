<?php

namespace App\Http\Requests;

use App\Models\Review;

class UpdateReviewRequest extends StoreReviewRequest
{
    public function authorize(): bool
    {
        $review = $this->route('review');

        if (! $review instanceof Review || ! $this->user()) {
            return false;
        }

        return $review->user_id === $this->user()->id;
    }
}
