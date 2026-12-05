@extends('layouts.app')

@section('title', $product->name.' – DrinkDrink Coffee')

@section('content')
@php
    $variants = $product->activeVariants;
    $defaultVariant = $variants->firstWhere('stock_qty', '>', 0) ?? $variants->first();
@endphp

<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            @if($product->category)
                <li class="breadcrumb-item"><a href="{{ route('categories.show', $product->category->slug) }}">{{ $product->category->name }}</a></li>
            @endif
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Thư viện ảnh -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
                <img id="mainProductImage"
                     src="{{ $product->primary_image_url }}"
                     alt="{{ $product->name }}"
                     class="product-img-square">
            </div>
            @if($product->images->count() > 1)
                <div class="d-flex gap-2 flex-wrap">
                    @foreach($product->images as $img)
                        <button type="button"
                                class="btn p-0 border rounded overflow-hidden js-thumb-btn"
                                data-src="{{ $img->url }}"
                                style="width: 72px; height: 72px;">
                            <img src="{{ $img->url }}" alt="{{ $img->alt_text ?? $product->name }}" class="w-100 h-100 object-fit-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Thông tin & Chọn biến thể -->
        <div class="col-lg-7">
            <div class="mb-2 d-flex align-items-center gap-2 flex-wrap">
                <span class="badge bg-cream text-espresso border">{{ $product->category?->name }}</span>
                <span class="badge bg-secondary">{{ $product->coffee_type->label() }}</span>
                @if($product->visibleReviews->count() > 0)
                    <span class="small text-warning fw-semibold">
                        <i class="bi bi-star-fill"></i> {{ $avgRating }}/5 ({{ $product->visibleReviews->count() }} đánh giá)
                    </span>
                @endif
            </div>

            <h1 class="h3 fw-bold text-espresso mb-2">{{ $product->name }}</h1>
            <p class="text-muted mb-3">{{ $product->short_description }}</p>

            <div class="p-3 bg-cream rounded-3 mb-4">
                <div class="d-flex flex-wrap align-items-baseline justify-content-between gap-2">
                    <div>
                        <span class="small text-muted d-block">Giá bán</span>
                        <span id="variantPriceDisplay" class="fs-3 fw-bold text-caramel">
                            {{ $defaultVariant ? format_vnd($defaultVariant->price) : 'Liên hệ' }}
                        </span>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Mã SKU: <strong id="variantSkuDisplay">{{ $defaultVariant?->sku ?? '—' }}</strong></div>
                        <div class="small">Tồn kho: <strong id="variantStockDisplay" class="{{ ($defaultVariant?->stock_qty ?? 0) > 0 ? 'text-success' : 'text-danger' }}">
                            {{ ($defaultVariant?->stock_qty ?? 0) > 0 ? $defaultVariant->stock_qty.' sản phẩm' : 'Hết hàng' }}
                        </strong></div>
                    </div>
                </div>
            </div>

            @if($variants->isNotEmpty())
                <form action="{{ route('cart.items.store') }}" method="POST" id="productOrderForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chọn quy cách / loại xay</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($variants as $v)
                                <input type="radio"
                                       class="btn-check js-variant-radio"
                                       name="variant_id"
                                       id="variant_{{ $v->id }}"
                                       value="{{ $v->id }}"
                                       data-price="{{ format_vnd($v->price) }}"
                                       data-sku="{{ $v->sku }}"
                                       data-stock="{{ $v->stock_qty }}"
                                       @checked($defaultVariant?->id === $v->id)>
                                <label class="btn btn-outline-primary btn-sm" for="variant_{{ $v->id }}">
                                    {{ $v->label }} — {{ format_vnd($v->price) }}
                                    @if($v->stock_qty < 1)
                                        <span class="badge bg-secondary ms-1">Hết</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="row g-3 align-items-end mb-4">
                        <div class="col-auto">
                            <label for="quantity" class="form-label fw-semibold">Số lượng</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1"
                                   max="{{ max(1, min(99, $defaultVariant?->stock_qty ?? 1)) }}"
                                   class="form-control" style="width: 110px;">
                        </div>
                        <div class="col d-flex flex-wrap gap-2">
                            <button type="button" id="btnAddToCartAjax"
                                    class="btn btn-primary px-4"
                                    @disabled(($defaultVariant?->stock_qty ?? 0) < 1)>
                                <i class="bi bi-cart-plus me-2"></i>Thêm vào giỏ hàng
                            </button>
                            <button type="submit" id="btnBuyNow"
                                    class="btn btn-caramel px-4"
                                    @disabled(($defaultVariant?->stock_qty ?? 0) < 1)>
                                <i class="bi bi-lightning-charge me-1"></i>Mua ngay
                            </button>
                        </div>
                    </div>
                </form>
            @endif

            <!-- Thông số cà phê -->
            <div class="row g-2 small border-top pt-3">
                @if($product->origin)
                    <div class="col-sm-6"><i class="bi bi-geo-alt text-caramel me-1"></i><strong>Xuất xứ:</strong> {{ $product->origin }}</div>
                @endif
                @if($product->roast_level)
                    <div class="col-sm-6"><i class="bi bi-fire text-caramel me-1"></i><strong>Mức rang / Loại:</strong> {{ $product->roast_level }}</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Mô tả chi tiết & Đánh giá -->
    <div class="row g-4 mt-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold text-espresso mb-3">Mô tả sản phẩm</h2>
                    <div class="lh-lg text-break">{!! nl2br(e($product->description ?: $product->short_description)) !!}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold text-espresso mb-3">Đánh giá từ khách hàng ({{ $product->visibleReviews->count() }})</h2>

                    @if($reviewableItems->isNotEmpty())
                        <form action="{{ route('products.reviews.store', $product) }}" method="POST" class="p-3 bg-cream rounded-3 mb-3">
                            @csrf
                            <div class="fw-semibold small mb-2">Bạn đã mua sản phẩm này – hãy chia sẻ cảm nhận!</div>
                            <div class="mb-2">
                                <label for="order_item_id" class="form-label small">Đơn hàng</label>
                                <select name="order_item_id" id="order_item_id" class="form-select form-select-sm" required>
                                    @foreach($reviewableItems as $item)
                                        <option value="{{ $item->id }}">{{ $item->order->order_code }} ({{ $item->variant_label_snapshot }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label for="rating" class="form-label small">Chấm sao</label>
                                <select name="rating" id="rating" class="form-select form-select-sm" required>
                                    <option value="5">★★★★★ (5 sao – Tuyệt vời)</option>
                                    <option value="4">★★★★☆ (4 sao – Hài lòng)</option>
                                    <option value="3">★★★☆☆ (3 sao – Bình thường)</option>
                                    <option value="2">★★☆☆☆ (2 sao – Chưa tốt)</option>
                                    <option value="1">★☆☆☆☆ (1 sao – Kém)</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label for="comment" class="form-label small">Nhận xét</label>
                                <textarea name="comment" id="comment" rows="2" class="form-control form-control-sm" maxlength="1000" placeholder="Hương vị, đóng gói, giao hàng..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Gửi đánh giá</button>
                        </form>
                    @endif

                    @forelse($product->visibleReviews as $review)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="small">{{ $review->user?->name ?? 'Khách hàng' }}</strong>
                                <span class="text-warning small">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </span>
                            </div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $review->created_at->format('d/m/Y') }}</div>
                            @if($review->comment)
                                <p class="small mb-0 mt-1">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Chưa có đánh giá nào cho sản phẩm này.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <section class="mt-5">
            <h2 class="h5 fw-bold text-espresso mb-3">Sản phẩm liên quan</h2>
            <div class="row g-3 g-md-4">
                @foreach($relatedProducts as $rel)
                    <div class="col-6 col-md-3">
                        @include('partials.product-card', ['product' => $rel])
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const mainImg = document.getElementById('mainProductImage');
    document.querySelectorAll('.js-thumb-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (mainImg) mainImg.src = btn.dataset.src;
        });
    });

    const priceEl = document.getElementById('variantPriceDisplay');
    const skuEl = document.getElementById('variantSkuDisplay');
    const stockEl = document.getElementById('variantStockDisplay');
    const qtyInput = document.getElementById('quantity');
    const addBtn = document.getElementById('btnAddToCartAjax');
    const buyBtn = document.getElementById('btnBuyNow');
    const form = document.getElementById('productOrderForm');

    document.querySelectorAll('.js-variant-radio').forEach((radio) => {
        radio.addEventListener('change', () => {
            const stock = parseInt(radio.dataset.stock || '0', 10);
            if (priceEl) priceEl.textContent = radio.dataset.price;
            if (skuEl) skuEl.textContent = radio.dataset.sku;
            if (stockEl) {
                stockEl.textContent = stock > 0 ? `${stock} sản phẩm` : 'Hết hàng';
                stockEl.className = stock > 0 ? 'text-success' : 'text-danger';
            }
            if (qtyInput) {
                qtyInput.max = Math.max(1, Math.min(99, stock));
                if (parseInt(qtyInput.value || '1', 10) > stock && stock > 0) {
                    qtyInput.value = stock;
                }
            }
            if (addBtn) addBtn.disabled = stock < 1;
            if (buyBtn) buyBtn.disabled = stock < 1;
        });
    });

    if (addBtn && form) {
        addBtn.addEventListener('click', () => {
            form.classList.add('js-add-to-cart-form');
            form.requestSubmit();
            setTimeout(() => form.classList.remove('js-add-to-cart-form'), 50);
        });
    }

    if (buyBtn && form) {
        buyBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });
            const payload = await res.json();
            if (res.ok && payload.success) {
                window.location.href = '{{ route('cart.index') }}';
            } else {
                alert(payload.message || 'Không thể thêm vào giỏ hàng.');
            }
        });
    }
});
</script>
@endpush
