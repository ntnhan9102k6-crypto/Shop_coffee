<?php

namespace App\Http\Requests\Shop;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => [
                'required',
                'string',
                'regex:/^(0|\+84)\d{9}$/',
                Rule::unique('users', 'phone')->ignore($this->user()->id),
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpg,png,webp', 'max:2048'],
        ];
    }
}
