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

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'content.required' => 'Cerita pengalaman ulasan wajib diisi.',
            'content.min' => 'Cerita pengalaman minimal :min karakter agar informatif.',
            'content.max' => 'Cerita pengalaman maksimal :max karakter.',
            'place_photos.max' => 'Maksimal 4 foto tempat yang dapat diunggah sekaligus.',
            'place_photos.*.image' => 'Setiap lampiran foto harus berupa gambar valid.',
            'place_photos.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'place_photos.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
        ];
    }
}
