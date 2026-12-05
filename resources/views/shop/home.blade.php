@extends('layouts.app')

@section('title', 'DrinkDrink Coffee – Cà phê rang mộc nguyên chất')

@section('content')
<!-- Banner Carousel (FR-HOM-01, FR-HOM-03) -->
@if($banners->isNotEmpty())
<section class="container mt-3">
    <div id="homeBannerCarousel" class="carousel slide rounded-4 overflow-hidden shadow-sm" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach($banners as $idx => $banner)
                <button type="button" data-bs-target="#homeBannerCarousel" data-bs-slide-to="{{ $idx }}" class="{{ $idx === 0 ? 'active' : '' }}" aria-label="Slide {{ $idx + 1 }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @foreach($banners as $idx => $banner)
                <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                    <a href="{{ $banner->link_url ?: route('products.index') }}" class="d-block position-relative">
                        <img src="{{ $banner->image_url }}" class="d-block w-100 banner-carousel-img" alt="{{ $banner->title }}">
                    </a>
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#homeBannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeBannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>
@endif

<!-- Giá trị cốt lõi -->
<section class="container my-4">
    <div class="row g-3 text-center">
        <div class="col-6 col-md-3">
            <div class="p-3 bg-cream rounded-3 h-100">
                <i class="bi bi-fire text-caramel fs-3"></i>
                <div class="fw-bold small mt-2">Rang mộc mỗi tuần</div>
                <div class="text-muted" style="font-size: 0.78rem;">100% nguyên chất không độn</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-cream rounded-3 h-100">
                <i class="bi bi-sliders text-caramel fs-3"></i>
                <div class="fw-bold small mt-2">Xay theo yêu cầu</div>
                <div class="text-muted" style="font-size: 0.78rem;">Nguyên hạt, phin, espresso</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-cream rounded-3 h-100">
                <i class="bi bi-truck text-caramel fs-3"></i>
                <div class="fw-bold small mt-2">Miễn phí giao từ 500k</div>
                <div class="text-muted" style="font-size: 0.78rem;">Đồng giá 25.000đ toàn quốc</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-cream rounded-3 h-100">
                <i class="bi bi-shop text-caramel fs-3"></i>
                <div class="fw-bold small mt-2">Nhận tại cửa hàng 0đ</div>
                <div class="text-muted" style="font-size: 0.78rem;">Quận Tân Phú, TP.HCM</div>
            </div>
        </div>
    </div>
</section>

<!-- Danh mục nổi bật (FR-HOM-02) -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold text-espresso mb-0">Danh mục sản phẩm</h2>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3">
        @foreach($featuredCategories as $cat)
            <div class="col-6 col-md-4 col-lg">
                <a href="{{ route('categories.show', $cat->slug) }}" class="card text-decoration-none h-100 border-0 shadow-sm bg-cream text-center p-3">
                    <i class="bi bi-cup-hot text-caramel fs-2 mb-2"></i>
                    <div class="fw-bold text-espresso">{{ $cat->name }}</div>
                    <div class="small text-muted">{{ Str::limit($cat->description, 45) }}</div>
                </a>
            </div>
        @endforeach
    </div>
</section>

<!-- Sản phẩm nổi bật -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold text-espresso mb-0">Sản phẩm nổi bật</h2>
        <a href="{{ route('products.index') }}" class="small fw-semibold text-caramel text-decoration-none">Khám phá thêm →</a>
    </div>
    <div class="row g-3 g-md-4">
        @foreach($featuredProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                @include('partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>

<!-- Sản phẩm mới nhất -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold text-espresso mb-0">Mới rang tuần này</h2>
        <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="small fw-semibold text-caramel text-decoration-none">Xem toàn bộ →</a>
    </div>
    <div class="row g-3 g-md-4">
        @foreach($latestProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                @include('partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>

<!-- Thông tin cửa hàng -->
<section class="container my-5">
    <div class="p-4 p-md-5 rounded-4 bg-cream border">
        <div class="row align-items-center g-4">
            <div class="col-md-8">
                <h2 class="h4 fw-bold text-espresso mb-2">Ghé thăm cửa hàng DrinkDrink Coffee</h2>
                <p class="text-muted mb-3">Đặt hàng trực tuyến và nhận ngay tại quầy miễn phí phí giao, hoặc trải nghiệm thử nếm các mẻ cà phê mới nhất.</p>
                <div class="small">
                    <div class="mb-1"><i class="bi bi-geo-alt-fill text-caramel me-2"></i><strong>Địa chỉ:</strong> {{ $storeInfo['address'] }}</div>
                    <div class="mb-1"><i class="bi bi-clock-fill text-caramel me-2"></i><strong>Giờ mở cửa:</strong> {{ $storeInfo['opening_hours'] }}</div>
                    <div><i class="bi bi-telephone-fill text-caramel me-2"></i><strong>Hotline:</strong> {{ $storeInfo['phone'] }}</div>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Mua sắm ngay</a>
            </div>
        </div>
    </div>
</section>
@endsection
