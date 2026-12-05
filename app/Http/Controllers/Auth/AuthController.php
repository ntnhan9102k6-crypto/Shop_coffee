<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => __('auth.failed')]);
        }

        /** @var User $user */
        $user = Auth::user();
        if ($user->isLocked()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __('auth.locked')]);
        }

        // Tái tạo session chống session fixation (NFR-SEC-05)
        $request->session()->regenerate();

        // Gộp giỏ session vào giỏ DB khi khách hàng đăng nhập (FR-CART-05)
        if ($user->isCustomer()) {
            $this->cartService->mergeSessionCart($user);
        }

        if ($user->hasRole(UserRole::Admin->value, UserRole::Staff->value)) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Đăng nhập khu vực quản trị thành công.');
        }

        return redirect()->intended(route('home'))
            ->with('success', 'Chào mừng '.$user->name.' quay trở lại DrinkDrink Coffee!');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::query()->create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'password' => $request->validated('password'),
            'role' => UserRole::Customer,
            'status' => UserStatus::Active,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->cartService->mergeSessionCart($user);

        return redirect()->intended(route('home'))
            ->with('success', 'Đăng ký tài khoản thành công! Chào mừng bạn đến với DrinkDrink Coffee.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Bạn đã đăng xuất an toàn.');
    }
}
