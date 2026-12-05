<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly ShippingService $shippingService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'status', 'delivery_method', 'date_from', 'date_to']);

        $orders = Order::query()
            ->with(['user', 'payment'])
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statuses = OrderStatus::cases();

        return view('admin.orders.index', compact('orders', 'statuses', 'filters'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.variant', 'payment.confirmedBy', 'histories.changer', 'promotion']);
        $allowedTransitions = $order->status->allowedTransitions(
            $order->delivery_method,
            Auth::user()->role
        );
        $storeAddress = $this->shippingService->storeAddress();

        return view('admin.orders.show', compact('order', 'allowedTransitions', 'storeAddress'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('updateStatus', $order);

        try {
            $this->orderService->transitionStatus(
                order: $order,
                targetStatus: OrderStatus::from($request->validated('status')),
                actor: $request->user(),
                note: $request->validated('note'),
                expectedUpdatedAt: $request->validated('expected_updated_at')
            );
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('messages.status_updated'));
    }

    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('confirmPayment', $order);
        $request->validate([
            'transaction_ref' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $this->orderService->confirmPayment($order, $request->user(), $request->input('transaction_ref'));
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Đã xác nhận thanh toán thành công cho đơn hàng '.$order->order_code.'.');
    }

    public function print(Order $order): View
    {
        $order->load(['user', 'items', 'payment']);
        $storeAddress = $this->shippingService->storeAddress();

        return view('admin.orders.print', compact('order', 'storeAddress'));
    }
}
