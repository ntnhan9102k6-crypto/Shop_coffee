@extends('layouts.admin')

@section('title', 'Chỉnh sửa sản phẩm')
@section('page_title', 'Chỉnh sửa: ' . $product->name)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <!-- Form cập nhật thông tin chung -->
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Thông tin sản phẩm</span>
                    <span class="badge {{ $product->status->badgeClass() }}">{{ $product->status->label() }}</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-semibold">Danh mục <span class="text-danger">*</span></label>
                            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="coffee_type" class="form-label fw-semibold">Loại sản phẩm <span class="text-danger">*</span></label>
                            <select id="coffee_type" name="coffee_type" class="form-select @error('coffee_type') is-invalid @enderror" required>
                                @foreach($coffeeTypes as $type)
                                    <option value="{{ $type->value }}" @selected(old('coffee_type', $product->coffee_type->value) === $type->value)>{{ $type->label() }}</option>
                                @endforeach
                            </select>
                            @error('coffee_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="origin" class="form-label fw-semibold">Xuất xứ / Vùng trồng</label>
                            <input type="text" id="origin" name="origin" value="{{ old('origin', $product->origin) }}"
                                   class="form-control @error('origin') is-invalid @enderror">
                            @error('origin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="roast_level" class="form-label fw-semibold">Mức độ rang</label>
                            <input type="text" id="roast_level" name="roast_level" value="{{ old('roast_level', $product->roast_level) }}"
                                   class="form-control @error('roast_level') is-invalid @enderror">
                            @error('roast_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label fw-semibold">Mô tả ngắn</label>
                        <textarea id="short_description" name="short_description" rows="2"
                                  class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $product->short_description) }}</textarea>
                        @error('short_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Mô tả chi tiết</label>
                        <textarea id="description" name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold">Trạng thái</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $product->status->value) === $status->value)>{{ $status->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch pb-2">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
                                       @checked(old('is_featured', $product->is_featured))>
                                <label class="form-check-label" for="is_featured">Nổi bật trang chủ</label>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-lg me-1"></i>Cập nhật thông tin
                            </button>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top">
                        <label class="form-label fw-semibold small mb-2">Thêm hình ảnh (từ máy, thư viện máy chủ hoặc Cloudinary)</label>
                        @include('admin.partials.media-picker', [
                            'multiple' => true,
                            'libraryImages' => $libraryImages,
                            'cloudinaryConfigured' => $cloudinaryConfigured,
                            'uid' => 'prod_edit',
                        ])
                    </div>
                </div>
            </div>
        </form>

        <!-- Quản lý biến thể -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-bold">Danh sách biến thể (SKU)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>SKU</th>
                                <th>Khối lượng (g)</th>
                                <th>Kiểu xay</th>
                                <th>Giá bán (đ)</th>
                                <th>Tồn kho</th>
                                <th>Trạng thái</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->variants as $variant)
                                <tr>
                                    <form method="POST" action="{{ route('admin.variants.update', $variant) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="low_stock_threshold" value="{{ $variant->low_stock_threshold }}">
                                        <td>
                                            <input type="text" name="sku" value="{{ $variant->sku }}" class="form-control form-control-sm" style="width: 120px;" required>
                                        </td>
                                        <td>
                                            <input type="number" name="weight_gram" value="{{ $variant->weight_gram }}" min="1" class="form-control form-control-sm" style="width: 85px;">
                                        </td>
                                        <td>
                                            <input type="text" name="grind_type" value="{{ $variant->grind_type }}" class="form-control form-control-sm" style="width: 120px;">
                                        </td>
                                        <td>
                                            <input type="number" name="price" value="{{ $variant->price }}" min="1" class="form-control form-control-sm" style="width: 105px;" required>
                                        </td>
                                        <td>
                                            <input type="number" name="stock_qty" value="{{ $variant->stock_qty }}" min="0" class="form-control form-control-sm" style="width: 75px;" required>
                                        </td>
                                        <td>
                                            <select name="status" class="form-select form-select-sm" style="width: 105px;">
                                                <option value="active" @selected($variant->status === 'active')>Hoạt động</option>
                                                <option value="hidden" @selected($variant->status === 'hidden')>Ẩn</option>
                                            </select>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <button type="submit" class="btn btn-sm btn-outline-primary" title="Lưu biến thể">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal"
                                                    data-action="{{ route('admin.variants.destroy', $variant) }}"
                                                    data-message="Bạn có chắc chắn muốn xóa mềm biến thể {{ $variant->sku }}?">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </form>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">Chưa có biến thể nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-light">
                <h6 class="fw-bold small mb-2">Thêm biến thể mới</h6>
                <form method="POST" action="{{ route('admin.products.variants.store', $product) }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-md-2">
                        <label class="form-label small mb-1">SKU *</label>
                        <input type="text" name="sku" class="form-control form-control-sm" placeholder="VD: SKU-500G" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Gram</label>
                        <input type="number" name="weight_gram" min="1" class="form-control form-control-sm" placeholder="500">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Kiểu xay</label>
                        <input type="text" name="grind_type" class="form-control form-control-sm" placeholder="Nguyên hạt">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Giá bán *</label>
                        <input type="number" name="price" min="1" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Tồn kho *</label>
                        <input type="number" name="stock_qty" min="0" value="10" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-2">
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="btn btn-sm btn-success w-100">
                            <i class="bi bi-plus-lg"></i> Thêm
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold">Thư viện ảnh ({{ $product->images->count() }})</span>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">Danh sách SP</a>
            </div>
            <div class="card-body">
                @if($product->images->isEmpty())
                    <p class="text-muted small mb-0">Chưa có hình ảnh nào. Vui lòng tải ảnh lên ở biểu mẫu bên trái.</p>
                @else
                    <div class="row g-3">
                        @foreach($product->images as $image)
                            <div class="col-6">
                                <div class="border rounded p-2 text-center bg-light position-relative">
                                    <img src="{{ $image->url }}" alt="{{ $image->alt_text }}" class="img-fluid rounded mb-2" style="height: 110px; object-fit: cover;">
                                    @if($image->is_primary)
                                        <span class="badge bg-success position-absolute top-0 start-0 m-2">Ảnh chính</span>
                                    @endif
                                    <div class="d-flex gap-1 justify-content-center">
                                        @if(!$image->is_primary)
                                            <form method="POST" action="{{ route('admin.products.images.primary', [$product, $image]) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-xs btn-outline-primary py-0 px-2 small">Đặt chính</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger py-0 px-2 small">Xóa</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
