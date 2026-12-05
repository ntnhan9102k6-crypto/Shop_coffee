@extends('layouts.admin')

@section('title', 'Chi tiết đơn ' . $order->order_code)
@section('page_title', 'Đơn hàng #' . $order->order_code)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
    </a>
    <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="btn btn-sm btn-outline-dark">
        <i class="bi bi-printer me-1"></i>In hóa đơn
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Sản phẩm trong đơn -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Sản phẩm đã đặt</h6>
                <span class="badge {{ $order->status->badgeClass() }} fs-6">{{ $order->status->label() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>Sản phẩm</th>
                                <th>SKU</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-center">SL</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $item->product_name_snapshot }}</div>
                                        <div class="small text-muted">{{ $item->variant_label_snapshot }}</div>
                                    </td>
                                    <td><code>{{ $item->sku_snapshot }}</code></td>
                                    <td class="text-end">{{ format_vnd($item->unit_price) }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end fw-semibold">{{ format_vnd($item->line_total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="4" class="text-end">Tạm tính:</td>
                                <td class="text-end fw-semibold">{{ format_vnd($order->subtotal) }}</td>
                            </tr>
                            @if($order->discount_amount > 0)
                                <tr>
                                    <td colspan="4" class="text-end text-success">
                                        Giảm giá {{ $order->promotion ? '(' . $order->promotion->code . ')' : '' }}:
                                    </td>
                                    <td class="text-end text-success">-{{ format_vnd($order->discount_amount) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="4" class="text-end">Phí vận chuyển:</td>
                                <td class="text-end">{{ $order->shipping_fee > 0 ? format_vnd($order->shipping_fee) : 'Miễn phí' }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end fw-bold fs-5">Tổng cộng:</td>
                                <td class="text-end fw-bold fs-5 text-caramel">{{ format_vnd($order->total) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Lịch sử trạng thái -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-bold">Lịch sử xử lý đơn hàng</div>
            <div class="card-body">
                @if($order->histories->isEmpty())
                    <p class="text-muted small mb-0">Chưa có lịch sử chuyển trạng thái.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($order->histories as $history)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div>
                                        @if($history->old_status)
                                            <span class="badge bg-light text-dark border">{{ $history->old_status_label }}</span>
                                            <i class="bi bi-arrow-right mx-1 small"></i>
                                        @endif
                                        <span class="badge {{ \App\Enums\OrderStatus::tryFrom($history->new_status)?->badgeClass() ?? 'bg-secondary' }}">
                                            {{ $history->new_status_label }}
                                        </span>
                                    </div>
                                    @if($history->note)
                                        <div class="small text-muted mt-1">Ghi chú: {{ $history->note }}</div>
                                    @endif
                                    <div class="small text-muted">Người thực hiện: {{ $history->changer?->name ?? 'Hệ thống' }}</div>
                                </div>
                                <span class="small text-muted">{{ $history->changed_at?->format('d/m/Y H:i') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Chuyển trạng thái đơn hàng -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 fw-bold">Cập nhật trạng thái</div>
            <div class="card-body">
                @if($allowedTransitions === [])
                    <div class="alert alert-light border mb-0 small text-muted">
                        Đơn hàng đang ở trạng thái cuối ({{ $order->status->label() }}), không thể chuyển tiếp.
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="expected_updated_at" value="{{ $order->updated_at?->toIso8601String() }}">

                        <div class="mb-3">
                            <label for="status" class="form-label small fw-semibold">Trạng thái tiếp theo</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach($allowedTransitions as $nextStatus)
                                    <option value="{{ $nextStatus->value }}">{{ $nextStatus->label() }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="note" class="form-label small fw-semibold">Ghi chú (bắt buộc nếu hủy đơn)</label>
                            <textarea id="note" name="note" rows="2" class="form-control @error('note') is-invalid @enderror" placeholder="Nhập ghi chú xử lý hoặc lý do hủy...">{{ old('note') }}</textarea>
                            @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-arrow-repeat me-1"></i>Cập nhật trạng thái
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Thông tin thanh toán -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 fw-bold">Thanh toán</div>
            <div class="card-body">
                @if($order->payment)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Phương thức:</span>
                        <span class="fw-semibold small">{{ $order->payment->method->label() }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Trạng thái:</span>
                        <span class="badge {{ $order->payment->status->badgeClass() }}">{{ $order->payment->status->label() }}</span>
                    </div>
                    @if($order->payment->transaction_ref)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Mã giao dịch:</span>
                            <code class="small">{{ $order->payment->transaction_ref }}</code>
                        </div>
                    @endif
                    @if($order->payment->paid_at)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Xác nhận lúc:</span>
                            <span class="small">{{ $order->payment->paid_at->format('d/m/Y H:i') }}</span>
                        </div>
                    @endif

                    @if($order->payment->status !== \App\Enums\PaymentStatus::Paid && $order->payment->status !== \App\Enums\PaymentStatus::Refunded && $order->status !== \App\Enums\OrderStatus::Cancelled)
                        <hr>
                        <form method="POST" action="{{ route('admin.orders.confirm-payment', $order) }}">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Mã tham chiếu giao dịch (nếu có)</label>
                                <input type="text" name="transaction_ref" class="form-control form-control-sm" placeholder="VD: VCB123456">
                            </div>
                            <button type="submit" class="btn btn-sm btn-success w-100">
                                <i class="bi bi-check-circle me-1"></i>Xác nhận đã thanh toán
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>

        <!-- Thông tin giao nhận -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-bold">Thông tin nhận hàng</div>
            <div class="card-body small">
                <div class="mb-2"><strong>Hình thức:</strong> {{ $order->delivery_method->label() }}</div>
                <div class="mb-2"><strong>Người nhận:</strong> {{ $order->recipient }}</div>
                <div class="mb-2"><strong>SĐT:</strong> {{ $order->phone }}</div>
                <div class="mb-2">
                    <strong>Địa chỉ:</strong>
                    {{ $order->delivery_method === \App\Enums\DeliveryMethod::Pickup ? ('Nhận tại cửa hàng: ' . $storeAddress) : $order->shipping_address }}
                </div>
                @if($order->note)
                    <div class="mb-0"><strong>Ghi chú khách hàng:</strong> {{ $order->note }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
