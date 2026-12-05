@extends('layouts.app')

@section('title', 'Chi tiết đơn #'.$order->order_code.' – DrinkDrink Coffee')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <a href="{{ route('account.orders.index') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Quay lại danh sách đơn</a>
            <h1 class="h4 fw-bold text-espresso mt-1 mb-0">Đơn hàng #{{ $order->order_code }}</h1>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge {{ $order->status->badgeClass() }} fs-6">{{ $order->status->label() }}</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Sản phẩm đã đặt -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold text-espresso mb-3">Sản phẩm trong đơn</h2>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end">Đơn giá chốt</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $item->product_name_snapshot }}</div>
                                            <div class="small text-muted">{{ $item->variant_label_snapshot }} • SKU: {{ $item->sku_snapshot }}</div>
                                            @if(in_array($order->status, [\App\Enums\OrderStatus::Delivered, \App\Enums\OrderStatus::Completed], true) && !$item->review && $item->variant?->product)
                                                <a href="{{ route('products.show', $item->variant->product->slug) }}#comment" class="btn btn-outline-warning btn-sm mt-1">
                                                    <i class="bi bi-star me-1"></i>Đánh giá sản phẩm
                                                </a>
                                            @elseif($item->review)
                                                <span class="badge bg-success mt-1">Đã đánh giá {{ $item->review->rating }}★</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">{{ format_vnd($item->unit_price) }}</td>
                                        <td class="text-end fw-semibold">{{ format_vnd($item->line_total) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr><td colspan="3" class="text-end">Tạm tính</td><td class="text-end">{{ format_vnd($order->subtotal) }}</td></tr>
                                <tr><td colspan="3" class="text-end">Giảm giá {{ $order->promotion ? '('.$order->promotion->code.')' : '' }}</td><td class="text-end text-success">-{{ format_vnd($order->discount_amount) }}</td></tr>
                                <tr><td colspan="3" class="text-end">Phí vận chuyển</td><td class="text-end">{{ format_vnd($order->shipping_fee) }}</td></tr>
                                <tr class="fw-bold fs-6"><td colspan="3" class="text-end">Tổng thanh toán</td><td class="text-end text-caramel">{{ format_vnd($order->total) }}</td></tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Timeline trạng thái -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold text-espresso mb-3">Lịch sử trạng thái đơn hàng</h2>
                    <ul class="list-unstyled mb-0">
                        @foreach($order->histories as $history)
                            <li class="border-start border-2 border-primary ps-3 pb-3 position-relative">
                                <div class="fw-semibold small">{{ $history->new_status_label }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">
                                    {{ $history->changed_at->format('d/m/Y H:i') }}
                                    @if($history->changer) • bởi {{ $history->changer->name }} @endif
                                </div>
                                @if($history->note)
                                    <div class="small text-secondary mt-1">{{ $history->note }}</div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold text-espresso mb-3">Thông tin giao nhận & Thanh toán</h2>
                    <div class="small mb-2"><strong>Người nhận:</strong> {{ $order->recipient }}</div>
                    <div class="small mb-2"><strong>Điện thoại:</strong> {{ $order->phone }}</div>
                    <div class="small mb-2"><strong>Hình thức:</strong> {{ $order->delivery_method->label() }}</div>
                    <div class="small mb-2">
                        <strong>Địa chỉ:</strong>
                        {{ $order->delivery_method === \App\Enums\DeliveryMethod::Pickup ? $storeAddress : $order->shipping_address }}
                    </div>
                    @if($order->note)
                        <div class="small mb-2"><strong>Ghi chú:</strong> {{ $order->note }}</div>
                    @endif
                    @if($order->cancel_reason)
                        <div class="alert alert-secondary small py-2 mt-2 mb-0">
                            <strong>Lý do hủy:</strong> {{ $order->cancel_reason }}
                        </div>
                    @endif

                    <hr>
                    @if($order->payment)
                        <div class="small mb-1"><strong>Phương thức:</strong> {{ $order->payment->method->label() }}</div>
                        <div class="small mb-1">
                            <strong>Thanh toán:</strong>
                            <span class="badge {{ $order->payment->status->badgeClass() }}">{{ $order->payment->status->label() }}</span>
                        </div>
                        @if($order->payment->method === \App\Enums\PaymentMethod::BankTransfer && $order->payment->status === \App\Enums\PaymentStatus::Unpaid && $order->status !== \App\Enums\OrderStatus::Cancelled)
                            <div class="alert alert-info small mt-2 mb-0">
                                <div><strong>Chuyển khoản:</strong> {{ $bankInfo }}</div>
                                <div>Nội dung: <strong>{{ $order->order_code }}</strong></div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            @can('cancel', $order)
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h2 class="h6 fw-bold text-danger mb-2">Hủy đơn hàng</h2>
                        <p class="small text-muted">Bạn có thể hủy đơn hàng khi đơn đang ở trạng thái Chờ xác nhận.</p>
                        <form method="POST" action="{{ route('account.orders.cancel', $order->order_code) }}">
                            @csrf
                            <div class="mb-3">
                                <label for="cancel_reason" class="form-label small fw-semibold">Lý do hủy đơn <span class="text-danger">*</span></label>
                                <input type="text" id="cancel_reason" name="cancel_reason" class="form-control form-control-sm" required placeholder="Nhập lý do hủy...">
                            </div>
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Xác nhận hủy đơn hàng này?')">
                                Hủy đơn hàng
                            </button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>
    </div>
</div>
@endsection
