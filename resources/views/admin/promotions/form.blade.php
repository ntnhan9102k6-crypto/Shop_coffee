@extends('layouts.admin')

@php $isEdit = $promotion->exists; @endphp
@section('title', $isEdit ? 'Sửa mã giảm giá' : 'Tạo mã giảm giá')
@section('page_title', $isEdit ? 'Cập nhật mã: ' . $promotion->code : 'Tạo mã giảm giá mới')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ $isEdit ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}">
                    @csrf
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="code" class="form-label fw-semibold">Mã code <span class="text-danger">*</span></label>
                            <input type="text" id="code" name="code" value="{{ old('code', $promotion->code) }}"
                                   class="form-control text-uppercase @error('code') is-invalid @enderror" required>
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-8">
                            <label for="name" class="form-label fw-semibold">Tên chương trình <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $promotion->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="discount_type" class="form-label fw-semibold">Loại giảm giá <span class="text-danger">*</span></label>
                            <select id="discount_type" name="discount_type" class="form-select @error('discount_type') is-invalid @enderror" required>
                                @foreach($discountTypes as $type)
                                    <option value="{{ $type->value }}" @selected(old('discount_type', $promotion->discount_type?->value ?? $promotion->discount_type) === $type->value)>
                                        {{ $type->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('discount_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="value" class="form-label fw-semibold">Giá trị giảm <span class="text-danger">*</span></label>
                            <input type="number" id="value" name="value" min="1" value="{{ old('value', $promotion->value) }}"
                                   class="form-control @error('value') is-invalid @enderror" required>
                            @error('value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="max_discount" class="form-label fw-semibold">Giảm tối đa (VNĐ)</label>
                            <input type="number" id="max_discount" name="max_discount" min="0" value="{{ old('max_discount', $promotion->max_discount) }}"
                                   class="form-control @error('max_discount') is-invalid @enderror" placeholder="Để trống nếu không giới hạn">
                            @error('max_discount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="min_order_amount" class="form-label fw-semibold">Đơn tối thiểu (VNĐ)</label>
                            <input type="number" id="min_order_amount" name="min_order_amount" min="0"
                                   value="{{ old('min_order_amount', $promotion->min_order_amount ?? 0) }}"
                                   class="form-control @error('min_order_amount') is-invalid @enderror">
                            @error('min_order_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="usage_limit" class="form-label fw-semibold">Giới hạn lượt dùng</label>
                            <input type="number" id="usage_limit" name="usage_limit" min="1" value="{{ old('usage_limit', $promotion->usage_limit) }}"
                                   class="form-control @error('usage_limit') is-invalid @enderror" placeholder="Không giới hạn">
                            @error('usage_limit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" @selected(old('status', $promotion->status) === 'active')>Hoạt động</option>
                                <option value="inactive" @selected(old('status', $promotion->status) === 'inactive')>Tạm ngưng</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="start_at" class="form-label fw-semibold">Bắt đầu <span class="text-danger">*</span></label>
                            <input type="datetime-local" id="start_at" name="start_at"
                                   value="{{ old('start_at', $promotion->start_at?->format('Y-m-d\TH:i')) }}"
                                   class="form-control @error('start_at') is-invalid @enderror" required>
                            @error('start_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="end_at" class="form-label fw-semibold">Kết thúc <span class="text-danger">*</span></label>
                            <input type="datetime-local" id="end_at" name="end_at"
                                   value="{{ old('end_at', $promotion->end_at?->format('Y-m-d\TH:i')) }}"
                                   class="form-control @error('end_at') is-invalid @enderror" required>
                            @error('end_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.promotions.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Lưu thay đổi' : 'Tạo mã giảm giá' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
