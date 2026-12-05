<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()->currentlyActive()->get();

        $featuredCategories = Category::query()
            ->active()
            ->whereNull('parent_id')
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->get();

        $featuredProducts = Product::query()
            ->active()
            ->featured()
            ->with(['primaryImage', 'activeVariants', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::query()
            ->active()
            ->with(['primaryImage', 'activeVariants', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $storeInfo = [
            'address' => Setting::getValue('store_address', '140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM'),
            'phone' => Setting::getValue('store_phone', '028 3816 3318'),
            'email' => Setting::getValue('store_email', 'hello@drinkdrink.test'),
            'opening_hours' => Setting::getValue('opening_hours', '07:00 - 22:00'),
        ];

        return view('shop.home', compact(
            'banners',
            'featuredCategories',
            'featuredProducts',
            'latestProducts',
            'storeInfo'
        ));
    }

    public function page(string $slug): View
    {
        $page = Page::query()->active()->where('slug', $slug)->firstOrFail();

        return view('shop.page', compact('page'));
    }
}
