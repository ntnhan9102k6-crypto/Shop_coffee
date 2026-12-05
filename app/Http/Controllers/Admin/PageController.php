<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\AuditLog;
use App\Models\Page;
use App\Models\Review;
use App\Models\Setting;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    public function index(): View
    {
        $pages = Page::query()->orderBy('id')->get();
        $reviews = Review::query()->with(['product', 'user'])->latest()->paginate(10);
        $auditLogs = AuditLog::query()->with('actor')->latest('id')->take(20)->get();

        $settings = [
            'store_name' => Setting::getValue('store_name', 'DrinkDrink Coffee'),
            'store_address' => Setting::getValue('store_address', ''),
            'store_phone' => Setting::getValue('store_phone', ''),
            'store_email' => Setting::getValue('store_email', ''),
            'opening_hours' => Setting::getValue('opening_hours', ''),
            'shipping_fee' => Setting::getValue('shipping_fee', 25000),
            'free_ship_threshold' => Setting::getValue('free_ship_threshold', 500000),
            'low_stock_default' => Setting::getValue('low_stock_default', 10),
            'bank_name' => Setting::getValue('bank_name', ''),
            'bank_account_number' => Setting::getValue('bank_account_number', ''),
            'bank_account_name' => Setting::getValue('bank_account_name', ''),
            'cloudinary_cloud_name' => Setting::getValue('cloudinary_cloud_name', ''),
            'cloudinary_upload_preset' => Setting::getValue('cloudinary_upload_preset', ''),
            'cloudinary_api_key' => Setting::getValue('cloudinary_api_key', ''),
            'cloudinary_api_secret' => Setting::getValue('cloudinary_api_secret', ''),
        ];

        return view('admin.pages.index', compact('pages', 'reviews', 'auditLogs', 'settings'));
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $page->update($request->validated());
        $this->auditService->log($request->user(), 'page.updated', 'Page', $page->id, ['slug' => $page->slug]);

        return redirect()->route('admin.pages.index')->with('success', "Đã cập nhật trang \"{$page->title}\".");
    }

    public function updateSettings(SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        foreach ($data as $key => $value) {
            Setting::setValue($key, $value);
        }

        Setting::setValue(
            'bank_account',
            "{$data['bank_name']} | STK: {$data['bank_account_number']} | Chủ TK: {$data['bank_account_name']}"
        );

        $this->auditService->log($request->user(), 'settings.updated', 'Setting', null, $data);

        return back()->with('success', 'Đã lưu cấu hình cửa hàng và vận chuyển.');
    }

    public function toggleReview(Request $request, Review $review): RedirectResponse
    {
        $newStatus = $review->status === 'visible' ? 'hidden' : 'visible';
        $review->update(['status' => $newStatus]);

        $this->auditService->log($request->user(), 'review.status_toggled', 'Review', $review->id, [
            'status' => $newStatus,
        ]);

        return back()->with('success', $newStatus === 'hidden' ? 'Đã ẩn đánh giá.' : 'Đã hiển thị lại đánh giá.');
    }
}
