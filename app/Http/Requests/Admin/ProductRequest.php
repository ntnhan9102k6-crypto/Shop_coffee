<?php

namespace App\Http\Requests\Admin;

use App\Enums\CoffeeType;
use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'coffee_type' => ['required', Rule::enum(CoffeeType::class)],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'origin' => ['nullable', 'string', 'max:100'],
            'roast_level' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::enum(ProductStatus::class)],
            'is_featured' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'upload_target' => ['nullable', Rule::in(['local', 'cloudinary'])],
            'library_images' => ['nullable', 'array', 'max:6'],
            'library_images.*' => ['string', 'max:255'],
            'image_urls' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
