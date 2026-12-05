@extends('layouts.admin')

@section('title', 'Quản lý mã giảm giá')
@section('page_title', 'Mã giảm giá & Khuyến mãi')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="GET" action="{{ route('admin.promotions.index') }}" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $keyword }}" class="form-control form-control-sm" placeholder="Tìm theo mã hoặc tên...">
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
            @if($keyword !== '')
                <a href="{{ route('admin.promotions.index') }}" class="btn btn-sm btn-outline-danger">Xóa lọc</a>
            @endif
        </form>
        <a href="{{ route('admin.promotions.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tạo mã giảm giá
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>Mã code</th>
                        <th>Tên chương trình</th>
                        <th>Mức giảm</th>
                        <th>Đơn tối thiểu</th>
                        <th>Thời gian áp dụng</th>
                        <th class="text-center">Lượt dùng</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promotions as $promo)
                        <tr>
                            <td><code class="fw-bold fs-6">{{ $promo->code }}</code></td>
                            <td>{{ $promo->name }}</td>
                            <td>
                                @if($promo->discount_type->value === 'percent')
                                    <span class="fw-semibold text-primary">{{ $promo->value }}%</span>
                                    @if($promo->max_discount)
                                        <div class="small text-muted">Tối đa {{ format_vnd($promo->max_discount) }}</div>
                                    @endif
                                @else
                                    <span class="fw-semibold text-primary">{{ format_vnd($promo->value) }}</span>
                                @endif
                            </td>
                            <td>{{ format_vnd($promo->min_order_amount) }}</td>
                            <td class="small">
                                <div>Từ: {{ $promo->start_at?->format('d/m/Y H:i') }}</div>
                                <div>Đến: {{ $promo->end_at?->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="text-center">
                                {{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}
                            </td>
                            <td class="text-center">
                                @if($promo->status === 'active')
                                    @if($promo->end_at && $promo->end_at->isPast())
                                        <span class="badge bg-secondary">Hết hạn</span>
                                    @else
                                        <span class="badge bg-success">Hoạt động</span>
                                    @endif
                                @else
                                    <span class="badge bg-warning text-dark">Tạm ngưng</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.promotions.edit', $promo) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Sửa
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-action="{{ route('admin.promotions.destroy', $promo) }}"
                                        data-message="Bạn có chắc chắn muốn xóa mềm mã giảm giá &quot;{{ $promo->code }}&quot;?">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Chưa có mã giảm giá nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($promotions->hasPages())
        <div class="card-footer bg-white">
            {{ $promotions->links() }}
        </div>
    @endif
</div>
@endsection
