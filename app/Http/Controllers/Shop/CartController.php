<?php

namespace App\Http\Controllers\Shop;

use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\AddToCartRequest;
use App\Http\Requests\Shop\UpdateCartItemRequest;
use App\Services\CartService;
use App\Services\ShippingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly ShippingService $shippingService,
    ) {}

    public function index(): View
    {
        $items = $this->cartService->items();
        $subtotal = $this->cartService->subtotal();
        $freeShipThreshold = $this->shippingService->freeShipThreshold();
        $baseShippingFee = $this->shippingService->baseFee();

        return view('shop.cart.index', compact(
            'items',
            'subtotal',
            'freeShipThreshold',
            'baseShippingFee'
        ));
    }

    public function add(AddToCartRequest $request): JsonResponse|RedirectResponse
    {
        try {
            $this->cartService->add(
                (int) $request->validated('variant_id'),
                (int) $request->validated('quantity')
            );
        } catch (BusinessRuleException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'data' => null,
                ], $e->statusCode);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            $subtotal = $this->cartService->subtotal();

            return response()->json([
                'success' => true,
                'message' => __('messages.cart_added'),
                'data' => [
                    'total_qty' => $this->cartService->totalQuantity(),
                    'subtotal' => $subtotal,
                    'subtotal_formatted' => format_vnd($subtotal),
                ],
            ]);
        }

        return back()->with('success', __('messages.cart_added'));
    }

    public function update(UpdateCartItemRequest $request, int $variantId): JsonResponse|RedirectResponse
    {
        try {
            $this->cartService->update($variantId, (int) $request->validated('quantity'));
        } catch (BusinessRuleException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'data' => null,
                ], $e->statusCode);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            $items = $this->cartService->items();
            $updatedItem = $items->firstWhere('variant_id', $variantId);
            $subtotal = $this->cartService->subtotal();

            return response()->json([
                'success' => true,
                'message' => __('messages.cart_updated'),
                'data' => [
                    'total_qty' => $this->cartService->totalQuantity(),
                    'line_total' => $updatedItem['line_total'] ?? 0,
                    'line_total_formatted' => format_vnd($updatedItem['line_total'] ?? 0),
                    'subtotal' => $subtotal,
                    'subtotal_formatted' => format_vnd($subtotal),
                ],
            ]);
        }

        return back()->with('success', __('messages.cart_updated'));
    }

    public function destroy(Request $request, int $variantId): JsonResponse|RedirectResponse
    {
        $this->cartService->remove($variantId);

        if ($request->expectsJson()) {
            $subtotal = $this->cartService->subtotal();

            return response()->json([
                'success' => true,
                'message' => __('messages.cart_removed'),
                'data' => [
                    'total_qty' => $this->cartService->totalQuantity(),
                    'subtotal' => $subtotal,
                    'subtotal_formatted' => format_vnd($subtotal),
                ],
            ]);
        }

        return back()->with('success', __('messages.cart_removed'));
    }

    public function clear(Request $request): JsonResponse|RedirectResponse
    {
        $this->cartService->clear();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.cart_cleared'),
                'data' => [
                    'total_qty' => 0,
                    'subtotal' => 0,
                    'subtotal_formatted' => format_vnd(0),
                ],
            ]);
        }

        return back()->with('success', __('messages.cart_cleared'));
    }
}
