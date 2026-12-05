<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayRevenue = (int) Order::query()
            ->revenueEligible()
            ->whereDate('created_at', today())
            ->sum('total');

        $monthRevenue = (int) Order::query()
            ->revenueEligible()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        $pendingOrdersCount = Order::query()
            ->where('status', OrderStatus::Pending->value)
            ->count();

        $lowStockVariants = ProductVariant::query()
            ->with('product')
            ->where('status', 'active')
            ->whereHas('product', fn ($q) => $q->whereNull('deleted_at'))
            ->lowStock()
            ->orderBy('stock_qty')
            ->take(10)
            ->get();

        $lowStockCount = ProductVariant::query()
            ->where('status', 'active')
            ->whereHas('product', fn ($q) => $q->whereNull('deleted_at'))
            ->lowStock()
            ->count();

        $recentOrders = Order::query()
            ->with(['user', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        // Doanh thu 7 ngày gần nhất cho biểu đồ nhanh
        $days = collect(range(6, 0))->map(fn (int $offset) => today()->subDays($offset));
        $revenueByDate = Order::query()
            ->revenueEligible()
            ->whereDate('created_at', '>=', today()->subDays(6))
            ->get(['created_at', 'total'])
            ->groupBy(fn (Order $order) => $order->created_at->format('Y-m-d'))
            ->map(fn ($group) => (int) $group->sum('total'));

        $chartLabels = $days->map(fn (Carbon $day) => $day->format('d/m'))->values();
        $chartValues = $days->map(fn (Carbon $day) => $revenueByDate->get($day->format('Y-m-d'), 0))->values();

        return view('admin.dashboard', compact(
            'todayRevenue',
            'monthRevenue',
            'pendingOrdersCount',
            'lowStockCount',
            'lowStockVariants',
            'recentOrders',
            'chartLabels',
            'chartValues'
        ));
    }
}
