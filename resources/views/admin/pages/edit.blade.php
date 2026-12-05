@extends('layouts.admin')

@section('title', 'Sửa trang: ' . $page->title)
@section('page_title', 'Chỉnh sửa trang: ' . $page->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.pages.update', $page) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label for="title" class="form-label fw-semibold">Tiêu đề trang <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" value="{{ old('title', $page->title) }}"
                                   class="form-control @error('title') is-invalid @enderror" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" @selected(old('status', $page->status) === 'active')>Hiển thị</option>
                                <option value="hidden" @selected(old('status', $page->status) === 'hidden')>Đang ẩn</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="content" class="form-label fw-semibold">Nội dung (hỗ trợ HTML) <span class="text-danger">*</span></label>
                        <textarea id="content" name="content" rows="12"
                                  class="form-control font-monospace @error('content') is-invalid @enderror" required>{{ old('content', $page->content) }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Lưu nội dung
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
