@php
    $multiple = $multiple ?? false;
    $fileInputName = $fileInputName ?? ($multiple ? 'images[]' : 'image');
    $libraryInputName = $libraryInputName ?? ($multiple ? 'library_images[]' : 'library_image');
    $urlInputName = $urlInputName ?? ($multiple ? 'image_urls' : 'image_url');
    $uid = $uid ?? uniqid('media_');
@endphp

<div class="media-picker-box">
    <ul class="nav nav-pills nav-fill small mb-3 bg-light p-1 rounded" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active py-1" data-bs-toggle="pill" data-bs-target="#{{ $uid }}_upload" type="button" role="tab">
                <i class="bi bi-upload me-1"></i>Tải từ máy
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link py-1" data-bs-toggle="pill" data-bs-target="#{{ $uid }}_library" type="button" role="tab">
                <i class="bi bi-images me-1"></i>Thư viện ({{ count($libraryImages) }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link py-1" data-bs-toggle="pill" data-bs-target="#{{ $uid }}_url" type="button" role="tab">
                <i class="bi bi-cloud me-1"></i>Link Cloudinary
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Tab 1: Tải lên từ máy -->
        <div class="tab-pane fade show active" id="{{ $uid }}_upload" role="tabpanel">
            <div class="mb-2">
                <input type="file"
                       name="{{ $fileInputName }}"
                       @if($multiple) multiple @endif
                       accept=".jpg,.jpeg,.png,.webp,image/*"
                       class="form-control form-control-sm @error('image') is-invalid @enderror @error('images.*') is-invalid @enderror">
                <div class="form-text">
                    Hỗ trợ JPG, PNG, WebP (tối đa 4MB/ảnh).
                    @if($multiple) Có thể chọn nhiều ảnh cùng lúc. @endif
                </div>
                @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @error('images.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="border rounded p-2 bg-light small">
                <div class="fw-semibold mb-1">Nơi lưu trữ khi tải lên:</div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="upload_target" id="{{ $uid }}_target_local" value="local"
                           @checked(old('upload_target', 'local') === 'local')>
                    <label class="form-check-label" for="{{ $uid }}_target_local">
                        Thư viện máy chủ cá nhân
                    </label>
                </div>
                <div class="form-check mt-1">
                    <input class="form-check-input" type="radio" name="upload_target" id="{{ $uid }}_target_cloud" value="cloudinary"
                           @checked(old('upload_target') === 'cloudinary')>
                    <label class="form-check-label" for="{{ $uid }}_target_cloud">
                        Tải lên Cloudinary
                        @if($cloudinaryConfigured)
                            <span class="badge bg-success ms-1">Đã cấu hình</span>
                        @else
                            <a href="{{ route('admin.pages.index') }}" class="text-decoration-none ms-1 text-caramel">(Cấu hình ngay)</a>
                        @endif
                    </label>
                </div>
            </div>
        </div>

        <!-- Tab 2: Chọn từ thư viện máy chủ -->
        <div class="tab-pane fade" id="{{ $uid }}_library" role="tabpanel">
            @if(empty($libraryImages))
                <div class="text-muted small text-center py-3 border rounded bg-light">
                    Chưa có ảnh nào trong thư viện máy chủ.
                </div>
            @else
                <div class="row g-2" style="max-height: 260px; overflow-y: auto;">
                    @foreach($libraryImages as $idx => $item)
                        <div class="col-4 col-sm-3">
                            <label class="d-block border rounded p-1 bg-white text-center h-100" style="cursor: pointer;">
                                <img src="{{ $item['url'] }}" alt="{{ $item['name'] }}" class="img-fluid rounded mb-1" style="height: 64px; width: 100%; object-fit: cover;">
                                <div class="form-check d-flex justify-content-center align-items-center gap-1 mb-0">
                                    <input class="form-check-input m-0"
                                           type="{{ $multiple ? 'checkbox' : 'radio' }}"
                                           name="{{ $libraryInputName }}"
                                           value="{{ $item['path'] }}"
                                           id="{{ $uid }}_lib_{{ $idx }}">
                                    <span class="text-truncate" style="font-size: 0.7rem; max-width: 70px;" title="{{ $item['name'] }}">{{ $item['name'] }}</span>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
                @if(!$multiple)
                    <div class="form-text mt-1">Chọn 1 ảnh từ thư viện máy chủ để dùng làm ảnh banner.</div>
                @endif
            @endif
        </div>

        <!-- Tab 3: Dán link Cloudinary -->
        <div class="tab-pane fade" id="{{ $uid }}_url" role="tabpanel">
            @if($multiple)
                <textarea name="{{ $urlInputName }}" rows="3" class="form-control form-control-sm @error($urlInputName) is-invalid @enderror"
                          placeholder="Dán 1 hoặc nhiều link ảnh Cloudinary (mỗi dòng 1 link)&#10;https://res.cloudinary.com/...">{{ old($urlInputName) }}</textarea>
            @else
                <input type="url" name="{{ $urlInputName }}" value="{{ old($urlInputName) }}"
                       class="form-control form-control-sm @error($urlInputName) is-invalid @enderror"
                       placeholder="https://res.cloudinary.com/...">
            @endif
            <div class="form-text">Dán trực tiếp URL ảnh từ Cloudinary hoặc nguồn HTTPS bên ngoài.</div>
            @error($urlInputName)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
