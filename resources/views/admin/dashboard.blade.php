@extends('layouts.admin')

@section('title', 'Tổng quan')
@section('page_title', 'Tổng quan hệ thống')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Doanh thu hôm nay</div>
                        <div class="h4 fw-bold text-espresso mb-0">{{ format_vnd($todayRevenue) }}</div>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-3">
                        <i class="bi bi-cash-coin fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Doanh thu tháng {{ now()->month }}</div>
                        <div class="h4 fw-bold text-caramel mb-0">{{ format_vnd($monthRevenue) }}</div>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary p-2 rounded-3">
                        <i class="bi bi-graph-up-arrow fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Đơn chờ xác nhận</div>
                        <div class="h4 fw-bold text-warning mb-0">{{ number_format($pendingOrdersCount) }}</div>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning p-2 rounded-3">
                        <i class="bi bi-hourglass-split fs-5"></i>
                    </span>
                </div>
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="small text-decoration-none d-inline-block mt-2">
                    Xem đơn chờ <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Biến thể sắp hết hàng</div>
                        <div class="h4 fw-bold text-danger mb-0">{{ number_format($lowStockCount) }}</div>
                    </div>
                    <span class="badge bg-danger bg-opacity-10 text-danger p-2 rounded-3">
                        <i class="bi bi-exclamation-triangle fs-5"></i>
                    </span>
                </div>
                <a href="{{ route('admin.inventory.index', ['low_stock' => 1]) }}" class="small text-decoration-none d-inline-block mt-2">
                    Kiểm tra kho <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line me-2 text-caramel"></i>Doanh thu 7 ngày gần nhất</h6>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-secondary">Báo cáo chi tiết</a>
                @endif
            </div>
            <div class="card-body">
                <canvas id="revenue7DaysChart" height="140"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-box-seam me-2 text-danger"></i>Cảnh báo tồn kho thấp</h6>
                <a href="{{ route('admin.inventory.index', ['low_stock' => 1]) }}" class="btn btn-sm btn-outline-danger">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                @if($lowStockVariants->isEmpty())
                    <div class="p-4 text-center text-muted small">Không có biến thể nào dưới ngưỡng tồn kho tối thiểu.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>SKU</th>
                                    <th>Sản phẩm</th>
                                    <th class="text-end">Tồn / Ngưỡng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockVariants as $variant)
                                    <tr>
                                        <td><code>{{ $variant->sku }}</code></td>
                                        <td>
                                            <div class="fw-medium">{{ $variant->product->name }}</div>
                                            <div class="text-muted">{{ $variant->label }}</div>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-danger">{{ $variant->stock_qty }}</span>
                                            <span class="text-muted">/ {{ $variant->low_stock_threshold }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-espresso"></i>Đơn hàng mới nhất</h6>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Quản lý đơn hàng</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Thời gian</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Tổng tiền</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none">{{ $order->order_code }}</a>
                            </td>
                            <td>
                                <div>{{ $order->recipient }}</div>
                                <div class="small text-muted">{{ $order->phone }}</div>
                            </td>
                            <td class="small text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($order->payment)
                                    <div class="small">{{ $order->payment->method->label() }}</div>
                                    <span class="badge {{ $order->payment->status->badgeClass() }}">{{ $order->payment->status->label() }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
                            </td>
                            <td class="text-end fw-semibold">{{ format_vnd($order->total) }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> Chi tiết
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Chưa có đơn hàng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('revenue7DaysChart');
    if (!ctx || typeof window.Chart === 'undefined') return;

    new window.Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: @json($chartValues),
                backgroundColor: 'rgba(161, 103, 59, 0.8)',
                borderColor: '#3E2723',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (item) => new Intl.NumberFormat('vi-VN').format(item.raw) + 'đ'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (value) => new Intl.NumberFormat('vi-VN').format(value) + 'đ'
                    }
                }
            }
        }
    });
});
</script>
@endpush
