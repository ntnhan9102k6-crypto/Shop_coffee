@extends('layouts.app')

@section('title', ($currentCategory ? $currentCategory->name : 'Tất cả sản phẩm').' – DrinkDrink Coffee')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            @if($currentCategory)
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Sản phẩm</a></li>
                <li class="breadcrumb-item active">{{ $currentCategory->name }}</li>
            @else
                <li class="breadcrumb-item active">Sản phẩm</li>
            @endif
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Bộ lọc -->
        <aside class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <h2 class="h6 fw-bold text-espresso mb-3"><i class="bi bi-funnel me-2"></i>Bộ lọc tìm kiếm</h2>
                    <form method="GET" action="{{ $currentCategory ? route('categories.show', $currentCategory->slug) : route('products.index') }}">
                        <div class="mb-3">
                            <label for="filter_q" class="form-label small fw-semibold">Từ khóa / SKU</label>
                            <input type="text" id="filter_q" name="q" value="{{ $filters['q'] ?? '' }}"
                                   class="form-control form-control-sm" placeholder="Arabica, Robusta, ARB-500...">
                        </div>

                        @if(!$currentCategory)
                        <div class="mb-3">
                            <label for="filter_category" class="form-label small fw-semibold">Danh mục</label>
                            <select id="filter_category" name="category" class="form-select form-select-sm">
                                <option value="">Tất cả danh mục</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? '') === $cat->slug)>{{ $cat->name }}</option>
                                    @foreach($cat->children as $child)
                                        <option value="{{ $child->slug }}" @selected(($filters['category'] ?? '') === $child->slug)>— {{ $child->name }}</option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label for="filter_type" class="form-label small fw-semibold">Loại sản phẩm</label>
                            <select id="filter_type" name="coffee_type" class="form-select form-select-sm">
                                <option value="">Tất cả loại</option>
                                @foreach($coffeeTypes as $type)
                                    <option value="{{ $type->value }}" @selected(($filters['coffee_type'] ?? '') === $type->value)>{{ $type->label() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="filter_min_price" class="form-label small fw-semibold">Giá từ (đ)</label>
                                <input type="number" id="filter_min_price" name="min_price" min="0" step="10000"
                                       value="{{ $filters['min_price'] ?? '' }}" class="form-control form-control-sm" placeholder="0">
                            </div>
                            <div class="col-6">
                                <label for="filter_max_price" class="form-label small fw-semibold">Đến (đ)</label>
                                <input type="number" id="filter_max_price" name="max_price" min="0" step="10000"
                                       value="{{ $filters['max_price'] ?? '' }}" class="form-control form-control-sm" placeholder="500000">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="filter_sort" class="form-label small fw-semibold">Sắp xếp</label>
                            <select id="filter_sort" name="sort" class="form-select form-select-sm">
                                <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Nổi bật & Mới nhất</option>
                                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Giá tăng dần</option>
                                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Giá giảm dần</option>
                                <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>Tên A – Z</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-sm">Áp dụng bộ lọc</button>
                            <a href="{{ $currentCategory ? route('categories.show', $currentCategory->slug) : route('products.index') }}" class="btn btn-outline-secondary btn-sm">Xóa bộ lọc</a>
                        </div>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Danh sách sản phẩm -->
        <div class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h1 class="h4 fw-bold text-espresso mb-0">
                        {{ $currentCategory ? $currentCategory->name : 'Tất cả sản phẩm' }}
                    </h1>
                    @if(!empty($filters['q']))
                        <p class="small text-muted mb-0">Kết quả tìm kiếm cho: <strong>"{{ $filters['q'] }}"</strong></p>
                    @endif
                </div>
                <span class="badge bg-cream text-espresso border">Tìm thấy {{ $products->total() }} sản phẩm</span>
            </div>

            @if($products->isEmpty())
                <div class="card border-0 shadow-sm p-5 text-center">
                    <i class="bi bi-search fs-1 text-muted mb-3"></i>
                    <h2 class="h5 fw-bold">Không tìm thấy sản phẩm phù hợp</h2>
                    <p class="text-muted small mb-3">Vui lòng thử từ khóa khác hoặc bỏ bớt tiêu chí lọc.</p>
                    <div>
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">Xem tất cả sản phẩm</a>
                    </div>
                </div>
            @else
                <div class="row g-3 g-md-4">
                    @foreach($products as $product)
                        <div class="col-6 col-md-4">
                            @include('partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
