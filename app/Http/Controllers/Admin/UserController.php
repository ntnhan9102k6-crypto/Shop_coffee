<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRoleStatusRequest;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'role', 'status']);

        $users = User::query()
            ->withCount('orders')
            ->when(! empty($filters['q']), function ($q) use ($filters) {
                $keyword = trim((string) $filters['q']);
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%");
                });
            })
            ->when(! empty($filters['role']), fn ($q) => $q->where('role', $filters['role']))
            ->when(! empty($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => UserRole::cases(),
            'statuses' => UserStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function update(UserRoleStatusRequest $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $newRole = UserRole::from($request->validated('role'));
        $newStatus = UserStatus::from($request->validated('status'));

        // IC-28: Không tự khóa hoặc hạ quyền chính mình
        if ($actor->id === $user->id) {
            if ($newStatus === UserStatus::Locked) {
                return back()->with('error', 'Bạn không thể tự khóa tài khoản của chính mình.');
            }
            if ($newRole !== UserRole::Admin) {
                return back()->with('error', 'Bạn không thể tự hạ quyền quản trị của chính mình.');
            }
        }

        // IC-28: Hệ thống luôn còn ít nhất 1 Admin đang hoạt động
        if ($user->role === UserRole::Admin && ($newRole !== UserRole::Admin || $newStatus !== UserStatus::Active)) {
            $otherActiveAdmins = User::query()
                ->where('role', UserRole::Admin->value)
                ->where('status', UserStatus::Active->value)
                ->whereKeyNot($user->id)
                ->count();

            if ($otherActiveAdmins < 1) {
                return back()->with('error', 'Hệ thống phải có ít nhất một Quản trị viên đang hoạt động.');
            }
        }

        $oldRole = $user->role->value;
        $oldStatus = $user->status->value;

        $user->update([
            'role' => $newRole,
            'status' => $newStatus,
        ]);

        $this->auditService->log($actor, 'user.role_status_updated', 'User', $user->id, [
            'email' => $user->email,
            'old_role' => $oldRole,
            'new_role' => $newRole->value,
            'old_status' => $oldStatus,
            'new_status' => $newStatus->value,
        ]);

        return back()->with('success', "Đã cập nhật phân quyền / trạng thái cho tài khoản {$user->email}.");
    }
}
