<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        /** @var Category|null $current */
        $current = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:100'],
            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
                function (string $attribute, mixed $value, Closure $fail) use ($current) {
                    if (! $current || ! $value) {
                        return;
                    }

                    $targetId = (int) $value;
                    if ($targetId === $current->id) {
                        $fail('Danh mục không thể chọn chính nó làm danh mục cha.');

                        return;
                    }

                    // IC-26: Tránh vòng lặp tổ tiên - hậu duệ
                    $descendantIds = $current->selfAndDescendantIds();
                    if (in_array($targetId, $descendantIds, true)) {
                        $fail('Không thể chọn danh mục con làm danh mục cha (tạo vòng lặp).');
                    }
                },
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'hidden'])],
        ];
    }
}
