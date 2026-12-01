<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'taste_score' => ['required', 'numeric', 'min:1', 'max:5'],
            'ambience_score' => ['required', 'numeric', 'min:1', 'max:5'],
            'wifi_socket_score' => ['required', 'numeric', 'min:1', 'max:5'],
            'price_value_score' => ['required', 'numeric', 'min:1', 'max:5'],
            'content' => ['required', 'string', 'min:10', 'max:2000'],
            'place_photos' => ['nullable', 'array', 'max:4'],
            'place_photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
