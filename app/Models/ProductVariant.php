<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'sku',
        'weight_gram',
        'grind_type',
        'price',
        'stock_qty',
        'low_stock_threshold',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'weight_gram' => 'integer',
            'price' => 'integer',
            'stock_qty' => 'integer',
            'low_stock_threshold' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'variant_id');
    }

    public function inventoryLogs(): HasMany
    {
        return $this->hasMany(InventoryLog::class, 'variant_id')->latest();
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'variant_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock_qty', '<', 'low_stock_threshold');
    }

    public function isAvailableForPurchase(): bool
    {
        return $this->status === 'active'
            && ! $this->trashed()
            && $this->stock_qty > 0
            && $this->product !== null
            && ! $this->product->trashed()
            && $this->product->status->value === 'active';
    }

    public function getLabelAttribute(): string
    {
        $parts = [];
        if ($this->weight_gram) {
            $parts[] = $this->weight_gram >= 1000 && $this->weight_gram % 1000 === 0
                ? ($this->weight_gram / 1000).'kg'
                : $this->weight_gram.'g';
        }
        if ($this->grind_type) {
            $parts[] = $this->grind_type;
        }

        return $parts !== [] ? implode(' – ', $parts) : 'Mặc định';
    }
}
