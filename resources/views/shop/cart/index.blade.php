@extends('layouts.app')

@section('title', 'Giỏ hàng – DrinkDrink Coffee')

@section('content')
<div class="container py-4">
    <h1 class="h3 fw-bold text-espresso mb-4"><i class="bi bi-bag me-2"></i>Giỏ hàng của bạn</h1>

    @if($items->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-cart-x fs-1 text-muted mb-3"></i>
            <h2 class="h5 fw-bold">Giỏ hàng đang trống</h2>
            <p class="text-muted small mb-4">Hãy khám phá các loại cà phê hạt, cà phê phin và dụng cụ pha chế tại DrinkDrink Coffee.</p>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Tiếp tục mua sắm</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-cream">
                                    <tr>
                                        <th class="ps-4">Sản phẩm</th>
                                        <th>Đơn giá</th>
                                        <th style="width: 150px;">Số lượng</th>
                                        <th class="text-end">Thành tiền</th>
                                        <th class="text-end pe-4">Xóa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr class="{{ $item['is_available'] ? '' : 'table-warning' }}">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ $item['product']->primary_image_url }}" alt="{{ $item['product']->name }}"
                                                         width="64" height="64" class="rounded object-fit-cover border">
                                                    <div>
                                                        <a href="{{ route('products.show', $item['product']->slug) }}" class="fw-semibold text-espresso text-decoration-none">
                                                            {{ $item['product']->name }}
                                                        </a>
                                                        <div class="small text-muted">{{ $item['variant']->label }} • SKU: {{ $item['variant']->sku }}</div>
                                                        @if(!$item['is_available'])
                                                            <span class="badge bg-danger mt-1">{{ $item['unavailable_reason'] }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-semibold">{{ format_vnd($item['unit_price']) }}</td>
                                            <td>
                                                <form action="{{ route('cart.items.update', $item['variant_id']) }}" method="POST" class="d-flex gap-1 align-items-center">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                                           min="1" max="{{ max(1, min(99, $item['variant']->stock_qty)) }}"
                                                           class="form-control form-control-sm text-center" style="width: 68px;">
                                                    <button type="submit" class="btn btn-sm btn-outline-primary" title="Cập nhật">
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="text-end fw-bold text-caramel">{{ format_vnd($item['line_total']) }}</td>
                                            <td class="text-end pe-4">
                                                <form action="{{ route('cart.items.destroy', $item['variant_id']) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa dòng">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Tiếp tục mua sắm
                        </a>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Làm trống giỏ hàng</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold text-espresso mb-3">Tóm tắt đơn hàng</h2>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tạm tính</span>
                            <span class="fw-bold">{{ format_vnd($subtotal) }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3 small text-muted">
                            <span>Phí giao dự kiến</span>
                            <span>
                                @if($subtotal >= $freeShipThreshold)
                                    <span class="text-success fw-semibold">Miễn phí (0đ)</span>
                                @else
                                    {{ format_vnd($baseShippingFee) }}
                                @endif
                            </span>
                        </div>

                        @if($subtotal < $freeShipThreshold)
                            <div class="alert alert-info py-2 px-3 small mb-3">
                                Mua thêm <strong>{{ format_vnd($freeShipThreshold - $subtotal) }}</strong> để được miễn phí vận chuyển!
                            </div>
                        @else
                            <div class="alert alert-success py-2 px-3 small mb-3">
                                <i class="bi bi-check-circle me-1"></i>Đơn hàng đủ điều kiện miễn phí giao hàng!
                            </div>
                        @endif

                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold text-espresso mb-4">
                            <span>Tạm tính cuối</span>
                            <span class="text-caramel">{{ format_vnd($subtotal) }}</span>
                        </div>

                        @auth
                            @if(auth()->user()->isCustomer())
                                <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 py-2 fw-semibold">
                                    Tiến hành thanh toán <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @else
                                <div class="alert alert-warning small mb-0">
                                    Tài khoản quản trị/nhân viên không dùng để đặt đơn mua hàng.
                                </div>
                            @endif
                        @else
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 py-2 fw-semibold">
                                Đăng nhập để thanh toán <i class="bi bi-box-arrow-in-right ms-1"></i>
                            </a>
                            <div class="small text-muted text-center mt-2">Giỏ hàng của bạn sẽ được giữ nguyên sau khi đăng nhập.</div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
