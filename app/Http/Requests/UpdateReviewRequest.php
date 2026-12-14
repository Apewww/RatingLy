<?php

namespace App\Http\Requests;

use App\Models\Review;
use Illuminate\Validation\Validator;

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

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'remove_media_ids' => ['nullable', 'array'],
            'remove_media_ids.*' => ['integer'],
        ]);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $review = $this->route('review');
            if (! $review instanceof Review) {
                return;
            }

            $removeIds = array_map('intval', (array) $this->input('remove_media_ids', []));
            $remaining = $review->media()
                ->where('media_type', 'place_photo')
                ->whereNotIn('id', $removeIds)
                ->count();
            $incoming = count((array) $this->file('place_photos', []));

            if ($remaining + $incoming > 4) {
                $validator->errors()->add('place_photos', 'Total foto tempat per ulasan maksimal 4 foto.');
            }
        });
    }
}
