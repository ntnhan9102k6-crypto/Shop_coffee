<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'store_name' => ['required', 'string', 'max:150'],
            'store_address' => ['required', 'string', 'max:255'],
            'store_phone' => ['required', 'string', 'max:30'],
            'store_email' => ['required', 'email', 'max:150'],
            'opening_hours' => ['required', 'string', 'max:100'],
            'shipping_fee' => ['required', 'integer', 'min:0'],
            'free_ship_threshold' => ['required', 'integer', 'min:0'],
            'low_stock_default' => ['required', 'integer', 'min:1'],
            'bank_name' => ['required', 'string', 'max:150'],
            'bank_account_number' => ['required', 'string', 'max:50'],
            'bank_account_name' => ['required', 'string', 'max:150'],
            'cloudinary_cloud_name' => ['nullable', 'string', 'max:100'],
            'cloudinary_upload_preset' => ['nullable', 'string', 'max:100'],
            'cloudinary_api_key' => ['nullable', 'string', 'max:100'],
            'cloudinary_api_secret' => ['nullable', 'string', 'max:150'],
        ];
    }
}
