<?php

namespace App\Models;

use App\Enums\CoffeeType;
use App\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'coffee_type',
        'short_description',
        'description',
        'origin',
        'roast_level',
        'status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'coffee_type' => CoffeeType::class,
            'status' => ProductStatus::class,
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('price');
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)
            ->where('status', 'active')
            ->orderBy('price');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function visibleReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', 'visible')->latest();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ProductStatus::Active->value)
            ->whereHas('category', fn (Builder $q) => $q->where('status', 'active'))
            ->whereHas('variants', fn (Builder $q) => $q->where('status', 'active'));
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Lọc và sắp xếp sản phẩm cho khu vực khách hàng (FR-PRO-03, FR-PRO-04).
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $keyword = trim((string) ($filters['q'] ?? ''));
        if ($keyword !== '') {
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('products.name', 'like', "%{$keyword}%")
                    ->orWhere('products.short_description', 'like', "%{$keyword}%")
                    ->orWhere('products.origin', 'like', "%{$keyword}%")
                    ->orWhereHas('variants', fn (Builder $vq) => $vq->where('sku', 'like', "%{$keyword}%"));
            });
        }

        if (! empty($filters['category'])) {
            $category = Category::query()->where('slug', $filters['category'])->first();
            if ($category) {
                $query->whereIn('products.category_id', $category->selfAndDescendantIds());
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if (! empty($filters['category_id'])) {
            $query->where('products.category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['coffee_type'])) {
            $query->where('products.coffee_type', $filters['coffee_type']);
        }

        $minPrice = isset($filters['min_price']) && $filters['min_price'] !== '' ? (int) $filters['min_price'] : null;
        $maxPrice = isset($filters['max_price']) && $filters['max_price'] !== '' ? (int) $filters['max_price'] : null;

        if ($minPrice !== null || $maxPrice !== null) {
            $query->whereHas('variants', function (Builder $vq) use ($minPrice, $maxPrice) {
                $vq->where('status', 'active');
                if ($minPrice !== null) {
                    $vq->where('price', '>=', $minPrice);
                }
                if ($maxPrice !== null) {
                    $vq->where('price', '<=', $maxPrice);
                }
            });
        }

        $sort = $filters['sort'] ?? 'newest';
        $minPriceSub = ProductVariant::query()
            ->selectRaw('MIN(price)')
            ->whereColumn('product_variants.product_id', 'products.id')
            ->where('status', 'active')
            ->whereNull('deleted_at');

        return match ($sort) {
            'price_asc' => $query->orderBy($minPriceSub, 'asc'),
            'price_desc' => $query->orderBy($minPriceSub, 'desc'),
            'name_asc' => $query->orderBy('products.name', 'asc'),
            default => $query->orderByDesc('products.is_featured')->orderByDesc('products.created_at'),
        };
    }

    public function getMinPriceAttribute(): ?int
    {
        if ($this->relationLoaded('activeVariants')) {
            return $this->activeVariants->min('price');
        }

        return $this->activeVariants()->min('price');
    }

    public function getTotalStockAttribute(): int
    {
        if ($this->relationLoaded('activeVariants')) {
            return (int) $this->activeVariants->sum('stock_qty');
        }

        return (int) $this->activeVariants()->sum('stock_qty');
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $image = $this->relationLoaded('primaryImage')
            ? $this->primaryImage
            : ($this->relationLoaded('images') ? $this->images->first() : $this->primaryImage()->first());

        if ($image) {
            return $image->url;
        }

        return asset('images/placeholder-coffee.svg');
    }
}
