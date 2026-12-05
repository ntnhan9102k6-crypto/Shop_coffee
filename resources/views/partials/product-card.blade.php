@php
    $firstAvailableVariant = $product->activeVariants->firstWhere('stock_qty', '>', 0) ?? $product->activeVariants->first();
    $minPrice = $product->activeVariants->min('price') ?? 0;
    $inStock = $product->activeVariants->sum('stock_qty') > 0;
@endphp

<div class="card h-100 product-card rounded-3 overflow-hidden">
    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
        <img src="{{ $product->primary_image_url }}"
             alt="{{ $product->name }}"
             class="product-img-square"
             loading="lazy">
    </a>
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="badge bg-cream text-espresso border">{{ $product->category?->name ?? 'Cà phê' }}</span>
            @if(!$inStock)
                <span class="badge bg-secondary">Hết hàng</span>
            @elseif($product->is_featured)
                <span class="badge bg-warning text-dark">Nổi bật</span>
            @endif
        </div>

        <h3 class="h6 fw-bold mb-1">
            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-espresso stretched-link">
                {{ $product->name }}
            </a>
        </h3>

        <p class="small text-muted mb-2 flex-grow-1">{{ Str::limit($product->short_description, 72) }}</p>

        <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top">
            <div>
                <span class="small text-muted d-block" style="font-size: 0.72rem;">Giá từ</span>
                <span class="fw-bold text-caramel fs-6">{{ format_vnd($minPrice) }}</span>
            </div>

            @if($firstAvailableVariant && $firstAvailableVariant->stock_qty > 0)
                <form action="{{ route('cart.items.store') }}" method="POST" class="js-add-to-cart-form position-relative" style="z-index: 2;">
                    @csrf
                    <input type="hidden" name="variant_id" value="{{ $firstAvailableVariant->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-sm btn-primary" title="Thêm nhanh vào giỏ">
                        <i class="bi bi-cart-plus me-1"></i>Thêm
                    </button>
                </form>
            @else
                <span class="small text-muted">Tạm hết</span>
            @endif
        </div>
    </div>
</div>
