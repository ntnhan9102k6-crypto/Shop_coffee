@extends('layouts.admin')

@section('title', 'Thêm sản phẩm mới')
@section('page_title', 'Thêm sản phẩm mới')

@section('content')
<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 fw-bold">Thông tin sản phẩm</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-semibold">Danh mục <span class="text-danger">*</span></label>
                            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Chọn danh mục --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="coffee_type" class="form-label fw-semibold">Loại sản phẩm <span class="text-danger">*</span></label>
                            <select id="coffee_type" name="coffee_type" class="form-select @error('coffee_type') is-invalid @enderror" required>
                                @foreach($coffeeTypes as $type)
                                    <option value="{{ $type->value }}" @selected(old('coffee_type') === $type->value)>{{ $type->label() }}</option>
                                @endforeach
                            </select>
                            @error('coffee_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="origin" class="form-label fw-semibold">Xuất xứ / Vùng trồng</label>
                            <input type="text" id="origin" name="origin" value="{{ old('origin') }}"
                                   placeholder="VD: Cầu Đất, Lâm Đồng"
                                   class="form-control @error('origin') is-invalid @enderror">
                            @error('origin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="roast_level" class="form-label fw-semibold">Mức độ rang</label>
                            <input type="text" id="roast_level" name="roast_level" value="{{ old('roast_level') }}"
                                   placeholder="VD: Medium Roast / Rang vừa"
                                   class="form-control @error('roast_level') is-invalid @enderror">
                            @error('roast_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label fw-semibold">Mô tả ngắn</label>
                        <textarea id="short_description" name="short_description" rows="2"
                                  class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description') }}</textarea>
                        @error('short_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label for="description" class="form-label fw-semibold">Mô tả chi tiết</label>
                        <textarea id="description" name="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 fw-bold">Biến thể đầu tiên (tùy chọn khi lưu nháp, bắt buộc khi xuất bản)</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="initial_sku" class="form-label small fw-semibold">Mã SKU</label>
                            <input type="text" id="initial_sku" name="initial_sku" value="{{ old('initial_sku') }}"
                                   placeholder="VD: ARA-CD-250G" class="form-control @error('initial_sku') is-invalid @enderror">
                            @error('initial_sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="initial_price" class="form-label small fw-semibold">Giá bán (VNĐ)</label>
                            <input type="number" id="initial_price" name="initial_price" min="1" value="{{ old('initial_price') }}"
                                   class="form-control @error('initial_price') is-invalid @enderror">
                            @error('initial_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="initial_stock_qty" class="form-label small fw-semibold">Tồn kho ban đầu</label>
                            <input type="number" id="initial_stock_qty" name="initial_stock_qty" min="0" value="{{ old('initial_stock_qty', 20) }}"
                                   class="form-control @error('initial_stock_qty') is-invalid @enderror">
                            @error('initial_stock_qty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="initial_weight_gram" class="form-label small fw-semibold">Khối lượng (gram)</label>
                            <input type="number" id="initial_weight_gram" name="initial_weight_gram" min="1" value="{{ old('initial_weight_gram', 250) }}"
                                   class="form-control @error('initial_weight_gram') is-invalid @enderror">
                            @error('initial_weight_gram')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="initial_grind_type" class="form-label small fw-semibold">Kiểu xay / Quy cách</label>
                            <input type="text" id="initial_grind_type" name="initial_grind_type" value="{{ old('initial_grind_type', 'Nguyên hạt') }}"
                                   placeholder="VD: Nguyên hạt, Pha phin, Espresso" class="form-control @error('initial_grind_type') is-invalid @enderror">
                            @error('initial_grind_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 fw-bold">Xuất bản</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach($statuses as $status)
                                <option value="{{ $status->value }}" @selected(old('status', 'draft') === $status->value)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" @checked(old('is_featured'))>
                        <label class="form-check-label" for="is_featured">Sản phẩm nổi bật trang chủ</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Lưu sản phẩm
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Hủy bỏ</a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 fw-bold">Hình ảnh sản phẩm</div>
                <div class="card-body">
                    @include('admin.partials.media-picker', [
                        'multiple' => true,
                        'libraryImages' => $libraryImages,
                        'cloudinaryConfigured' => $cloudinaryConfigured,
                        'uid' => 'prod_create',
                    ])
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
