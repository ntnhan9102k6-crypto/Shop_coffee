<?php

namespace App\Http\Requests\Shop;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'recipient' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^(0|\+84)\d{9}$/'],
            'delivery_method' => ['required', 'in:delivery,pickup'],
            'shipping_address' => ['nullable', 'required_if:delivery_method,delivery', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cod,bank_transfer'],
            'coupon_code' => ['nullable', 'string', 'max:30'],
            'note' => ['nullable', 'string', 'max:500'],
            'idempotency_token' => ['required', 'string', 'max:64'],
        ];
    }
}
