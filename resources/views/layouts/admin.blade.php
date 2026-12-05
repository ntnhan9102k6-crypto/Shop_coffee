<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị') – DrinkDrink Coffee Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/admin.js'])
    @stack('styles')
</head>
<body class="bg-light">
    <div class="d-flex flex-column flex-lg-row min-vh-100">
        <!-- Sidebar Desktop & Mobile Toggle -->
        <aside class="admin-sidebar p-3 flex-shrink-0 no-print">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fw-bold fs-5 d-flex align-items-center gap-2">
                    <i class="bi bi-cup-hot-fill text-warning"></i>
                    <span>DrinkDrink Admin</span>
                </a>
                <button class="btn btn-sm btn-outline-light d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebarMenu">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="small text-white-50 mb-3 px-2">
                Xin chào, <strong class="text-white">{{ auth()->user()->name }}</strong>
                <span class="badge {{ auth()->user()->role->badgeClass() }} ms-1">{{ auth()->user()->role->label() }}</span>
            </div>

            <nav class="collapse d-lg-block" id="adminSidebarMenu">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>Tổng quan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                            <i class="bi bi-receipt me-2"></i>Đơn hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}" href="{{ route('admin.inventory.index') }}">
                            <i class="bi bi-boxes me-2"></i>Tồn kho
                        </a>
                    </li>

                    @if(auth()->user()->isAdmin())
                        <li class="nav-item mt-2 pt-2 border-top border-secondary">
                            <span class="text-uppercase text-white-50 px-2" style="font-size: 0.7rem;">Quản trị hệ thống</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                                <i class="bi bi-diagram-3 me-2"></i>Danh mục
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                                <i class="bi bi-bag-check me-2"></i>Sản phẩm & Biến thể
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}" href="{{ route('admin.promotions.index') }}">
                                <i class="bi bi-ticket-perforated me-2"></i>Mã giảm giá
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                <i class="bi bi-people me-2"></i>Người dùng
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                                <i class="bi bi-graph-up-arrow me-2"></i>Báo cáo thống kê
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}">
                                <i class="bi bi-images me-2"></i>Banner trang chủ
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}">
                                <i class="bi bi-file-earmark-text me-2"></i>Nội dung & Cấu hình
                            </a>
                        </li>
                    @endif

                    <li class="nav-item mt-3 pt-2 border-top border-secondary">
                        <a class="nav-link" href="{{ route('home') }}" target="_blank">
                            <i class="bi bi-shop me-2"></i>Xem cửa hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent text-warning">
                                <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-grow-1 d-flex flex-column min-w-0">
            <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center no-print">
                <h1 class="h5 mb-0 fw-bold text-espresso">@yield('page_title', 'Bảng điều khiển')</h1>
                <div class="small text-muted">{{ now()->format('d/m/Y H:i') }}</div>
            </header>

            <main class="p-3 p-md-4 flex-grow-1">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.delete-modal')
    @stack('scripts')
</body>
</html>
