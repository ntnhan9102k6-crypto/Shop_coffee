@extends('layouts.admin')

@section('title', 'Nội dung & Cấu hình')
@section('page_title', 'Nội dung tĩnh, Đánh giá & Cấu hình cửa hàng')

@section('content')
<ul class="nav nav-tabs mb-4" id="cmsTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="pages-tab" data-bs-toggle="tab" data-bs-target="#pages-pane" type="button" role="tab">
            <i class="bi bi-file-earmark-text me-1"></i>Trang nội dung
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings-pane" type="button" role="tab">
            <i class="bi bi-gear me-1"></i>Cấu hình cửa hàng & Vận chuyển
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button" role="tab">
            <i class="bi bi-star me-1"></i>Kiểm duyệt đánh giá
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="audit-tab" data-bs-toggle="tab" data-bs-target="#audit-pane" type="button" role="tab">
            <i class="bi bi-shield-check me-1"></i>Nhật ký hệ thống
        </button>
    </li>
</ul>

<div class="tab-content" id="cmsTabsContent">
    <!-- Tab Trang nội dung -->
    <div class="tab-pane fade show active" id="pages-pane" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>Tiêu đề trang</th>
                                <th>Slug</th>
                                <th class="text-center">Trạng thái</th>
                                <th>Cập nhật lần cuối</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pages as $page)
                                <tr>
                                    <td class="fw-semibold">{{ $page->title }}</td>
                                    <td><code>/pages/{{ $page->slug }}</code></td>
                                    <td class="text-center">
                                        @if($page->status === 'active')
                                            <span class="badge bg-success">Hiển thị</span>
                                        @else
                                            <span class="badge bg-secondary">Đang ẩn</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">{{ $page->updated_at?->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Sửa nội dung
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Chưa có trang nội dung nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Cấu hình cửa hàng -->
    <div class="tab-pane fade" id="settings-pane" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    @method('PUT')

                    <h6 class="fw-bold text-espresso mb-3">Thông tin cửa hàng</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tên cửa hàng <span class="text-danger">*</span></label>
                            <input type="text" name="store_name" value="{{ old('store_name', $settings['store_name']) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" name="store_phone" value="{{ old('store_phone', $settings['store_phone']) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email liên hệ <span class="text-danger">*</span></label>
                            <input type="email" name="store_email" value="{{ old('store_email', $settings['store_email']) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Giờ mở cửa <span class="text-danger">*</span></label>
                            <input type="text" name="opening_hours" value="{{ old('opening_hours', $settings['opening_hours']) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Địa chỉ cửa hàng (dùng cho nhận tại cửa hàng) <span class="text-danger">*</span></label>
                            <input type="text" name="store_address" value="{{ old('store_address', $settings['store_address']) }}" class="form-control" required>
                        </div>
                    </div>

                    <h6 class="fw-bold text-espresso mb-3">Vận chuyển & Tồn kho</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Phí vận chuyển mặc định (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" name="shipping_fee" min="0" value="{{ old('shipping_fee', $settings['shipping_fee']) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Ngưỡng miễn phí ship (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" name="free_ship_threshold" min="0" value="{{ old('free_ship_threshold', $settings['free_ship_threshold']) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Ngưỡng cảnh báo tồn kho mặc định <span class="text-danger">*</span></label>
                            <input type="number" name="low_stock_default" min="1" value="{{ old('low_stock_default', $settings['low_stock_default']) }}" class="form-control" required>
                        </div>
                    </div>

                    <h6 class="fw-bold text-espresso mb-3">Thông tin chuyển khoản ngân hàng</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tên ngân hàng <span class="text-danger">*</span></label>
                            <input type="text" name="bank_name" value="{{ old('bank_name', $settings['bank_name']) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Số tài khoản <span class="text-danger">*</span></label>
                            <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $settings['bank_account_number']) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Chủ tài khoản <span class="text-danger">*</span></label>
                            <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $settings['bank_account_name']) }}" class="form-control" required>
                        </div>
                    </div>

                    <h6 class="fw-bold text-espresso mb-2">Cấu hình Cloudinary (Tải ảnh lên đám mây)</h6>
                    <p class="small text-muted mb-3">Tùy chọn: nhập <strong>Cloud Name</strong> + <strong>Upload Preset</strong> (unsigned) hoặc API Key/Secret để tải ảnh trực tiếp lên Cloudinary khi thêm sản phẩm/banner.</p>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-semibold">Cloud Name</label>
                            <input type="text" name="cloudinary_cloud_name" value="{{ old('cloudinary_cloud_name', $settings['cloudinary_cloud_name']) }}" placeholder="vd: demo" class="form-control">
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-semibold">Upload Preset</label>
                            <input type="text" name="cloudinary_upload_preset" value="{{ old('cloudinary_upload_preset', $settings['cloudinary_upload_preset']) }}" placeholder="vd: drinkdrink_unsigned" class="form-control">
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-semibold">API Key</label>
                            <input type="text" name="cloudinary_api_key" value="{{ old('cloudinary_api_key', $settings['cloudinary_api_key']) }}" class="form-control">
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-semibold">API Secret</label>
                            <input type="password" name="cloudinary_api_secret" value="{{ old('cloudinary_api_secret', $settings['cloudinary_api_secret']) }}" class="form-control">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Lưu cấu hình
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tab Kiểm duyệt đánh giá -->
    <div class="tab-pane fade" id="reviews-pane" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Khách hàng</th>
                                <th class="text-center">Sao</th>
                                <th>Nội dung</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $review)
                                <tr>
                                    <td class="fw-semibold">{{ $review->product?->name ?? '—' }}</td>
                                    <td>{{ $review->user?->name ?? '—' }}</td>
                                    <td class="text-center text-warning fw-bold">{{ $review->rating }} ★</td>
                                    <td>{{ $review->comment ?: '—' }}</td>
                                    <td class="text-center">
                                        @if($review->status === 'visible')
                                            <span class="badge bg-success">Hiển thị</span>
                                        @else
                                            <span class="badge bg-secondary">Đã ẩn</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $review->status === 'visible' ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                                {{ $review->status === 'visible' ? 'Ẩn đánh giá' : 'Hiện lại' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Chưa có đánh giá nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($reviews->hasPages())
                <div class="card-footer bg-white">
                    {{ $reviews->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Tab Nhật ký hệ thống -->
    <div class="tab-pane fade" id="audit-pane" role="tabpanel">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Thời gian</th>
                                <th>Người thực hiện</th>
                                <th>Hành động</th>
                                <th>Đối tượng</th>
                                <th>Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($auditLogs as $log)
                                <tr>
                                    <td class="text-muted text-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                    <td class="fw-medium">{{ $log->actor?->name ?? 'Hệ thống' }}</td>
                                    <td><code>{{ $log->action }}</code></td>
                                    <td>{{ $log->target_type }} {{ $log->target_id ? '#' . $log->target_id : '' }}</td>
                                    <td class="text-muted">
                                        <code class="small">{{ $log->metadata ? json_encode($log->metadata, JSON_UNESCAPED_UNICODE) : '—' }}</code>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Chưa có nhật ký nào.</td>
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
