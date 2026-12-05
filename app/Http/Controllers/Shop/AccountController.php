<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\AddressRequest;
use App\Http\Requests\Shop\PasswordUpdateRequest;
use App\Http\Requests\Shop\ProfileUpdateRequest;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function profile(): View
    {
        return view('account.profile', [
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = [
            'name' => $request->validated('name'),
            'phone' => $request->validated('phone'),
        ];

        if ($request->hasFile('avatar')) {
            $mediaService = app(\App\Services\MediaService::class);
            if ($user->avatar) {
                if (str_starts_with($user->avatar, 'uploads/') && \Illuminate\Support\Facades\File::exists(public_path($user->avatar))) {
                    \Illuminate\Support\Facades\File::delete(public_path($user->avatar));
                } elseif (Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
            }
            $data['avatar'] = $mediaService->uploadLocal($request->file('avatar'), 'avatars');
        }

        $user->update($data);

        return back()->with('success', 'Đã cập nhật thông tin hồ sơ cá nhân.');
    }

    public function updatePassword(PasswordUpdateRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return back()->with('success', 'Đã đổi mật khẩu thành công.');
    }

    public function addresses(): View
    {
        $addresses = Auth::user()->addresses()->orderByDesc('is_default')->latest()->get();

        return view('account.addresses', compact('addresses'));
    }

    public function storeAddress(AddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        DB::transaction(function () use ($user, $data) {
            $shouldBeDefault = ! empty($data['is_default']) || $user->addresses()->count() === 0;
            if ($shouldBeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([
                'recipient' => $data['recipient'],
                'phone' => $data['phone'],
                'province' => $data['province'],
                'district' => $data['district'],
                'ward' => $data['ward'],
                'detail' => $data['detail'],
                'is_default' => $shouldBeDefault,
            ]);
        });

        return back()->with('success', 'Đã thêm địa chỉ giao hàng mới.');
    }

    public function updateAddress(AddressRequest $request, Address $address): RedirectResponse
    {
        $this->authorize('update', $address);
        $data = $request->validated();

        DB::transaction(function () use ($request, $address, $data) {
            $shouldBeDefault = ! empty($data['is_default']) || $address->is_default;
            if ($shouldBeDefault) {
                $request->user()->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }

            $address->update([
                'recipient' => $data['recipient'],
                'phone' => $data['phone'],
                'province' => $data['province'],
                'district' => $data['district'],
                'ward' => $data['ward'],
                'detail' => $data['detail'],
                'is_default' => $shouldBeDefault,
            ]);
        });

        return back()->with('success', 'Đã cập nhật địa chỉ giao hàng.');
    }

    public function destroyAddress(Address $address): RedirectResponse
    {
        $this->authorize('delete', $address);
        $wasDefault = $address->is_default;
        $user = $address->user;
        $address->delete();

        if ($wasDefault) {
            $fallback = $user->addresses()->latest()->first();
            if ($fallback) {
                $fallback->update(['is_default' => true]);
            }
        }

        return back()->with('success', 'Đã xóa địa chỉ giao hàng.');
    }

    public function setDefaultAddress(Address $address): RedirectResponse
    {
        $this->authorize('update', $address);

        DB::transaction(function () use ($address) {
            $address->user->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('success', 'Đã đặt làm địa chỉ mặc định.');
    }
}
