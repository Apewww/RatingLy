<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id'   => ['required', 'exists:categories,id'],
            'name'          => ['required', 'string', 'max:150'],
            'address'       => ['required', 'string'],
            'city'          => ['nullable', 'string', 'max:100'],
            'description'   => ['nullable', 'string'],
            'price_range'   => ['required', 'string', 'max:30'],
            'latitude'      => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'     => ['nullable', 'numeric', 'between:-180,180'],
            'open_hours'    => ['nullable', 'string', 'max:100'],
            'facilities'    => ['nullable', 'array'],
            'photos'        => ['nullable', 'array'],
            'photos.*'      => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'delete_photos' => ['nullable', 'array'],
            'primary_photo' => ['nullable', 'integer'],
        ];
    }
}