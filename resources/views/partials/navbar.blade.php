@php
    $cartCount = app(\App\Services\CartService::class)->totalQuantity();
@endphp

<header class="sticky-top shadow-sm bg-white">
    <div class="bg-espresso text-white py-1 small">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><i class="bi bi-truck me-1"></i> Miễn phí giao hàng cho đơn từ 500.000đ • Nhập <strong>GIAM10</strong> giảm 10%</span>
            <span class="d-none d-md-inline"><i class="bi bi-telephone me-1"></i> Hotline: 028 3816 3318</span>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light bg-white py-2">
        <div class="container">
            <a class="navbar-brand fw-bold text-espresso d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-cup-hot-fill text-caramel fs-4"></i>
                <span>DrinkDrink <span class="text-caramel">Coffee</span></span>
            </a>

            <div class="d-flex align-items-center gap-2 order-lg-3">
                <a href="{{ route('cart.index') }}" class="btn btn-outline-primary position-relative">
                    <i class="bi bi-bag"></i>
                    <span class="d-none d-sm-inline ms-1">Giỏ hàng</span>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary js-cart-count">
                        {{ $cartCount }}
                    </span>
                </a>

                @auth
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>
                            <span class="d-none d-md-inline">{{ Str::limit(auth()->user()->name, 16) }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(auth()->user()->hasRole('admin', 'staff'))
                                <li><a class="dropdown-item fw-semibold text-primary" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Khu vực quản trị</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('account.profile') }}"><i class="bi bi-person me-2"></i>Hồ sơ cá nhân</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.orders.index') }}"><i class="bi bi-receipt me-2"></i>Đơn hàng của tôi</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.addresses.index') }}"><i class="bi bi-geo-alt me-2"></i>Sổ địa chỉ</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm d-none d-sm-inline-block">Đăng ký</a>
                @endauth

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse order-lg-2 mt-2 mt-lg-0" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold text-espresso' : '' }}" href="{{ route('home') }}">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active fw-semibold text-espresso' : '' }}" href="{{ route('products.index') }}">Sản phẩm</a>
                    </li>
                    @if(isset($navCategories) && $navCategories->isNotEmpty())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Danh mục</a>
                            <ul class="dropdown-menu">
                                @foreach($navCategories as $cat)
                                    <li>
                                        <a class="dropdown-item fw-semibold" href="{{ route('categories.show', $cat->slug) }}">{{ $cat->name }}</a>
                                    </li>
                                    @foreach($cat->children as $child)
                                        <li>
                                            <a class="dropdown-item ps-4 small text-muted" href="{{ route('categories.show', $child->slug) }}">↳ {{ $child->name }}</a>
                                        </li>
                                    @endforeach
                                @endforeach
                            </ul>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pages.show', 'gioi-thieu') }}">Giới thiệu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pages.show', 'lien-he') }}">Liên hệ</a>
                    </li>
                </ul>

                <form action="{{ route('products.index') }}" method="GET" class="d-flex position-relative me-lg-3 my-2 my-lg-0 search-form-nav">
                    <div class="input-group input-group-sm">
                        <input type="search"
                               name="q"
                               value="{{ request('q') }}"
                               class="form-control js-search-suggest-input"
                               placeholder="Tìm cà phê, SKU..."
                               aria-label="Tìm kiếm sản phẩm"
                               autocomplete="off">
                        <button class="btn btn-primary" type="submit" aria-label="Tìm kiếm">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="search-suggest-dropdown d-none js-search-suggest-results"></div>
                </form>
            </div>
        </div>
    </nav>
</header>
