@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân – DrinkDrink Coffee')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="list-group shadow-sm">
                <a href="{{ route('account.profile') }}" class="list-group-item list-group-item-action active">
                    <i class="bi bi-person me-2"></i>Hồ sơ cá nhân
                </a>
                <a href="{{ route('account.orders.index') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-receipt me-2"></i>Đơn hàng của tôi
                </a>
                <a href="{{ route('account.addresses.index') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-geo-alt me-2"></i>Sổ địa chỉ
                </a>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h1 class="h5 fw-bold text-espresso mb-4">Thông tin cá nhân</h1>

                    <form method="POST" action="{{ route('account.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="d-flex align-items-center gap-3 mb-4">
                            @if($user->avatar)
                                <img src="{{ \App\Services\MediaService::resolveUrl($user->avatar) }}" alt="{{ $user->name }}"
                                     width="72" height="72" class="rounded-circle object-fit-cover border">
                            @else
                                <div class="rounded-circle bg-cream d-flex align-items-center justify-content-center border" style="width:72px;height:72px;">
                                    <i class="bi bi-person-fill fs-2 text-caramel"></i>
                                </div>
                            @endif
                            <div>
                                <label for="avatar" class="form-label small fw-semibold mb-1">Ảnh đại diện (jpg, png, webp ≤ 2MB)</label>
                                <input type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png,.webp"
                                       class="form-control form-control-sm @error('avatar') is-invalid @enderror">
                                @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Họ và tên</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">Số điện thoại</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                       class="form-control @error('phone') is-invalid @enderror" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" value="{{ $user->email }}" class="form-control" disabled>
                        </div>

                        <button type="submit" class="btn btn-primary">Lưu thông tin</button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold text-espresso mb-3">Đổi mật khẩu</h2>
                    <form method="POST" action="{{ route('account.password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="current_password" class="form-label fw-semibold">Mật khẩu hiện tại</label>
                                <div class="input-group">
                                    <input type="password" id="current_password" name="current_password"
                                           class="form-control @error('current_password') is-invalid @enderror" required>
                                    <button type="button" class="btn btn-outline-secondary js-password-toggle" tabindex="-1" aria-label="Hiện/ẩn mật khẩu">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('current_password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="password" class="form-label fw-semibold">Mật khẩu mới</label>
                                <div class="input-group">
                                    <input type="password" id="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror" required>
                                    <button type="button" class="btn btn-outline-secondary js-password-toggle" tabindex="-1" aria-label="Hiện/ẩn mật khẩu">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="password_confirmation" class="form-label fw-semibold">Xác nhận mật khẩu mới</label>
                                <div class="input-group">
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                           class="form-control" required>
                                    <button type="button" class="btn btn-outline-secondary js-password-toggle" tabindex="-1" aria-label="Hiện/ẩn mật khẩu">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-outline-primary">Cập nhật mật khẩu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
