<?php

namespace App\Providers;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Policies\AddressPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ReviewPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once app_path('Helpers/money.php');
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Address::class, AddressPolicy::class);
        Gate::policy(OrderItem::class, ReviewPolicy::class);

        // Chia sẻ danh mục gốc và số lượng giỏ hàng cho navbar (tránh query khi chạy console)
        if (! app()->runningInConsole()) {
            View::composer('layouts.app', function ($view) {
                try {
                    $navCategories = Category::query()
                        ->active()
                        ->whereNull('parent_id')
                        ->with(['children' => fn ($q) => $q->active()->orderBy('sort_order')])
                        ->orderBy('sort_order')
                        ->get();
                } catch (\Throwable) {
                    $navCategories = collect();
                }

                $view->with('navCategories', $navCategories);
            });
        }
    }
}
