<?php

namespace App\Models;

use App\Enums\DiscountType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promotion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'discount_type',
        'value',
        'min_order_amount',
        'max_discount',
        'start_at',
        'end_at',
        'usage_limit',
        'used_count',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'discount_type' => DiscountType::class,
            'value' => 'integer',
            'min_order_amount' => 'integer',
            'max_discount' => 'integer',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $promotion) {
            $promotion->code = strtoupper(trim($promotion->code));
        });
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now());
    }

    public function calculateDiscount(int $subtotal): int
    {
        if ($this->discount_type === DiscountType::Percent) {
            $discount = floor_vnd($subtotal * $this->value / 100);
            if ($this->max_discount !== null) {
                $discount = min($discount, $this->max_discount);
            }

            return min($discount, $subtotal);
        }

        return min($this->value, $subtotal);
    }
}
