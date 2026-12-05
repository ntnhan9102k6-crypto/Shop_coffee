@extends('layouts.admin')

@php $isEdit = $banner->exists; @endphp
@section('title', $isEdit ? 'Sửa banner' : 'Thêm banner')
@section('page_title', $isEdit ? 'Cập nhật banner: ' . $banner->title : 'Thêm banner mới')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST"
                      action="{{ $isEdit ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
                      enctype="multipart/form-data">
                    @csrf
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Tiêu đề <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $banner->title) }}"
                               class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="subtitle" class="form-label fw-semibold">Phụ đề</label>
                        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}"
                               class="form-control @error('subtitle') is-invalid @enderror">
                        @error('subtitle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Hình ảnh banner @if(!$isEdit)<span class="text-danger">*</span>@endif
                        </label>
                        @if($isEdit && $banner->image_path)
                            <div class="mb-2">
                                <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="img-fluid rounded border" style="max-height: 160px;">
                            </div>
                        @endif
                        @include('admin.partials.media-picker', [
                            'multiple' => false,
                            'libraryImages' => $libraryImages,
                            'cloudinaryConfigured' => $cloudinaryConfigured,
                            'uid' => 'banner_form',
                        ])
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="link_url" class="form-label fw-semibold">Đường dẫn khi nhấn</label>
                            <input type="text" id="link_url" name="link_url" value="{{ old('link_url', $banner->link_url) }}"
                                   placeholder="/products hoặc https://..." class="form-control @error('link_url') is-invalid @enderror">
                            @error('link_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label for="sort_order" class="form-label fw-semibold">Thứ tự</label>
                            <input type="number" id="sort_order" name="sort_order" min="0"
                                   value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
                                   class="form-control @error('sort_order') is-invalid @enderror">
                            @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label for="status" class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" @selected(old('status', $banner->status) === 'active')>Hiển thị</option>
                                <option value="inactive" @selected(old('status', $banner->status) === 'inactive')>Đang ẩn</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="start_at" class="form-label fw-semibold">Hiển thị từ</label>
                            <input type="datetime-local" id="start_at" name="start_at"
                                   value="{{ old('start_at', $banner->start_at?->format('Y-m-d\TH:i')) }}"
                                   class="form-control @error('start_at') is-invalid @enderror">
                            @error('start_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="end_at" class="form-label fw-semibold">Hiển thị đến</label>
                            <input type="datetime-local" id="end_at" name="end_at"
                                   value="{{ old('end_at', $banner->end_at?->format('Y-m-d\TH:i')) }}"
                                   class="form-control @error('end_at') is-invalid @enderror">
                            @error('end_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Lưu thay đổi' : 'Tạo banner' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
