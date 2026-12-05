<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Kiểm tra đăng nhập, trạng thái khóa và vai trò người dùng (FR-AUTH-06, NFR-SEC-02).
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng đăng nhập để tiếp tục.',
                    'data' => null,
                ], 401);
            }

            return redirect()->guest(route('login'))
                ->with('error', 'Vui lòng đăng nhập để tiếp tục.');
        }

        $user = Auth::user();
        if ($user->isLocked()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('auth.locked'),
                    'data' => null,
                ], 403);
            }

            return redirect()->route('login')->with('error', __('auth.locked'));
        }

        if ($roles !== [] && ! $user->hasRole(...$roles)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.unauthorized'),
                    'data' => null,
                ], 403);
            }

            abort(403, __('messages.unauthorized'));
        }

        return $next($request);
    }
}
