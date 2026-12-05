@extends('layouts.app')

@section('title', 'Đặt hàng thành công – DrinkDrink Coffee')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5 text-center">
                    <div class="mb-3">
                        <span class="badge rounded-pill bg-success p-3 fs-3"><i class="bi bi-check-lg"></i></span>
                    </div>
                    <h1 class="h3 fw-bold text-espresso">Đặt hàng thành công!</h1>
                    <p class="text-muted">Mã đơn hàng của bạn là <strong class="text-caramel fs-5">{{ $order->order_code }}</strong></p>

                    @if($order->payment?->method === \App\Enums\PaymentMethod::BankTransfer && $order->payment?->status !== \App\Enums\PaymentStatus::Paid)
                        <div class="alert alert-info text-start mt-4">
                            <h2 class="h6 fw-bold"><i class="bi bi-qr-code me-2"></i>Hướng dẫn chuyển khoản ngân hàng</h2>
                            <p class="mb-1 small">Vui lòng chuyển khoản đúng số tiền <strong>{{ format_vnd($order->total) }}</strong> theo thông tin:</p>
                            <p class="mb-1 small fw-semibold">{{ $bankInfo }}</p>
                            <p class="mb-0 small">Nội dung chuyển khoản: <strong class="text-danger">{{ $order->order_code }}</strong></p>
                        </div>
                    @endif

                    <div class="text-start border rounded-3 p-3 p-md-4 mt-4 bg-cream">
                        <div class="row g-2 small mb-3">
                            <div class="col-sm-6"><strong>Người nhận:</strong> {{ $order->recipient }} ({{ $order->phone }})</div>
                            <div class="col-sm-6"><strong>Hình thức:</strong> {{ $order->delivery_method->label() }}</div>
                            <div class="col-12">
                                <strong>Địa chỉ:</strong>
                                {{ $order->delivery_method === \App\Enums\DeliveryMethod::Pickup ? $storeAddress : $order->shipping_address }}
                            </div>
                        </div>

                        <table class="table table-sm mb-0 bg-white rounded">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            {{ $item->product_name_snapshot }}
                                            <div class="small text-muted">{{ $item->variant_label_snapshot }}</div>
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">{{ format_vnd($item->line_total) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr><td colspan="2" class="text-end">Tạm tính</td><td class="text-end">{{ format_vnd($order->subtotal) }}</td></tr>
                                <tr><td colspan="2" class="text-end">Giảm giá</td><td class="text-end text-success">-{{ format_vnd($order->discount_amount) }}</td></tr>
                                <tr><td colspan="2" class="text-end">Phí giao hàng</td><td class="text-end">{{ format_vnd($order->shipping_fee) }}</td></tr>
                                <tr class="fw-bold"><td colspan="2" class="text-end">Tổng cộng</td><td class="text-end text-caramel">{{ format_vnd($order->total) }}</td></tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                        <a href="{{ route('account.orders.show', $order->order_code) }}" class="btn btn-primary">Theo dõi đơn hàng</a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Tiếp tục mua sắm</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
