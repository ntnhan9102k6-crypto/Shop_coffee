<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Tự động đăng xuất nếu tài khoản bị Admin khóa trong khi đang có phiên (AT-21, mục 10.3).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->isLocked()) {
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

        return $next($request);
    }
}
