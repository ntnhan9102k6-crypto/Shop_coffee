<?php

namespace App\Http\Controllers\Shop;

use App\Enums\OrderStatus;
use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use App\Services\OrderService;
use App\Services\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountOrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly ShippingService $shippingService,
    ) {}

    public function index(Request $request): View
    {
        $orders = Auth::user()
            ->orders()
            ->with(['items', 'payment'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('account.orders.index', [
            'orders' => $orders,
            'statuses' => OrderStatus::cases(),
        ]);
    }

    public function show(string $orderCode): View
    {
        $order = Order::query()
            ->with(['items.variant.product', 'items.review', 'payment', 'histories.changer', 'promotion'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        $this->authorize('view', $order);

        $bankInfo = Setting::getValue('bank_account', 'Vietcombank - CN Tân Bình | STK: 1028394756 | Chủ TK: DRINKDRINK COFFEE');
        $storeAddress = $this->shippingService->storeAddress();

        return view('account.orders.show', compact('order', 'bankInfo', 'storeAddress'));
    }

    public function cancel(Request $request, string $orderCode): RedirectResponse
    {
        $request->validate([
            'cancel_reason' => ['required', 'string', 'max:255'],
        ]);

        $order = Order::query()->where('order_code', $orderCode)->firstOrFail();
        $this->authorize('cancel', $order);

        try {
            $this->orderService->transitionStatus(
                order: $order,
                targetStatus: OrderStatus::Cancelled,
                actor: $request->user(),
                note: $request->input('cancel_reason')
            );
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('messages.order_cancelled'));
    }
}
