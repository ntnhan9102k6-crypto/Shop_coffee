@extends('layouts.admin')

@section('title', 'Quản lý sản phẩm')
@section('page_title', 'Sản phẩm & Biến thể')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Tìm kiếm</label>
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Tên sản phẩm hoặc SKU...">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Danh mục</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Tất cả danh mục</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Loại sản phẩm</label>
                <select name="coffee_type" class="form-select form-select-sm">
                    <option value="">Tất cả loại</option>
                    @foreach($coffeeTypes as $type)
                        <option value="{{ $type->value }}" @selected(($filters['coffee_type'] ?? '') === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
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
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Lọc</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary" title="Đặt lại"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Tổng số: {{ $products->total() }} sản phẩm</span>
        <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th style="width: 70px;">Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Loại</th>
                        <th class="text-center">Biến thể</th>
                        <th class="text-end">Giá từ</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                                     class="rounded border object-fit-cover" style="width: 52px; height: 52px;">
                            </td>
                            <td>
                                <div class="fw-semibold">
                                    {{ $product->name }}
                                    @if($product->is_featured)
                                        <span class="badge bg-warning text-dark ms-1">Nổi bật</span>
                                    @endif
                                </div>
                                <div class="small text-muted">{{ $product->origin ? 'Xuất xứ: ' . $product->origin : '' }}</div>
                            </td>
                            <td>{{ $product->category?->name ?? '—' }}</td>
                            <td class="small">{{ $product->coffee_type->label() }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $product->variants->count() }} biến thể</span>
                            </td>
                            <td class="text-end fw-semibold">
                                @php $minP = $product->variants->min('price'); @endphp
                                {{ $minP ? format_vnd($minP) : '—' }}
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $product->status->badgeClass() }}">{{ $product->status->label() }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Sửa
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-action="{{ route('admin.products.destroy', $product) }}"
                                        data-message="Bạn có chắc chắn muốn xóa mềm sản phẩm &quot;{{ $product->name }}&quot;?">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Không có sản phẩm nào phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($products->hasPages())
        <div class="card-footer bg-white">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
