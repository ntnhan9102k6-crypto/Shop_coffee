@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng')
@section('page_title', 'Danh sách đơn hàng')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Tìm kiếm</label>
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Mã đơn, người nhận, SĐT...">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Trạng thái</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Tất cả</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Hình thức nhận</label>
                <select name="delivery_method" class="form-select form-select-sm">
                    <option value="">Tất cả</option>
                    <option value="delivery" @selected(($filters['delivery_method'] ?? '') === 'delivery')>Giao tận nơi</option>
                    <option value="pickup" @selected(($filters['delivery_method'] ?? '') === 'pickup')>Nhận tại cửa hàng</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Từ ngày</label>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Đến ngày</label>
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="bi bi-funnel"></i></button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary" title="Xóa lọc"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Hình thức</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái đơn</th>
                        <th>Ngày đặt</th>
                        <th class="text-end">Tổng tiền</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="fw-bold">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none">{{ $order->order_code }}</a>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $order->recipient }}</div>
                                <div class="small text-muted">{{ $order->phone }}</div>
                            </td>
                            <td class="small">{{ $order->delivery_method->label() }}</td>
                            <td>
                                @if($order->payment)
                                    <div class="small">{{ $order->payment->method->label() }}</div>
                                    <span class="badge {{ $order->payment->status->badgeClass() }}">{{ $order->payment->status->label() }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
                            </td>
                            <td class="small text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end fw-bold text-espresso">{{ format_vnd($order->total) }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Xử lý
                                </a>
                                <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="In hóa đơn">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Không có đơn hàng nào phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders->hasPages())
        <div class="card-footer bg-white">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
