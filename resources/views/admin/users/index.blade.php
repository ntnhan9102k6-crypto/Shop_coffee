@extends('layouts.admin')

@section('title', 'Quản lý người dùng')
@section('page_title', 'Quản lý người dùng & Phân quyền')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small text-muted mb-1">Tìm kiếm</label>
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Tên, email hoặc SĐT...">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Vai trò</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">Tất cả vai trò</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->value }}" @selected(($filters['role'] ?? '') === $role->value)>{{ $role->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Trạng thái</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Tất cả trạng thái</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Lọc</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>ID</th>
                        <th>Họ tên & Email</th>
                        <th>SĐT</th>
                        <th class="text-center">Số đơn</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Cập nhật</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td>
                                <div class="fw-semibold">
                                    {{ $user->name }}
                                    @if(auth()->id() === $user->id)
                                        <span class="badge bg-info text-dark ms-1">Bạn</span>
                                    @endif
                                </div>
                                <div class="small text-muted">{{ $user->email }}</div>
                            </td>
                            <td class="small">{{ $user->phone ?: '—' }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $user->orders_count }}</span>
                            </td>
                            <td colspan="3">
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="row g-2 align-items-center">
                                    @csrf
                                    @method('PATCH')
                                    <div class="col-sm-4">
                                        <select name="role" class="form-select form-select-sm">
                                            @foreach($roles as $role)
                                                <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <select name="status" class="form-select form-select-sm">
                                            @foreach($statuses as $status)
                                                <option value="{{ $status->value }}" @selected($user->status === $status)>{{ $status->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-4 text-end">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Lưu</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Không tìm thấy người dùng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($users->hasPages())
        <div class="card-footer bg-white">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
