<?php

namespace App\Http\Requests\Admin;

use App\Enums\DiscountType;
use App\Models\Promotion;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        /** @var Promotion|null $promotion */
        $promotion = $this->route('promotion');

        return [
            'code' => [
                'required',
                'string',
                'max:30',
                function (string $attribute, mixed $value, Closure $fail) use ($promotion) {
                    $normalized = strtoupper(trim((string) $value));
                    $exists = Promotion::query()
                        ->whereRaw('UPPER(code) = ?', [$normalized])
                        ->when($promotion, fn ($q) => $q->whereKeyNot($promotion->id))
                        ->exists();

                    if ($exists) {
                        $fail('Mã giảm giá đã tồn tại.');
                    }
                },
            ],
            'name' => ['required', 'string', 'max:100'],
            'discount_type' => ['required', Rule::enum(DiscountType::class)],
            'value' => [
                'required',
                'integer',
                'min:1',
                function (string $attribute, mixed $value, Closure $fail) {
                    if ($this->input('discount_type') === DiscountType::Percent->value && (int) $value > 100) {
                        $fail('Giá trị giảm theo phần trăm chỉ từ 1 đến 100.');
                    }
                },
            ],
            'min_order_amount' => ['required', 'integer', 'min:0'],
            'max_discount' => ['nullable', 'integer', 'min:0'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after_or_equal:start_at'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
