@extends('layouts.app')

@section('title', 'Đơn hàng của tôi – DrinkDrink Coffee')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="list-group shadow-sm">
                <a href="{{ route('account.profile') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-person me-2"></i>Hồ sơ cá nhân
                </a>
                <a href="{{ route('account.orders.index') }}" class="list-group-item list-group-item-action active">
                    <i class="bi bi-receipt me-2"></i>Đơn hàng của tôi
                </a>
                <a href="{{ route('account.addresses.index') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-geo-alt me-2"></i>Sổ địa chỉ
                </a>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <h1 class="h4 fw-bold text-espresso mb-0">Lịch sử đơn hàng</h1>
                <form method="GET" action="{{ route('account.orders.index') }}" class="d-flex gap-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            @forelse($orders as $order)
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-2 mb-3">
                            <div>
                                <a href="{{ route('account.orders.show', $order->order_code) }}" class="fw-bold text-espresso text-decoration-none">
                                    #{{ $order->order_code }}
                                </a>
                                <span class="small text-muted ms-2">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                @if($order->payment)
                                    <span class="badge {{ $order->payment->status->badgeClass() }}">{{ $order->payment->status->label() }}</span>
                                @endif
                                <span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
                            </div>
                        </div>

                        <div class="small text-muted mb-2">
                            @foreach($order->items as $item)
                                <div>{{ $item->product_name_snapshot }} ({{ $item->variant_label_snapshot }}) × {{ $item->quantity }}</div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-2">
                            <div>
                                <span class="small text-muted">Tổng thanh toán:</span>
                                <strong class="text-caramel ms-1">{{ format_vnd($order->total) }}</strong>
                            </div>
                            <a href="{{ route('account.orders.show', $order->order_code) }}" class="btn btn-outline-primary btn-sm">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm p-5 text-center">
                    <p class="text-muted mb-3">Bạn chưa có đơn hàng nào.</p>
                    <div><a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">Mua sắm ngay</a></div>
                </div>
            @endforelse

            <div class="mt-3">{{ $orders->links() }}</div>
        </div>
    </div>
</div>
@endsection
