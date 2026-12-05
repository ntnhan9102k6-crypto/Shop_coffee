@extends('layouts.admin')

@section('title', 'Báo cáo thống kê')
@section('page_title', 'Báo cáo doanh thu & Sản phẩm')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Từ ngày</label>
                <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Đến ngày</label>
                <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Phương thức thanh toán</label>
                <select id="payment_method" name="payment_method" class="form-select form-select-sm">
                    <option value="">Tất cả</option>
                    @foreach($paymentMethods as $method)
                        <option value="{{ $method->value }}" @selected($paymentMethod === $method->value)>{{ $method->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-grow-1">
                    <i class="bi bi-funnel me-1"></i>Xem báo cáo
                </button>
                <a href="{{ route('admin.reports.export-csv', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>Xuất CSV
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Doanh thu hợp lệ</div>
                <div class="h4 fw-bold text-espresso mb-0">{{ format_vnd($totalRevenue) }}</div>
                <div class="small text-muted mt-1">{{ $eligibleCount }} đơn đã giao & thanh toán</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Giá trị đơn trung bình</div>
                <div class="h4 fw-bold text-caramel mb-0">{{ format_vnd($avgOrderValue) }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Tổng giảm giá đã áp dụng</div>
                <div class="h4 fw-bold text-success mb-0">{{ format_vnd($totalDiscount) }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Tổng phí vận chuyển</div>
                <div class="h4 fw-bold text-secondary mb-0">{{ format_vnd($totalShippingFee) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 fw-bold">Biểu đồ doanh thu theo ngày</div>
    <div class="card-body">
        <canvas id="reportRevenueChart" height="100"></canvas>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 fw-bold">Top 10 sản phẩm bán chạy</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>SKU</th>
                                <th>Tên sản phẩm</th>
                                <th class="text-center">SL bán</th>
                                <th class="text-end">Doanh số</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $item)
                                <tr>
                                    <td><code>{{ $item->sku_snapshot }}</code></td>
                                    <td class="fw-medium">{{ $item->product_name_snapshot }}</td>
                                    <td class="text-center fw-bold">{{ $item->total_qty }}</td>
                                    <td class="text-end">{{ format_vnd($item->total_sales) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Chưa có dữ liệu bán hàng trong khoảng thời gian này.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 fw-bold">Thống kê theo trạng thái đơn</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Trạng thái</th>
                                <th class="text-center">Số đơn</th>
                                <th class="text-end">Tổng giá trị</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statuses as $status)
                                @php $row = $ordersByStatus->get($status->value); @endphp
                                <tr>
                                    <td><span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span></td>
                                    <td class="text-center">{{ $row->count ?? 0 }}</td>
                                    <td class="text-end">{{ format_vnd($row->amount ?? 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-bold">Hiệu quả mã giảm giá</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Mã</th>
                                <th class="text-center">Lượt dùng</th>
                                <th class="text-end">Tổng tiền giảm</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($promotionStats as $promo)
                                <tr>
                                    <td><code>{{ $promo->code }}</code></td>
                                    <td class="text-center">{{ $promo->orders_count }}</td>
                                    <td class="text-end">{{ format_vnd((int) ($promo->orders_sum_discount_amount ?? 0)) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Không có mã giảm giá.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const ctx = document.getElementById('reportRevenueChart');
    if (!ctx || typeof window.Chart === 'undefined') return;

    const url = new URL(@json(route('admin.reports.revenue-data')));
    url.searchParams.set('date_from', @json($dateFrom));
    url.searchParams.set('date_to', @json($dateTo));
    @if($paymentMethod)
        url.searchParams.set('payment_method', @json($paymentMethod));
    @endif

    try {
        const res = await fetch(url);
        const json = await res.json();
        if (!json.success) return;

        new window.Chart(ctx, {
            type: 'line',
            data: {
                labels: json.data.labels,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: json.data.values,
                    borderColor: '#3E2723',
                    backgroundColor: 'rgba(161, 103, 59, 0.2)',
                    tension: 0.3,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                plugins: {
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
    } catch (e) {
        console.error(e);
    }
});
</script>
@endpush
