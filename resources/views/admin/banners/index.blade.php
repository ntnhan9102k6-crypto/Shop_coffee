@extends('layouts.admin')

@section('title', 'Quản lý Banner')
@section('page_title', 'Banner trang chủ')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Danh sách banner ({{ $banners->total() }})</span>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Thêm banner
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th style="width: 140px;">Hình ảnh</th>
                        <th>Tiêu đề & Phụ đề</th>
                        <th>Liên kết</th>
                        <th>Thời gian hiển thị</th>
                        <th class="text-center">Thứ tự</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $banner)
                        <tr>
                            <td>
                                <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}"
                                     class="rounded border object-fit-cover" style="width: 120px; height: 54px;">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $banner->title }}</div>
                                <div class="small text-muted">{{ $banner->subtitle }}</div>
                            </td>
                            <td class="small">
                                @if($banner->link_url)
                                    <code>{{ $banner->link_url }}</code>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="small text-muted">
                                @if($banner->start_at || $banner->end_at)
                                    <div>Từ: {{ $banner->start_at?->format('d/m/Y H:i') ?? 'Không giới hạn' }}</div>
                                    <div>Đến: {{ $banner->end_at?->format('d/m/Y H:i') ?? 'Không giới hạn' }}</div>
                                @else
                                    Luôn hiển thị
                                @endif
                            </td>
                            <td class="text-center">{{ $banner->sort_order }}</td>
                            <td class="text-center">
                                @if($banner->status === 'active')
                                    <span class="badge bg-success">Hiển thị</span>
                                @else
                                    <span class="badge bg-secondary">Đang ẩn</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Sửa
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-action="{{ route('admin.banners.destroy', $banner) }}"
                                        data-message="Bạn có chắc chắn muốn xóa banner &quot;{{ $banner->title }}&quot;?">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Chưa có banner nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($banners->hasPages())
        <div class="card-footer bg-white">
            {{ $banners->links() }}
        </div>
    @endif
</div>
@endsection
