@extends('layouts.admin')

@section('title', 'Quản lý danh mục')
@section('page_title', 'Danh mục sản phẩm')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $keyword }}" class="form-control form-control-sm" placeholder="Tìm theo tên danh mục...">
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
            @if($keyword !== '')
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-danger">Xóa lọc</a>
            @endif
        </form>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Thêm danh mục
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>ID</th>
                        <th>Tên danh mục</th>
                        <th>Slug</th>
                        <th>Danh mục cha</th>
                        <th class="text-center">Thứ tự</th>
                        <th class="text-center">Số sản phẩm</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>#{{ $category->id }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td><code class="small">{{ $category->slug }}</code></td>
                            <td>{{ $category->parent?->name ?? '—' }}</td>
                            <td class="text-center">{{ $category->sort_order }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $category->products_count }}</span>
                            </td>
                            <td class="text-center">
                                @if($category->status === 'active')
                                    <span class="badge bg-success">Hiển thị</span>
                                @else
                                    <span class="badge bg-secondary">Đang ẩn</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Sửa
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-action="{{ route('admin.categories.destroy', $category) }}"
                                        data-message="Bạn có chắc chắn muốn xóa danh mục &quot;{{ $category->name }}&quot;?">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Không tìm thấy danh mục nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($categories->hasPages())
        <div class="card-footer bg-white">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
