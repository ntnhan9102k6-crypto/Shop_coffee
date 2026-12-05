<?php

namespace App\Http\Controllers\Shop;

use App\Enums\DeliveryMethod;
use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\CheckoutRequest;
use App\Models\Order;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PromotionService;
use App\Services\ShippingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly OrderService $orderService,
        private readonly PromotionService $promotionService,
        private readonly ShippingService $shippingService,
    ) {}

    public function index(): View|RedirectResponse
    {
        $items = $this->cartService->items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Giỏ hàng của bạn đang trống, vui lòng chọn sản phẩm trước khi thanh toán.');
        }

        if ($items->contains(fn (array $item) => ! $item['is_available'])) {
            return redirect()->route('cart.index')
                ->with('error', 'Một số sản phẩm trong giỏ không còn đủ tồn kho hoặc đã ngừng kinh doanh. Vui lòng kiểm tra lại.');
        }

        $user = Auth::user();
        $addresses = $user->addresses()->orderByDesc('is_default')->latest()->get();
        $defaultAddress = $addresses->firstWhere('is_default', true) ?? $addresses->first();

        $subtotal = $this->cartService->subtotal();
        $shippingFee = $this->shippingService->calculateFee(DeliveryMethod::Delivery, $subtotal);
        $freeShipThreshold = $this->shippingService->freeShipThreshold();
        $baseShippingFee = $this->shippingService->baseFee();
        $storeAddress = $this->shippingService->storeAddress();
        $bankInfo = Setting::getValue('bank_account', 'Vietcombank - CN Tân Bình | STK: 1028394756 | Chủ TK: DRINKDRINK COFFEE');
        $idempotencyToken = (string) Str::uuid();

        return view('shop.checkout.index', compact(
            'items',
            'user',
            'addresses',
            'defaultAddress',
            'subtotal',
            'shippingFee',
            'freeShipThreshold',
            'baseShippingFee',
            'storeAddress',
            'bankInfo',
            'idempotencyToken'
        ));
    }

    /**
     * Kiểm tra mã giảm giá và tính lại tổng tiền qua AJAX (FR-CHK-03).
     */
    public function applyCoupon(Request $request): JsonResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:30'],
            'delivery_method' => ['nullable', 'in:delivery,pickup'],
        ]);

        $subtotal = $this->cartService->subtotal();
        $deliveryMethod = DeliveryMethod::tryFrom((string) $request->input('delivery_method', 'delivery'))
            ?? DeliveryMethod::Delivery;

        try {
            $result = $this->promotionService->validate((string) $request->input('code'), $subtotal);
        } catch (BusinessRuleException $e) {
            $shippingFee = $this->shippingService->calculateFee($deliveryMethod, $subtotal);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [
                    'discount' => 0,
                    'discount_formatted' => format_vnd(0),
                    'shipping_fee' => $shippingFee,
                    'shipping_fee_formatted' => format_vnd($shippingFee),
                    'total' => $subtotal + $shippingFee,
                    'total_formatted' => format_vnd($subtotal + $shippingFee),
                ],
            ], 422);
        }

        $discount = $result['discount'];
        $afterDiscount = max(0, $subtotal - $discount);
        $shippingFee = $this->shippingService->calculateFee($deliveryMethod, $afterDiscount);
        $total = $afterDiscount + $shippingFee;

        return response()->json([
            'success' => true,
            'message' => "Áp dụng mã {$result['promotion']->code} thành công! Giảm ".format_vnd($discount).'.',
            'data' => [
                'code' => $result['promotion']->code,
                'discount' => $discount,
                'discount_formatted' => format_vnd($discount),
                'shipping_fee' => $shippingFee,
                'shipping_fee_formatted' => format_vnd($shippingFee),
                'total' => $total,
                'total_formatted' => format_vnd($total),
            ],
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->orderService->placeOrder($request->user(), $request->validated());
        } catch (BusinessRuleException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->route('checkout.success', $order->order_code)
            ->with('success', __('messages.order_created'));
    }

    public function success(string $orderCode): View
    {
        $order = Order::query()
            ->with(['items', 'payment'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        $this->authorize('view', $order);

        $bankInfo = Setting::getValue('bank_account', 'Vietcombank - CN Tân Bình | STK: 1028394756 | Chủ TK: DRINKDRINK COFFEE');
        $storeAddress = $this->shippingService->storeAddress();

        return view('shop.checkout.success', compact('order', 'bankInfo', 'storeAddress'));
    }
}
