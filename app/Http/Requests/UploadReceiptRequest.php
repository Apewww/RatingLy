<?php

namespace App\Http\Requests;

use App\Models\Review;
use Illuminate\Foundation\Http\FormRequest;

class UploadReceiptRequest extends FormRequest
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
        return [
            'receipt' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'receipt.required' => 'Silakan pilih file foto struk terlebih dahulu.',
            'receipt.image' => 'Bukti struk harus berupa file gambar.',
            'receipt.mimes' => 'Format foto struk harus JPG, JPEG, PNG, atau WEBP.',
            'receipt.max' => 'Ukuran foto struk maksimal 2 MB.',
        ];
    }
}
