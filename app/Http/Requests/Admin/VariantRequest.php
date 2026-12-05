<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VariantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        /** @var ProductVariant|null $variant */
        $variant = $this->route('variant');
        /** @var Product|null $product */
        $product = $this->route('product') ?? $variant?->product;

        return [
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('product_variants', 'sku')->ignore($variant?->id),
            ],
            'weight_gram' => ['nullable', 'integer', 'min:1'],
            'grind_type' => [
                'nullable',
                'string',
                'max:50',
                function (string $attribute, mixed $value, \Closure $fail) use ($product, $variant) {
                    if (! $product) {
                        return;
                    }
                    $weight = $this->input('weight_gram') ? (int) $this->input('weight_gram') : null;
                    $grind = $value !== null && trim((string) $value) !== '' ? trim((string) $value) : null;

                    $exists = ProductVariant::query()
                        ->where('product_id', $product->id)
                        ->when($weight === null, fn ($q) => $q->whereNull('weight_gram'), fn ($q) => $q->where('weight_gram', $weight))
                        ->when($grind === null, fn ($q) => $q->whereNull('grind_type'), fn ($q) => $q->where('grind_type', $grind))
                        ->when($variant, fn ($q) => $q->whereKeyNot($variant->id))
                        ->exists();

                    if ($exists) {
                        $fail('Biến thể với khối lượng và loại xay này đã tồn tại cho sản phẩm.');
                    }
                },
            ],
            'price' => ['required', 'integer', 'min:1'],
            'stock_qty' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
