<?php

namespace App\Services;

use App\Exceptions\BusinessRuleException;
use App\Exceptions\OutOfStockException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartService
{
    private const SESSION_KEY = 'drinkdrink_cart';

    private const MAX_ITEM_QTY = 99;

    /**
     * Lấy danh sách dòng giỏ hàng kèm giá hiện hành và trạng thái khả dụng (FR-CART-02, FR-CART-06, BR-13).
     */
    public function items(): Collection
    {
        $user = Auth::user();

        if ($user) {
            $cart = Cart::query()
                ->with(['items.variant.product.primaryImage', 'items.variant.product.category'])
                ->where('user_id', $user->id)
                ->first();

            if (! $cart) {
                return collect();
            }

            return $cart->items->map(function (CartItem $item) {
                return $this->formatItem($item->variant, $item->quantity, $item->variant_id);
            })->filter()->values();
        }

        $sessionCart = session(self::SESSION_KEY, []);
        if ($sessionCart === []) {
            return collect();
        }

        $variants = ProductVariant::withTrashed()
            ->with(['product' => fn ($q) => $q->withTrashed()->with(['primaryImage', 'category'])])
            ->whereIn('id', array_keys($sessionCart))
            ->get()
            ->keyBy('id');

        return collect($sessionCart)->map(function (int $qty, int|string $variantId) use ($variants) {
            $variant = $variants->get((int) $variantId);

            return $this->formatItem($variant, $qty, (int) $variantId);
        })->filter()->values();
    }

    public function subtotal(): int
    {
        return (int) $this->items()
            ->filter(fn (array $item) => $item['is_available'])
            ->sum('line_total');
    }

    public function totalQuantity(): int
    {
        return (int) $this->items()->sum('quantity');
    }

    /**
     * Thêm biến thể vào giỏ hàng (FR-CART-01, BR-02, BR-13).
     */
    public function add(int $variantId, int $quantity): void
    {
        if ($quantity < 1 || $quantity > self::MAX_ITEM_QTY) {
            throw new BusinessRuleException('Số lượng mỗi dòng phải từ 1 đến '.self::MAX_ITEM_QTY.'.');
        }

        $variant = ProductVariant::query()
            ->with(['product.category'])
            ->find($variantId);

        if (! $variant || ! $this->isVariantSellable($variant)) {
            throw new BusinessRuleException('Sản phẩm hoặc biến thể này hiện đã ngừng kinh doanh.');
        }

        if ($variant->stock_qty < 1) {
            throw new OutOfStockException('Biến thể này hiện đã hết hàng.');
        }

        $user = Auth::user();
        if ($user) {
            $cart = Cart::query()->firstOrCreate(['user_id' => $user->id]);
            $existing = CartItem::query()
                ->where('cart_id', $cart->id)
                ->where('variant_id', $variant->id)
                ->first();

            $newQty = ($existing?->quantity ?? 0) + $quantity;
            $this->guardStockLimit($variant, $newQty);

            if ($existing) {
                $existing->update(['quantity' => $newQty]);
            } else {
                CartItem::query()->create([
                    'cart_id' => $cart->id,
                    'variant_id' => $variant->id,
                    'quantity' => $newQty,
                ]);
            }

            return;
        }

        $sessionCart = session(self::SESSION_KEY, []);
        $newQty = ($sessionCart[$variant->id] ?? 0) + $quantity;
        $this->guardStockLimit($variant, $newQty);
        $sessionCart[$variant->id] = $newQty;
        session([self::SESSION_KEY => $sessionCart]);
    }

    /**
     * Cập nhật số lượng dòng giỏ hàng (FR-CART-03).
     */
    public function update(int $variantId, int $quantity): void
    {
        if ($quantity < 1 || $quantity > self::MAX_ITEM_QTY) {
            throw new BusinessRuleException('Số lượng phải từ 1 đến '.self::MAX_ITEM_QTY.'.');
        }

        $variant = ProductVariant::query()->with(['product.category'])->find($variantId);
        if (! $variant || ! $this->isVariantSellable($variant)) {
            throw new BusinessRuleException('Sản phẩm không còn khả dụng để cập nhật.');
        }

        $this->guardStockLimit($variant, $quantity);

        $user = Auth::user();
        if ($user) {
            $cart = Cart::query()->where('user_id', $user->id)->first();
            if ($cart) {
                CartItem::query()
                    ->where('cart_id', $cart->id)
                    ->where('variant_id', $variantId)
                    ->update(['quantity' => $quantity]);
            }

            return;
        }

        $sessionCart = session(self::SESSION_KEY, []);
        if (isset($sessionCart[$variantId])) {
            $sessionCart[$variantId] = $quantity;
            session([self::SESSION_KEY => $sessionCart]);
        }
    }

    public function remove(int $variantId): void
    {
        $user = Auth::user();
        if ($user) {
            $cart = Cart::query()->where('user_id', $user->id)->first();
            if ($cart) {
                CartItem::query()
                    ->where('cart_id', $cart->id)
                    ->where('variant_id', $variantId)
                    ->delete();
            }

            return;
        }

        $sessionCart = session(self::SESSION_KEY, []);
        unset($sessionCart[$variantId]);
        session([self::SESSION_KEY => $sessionCart]);
    }

    public function clear(): void
    {
        $user = Auth::user();
        if ($user) {
            $cart = Cart::query()->where('user_id', $user->id)->first();
            if ($cart) {
                $cart->items()->delete();
            }

            return;
        }

        session()->forget(self::SESSION_KEY);
    }

    /**
     * Đồng bộ giỏ session vào giỏ CSDL khi khách hàng đăng nhập (FR-CART-05, BR-16).
     */
    public function mergeSessionCart(User $user): void
    {
        $sessionCart = session(self::SESSION_KEY, []);
        if ($sessionCart === []) {
            return;
        }

        $cart = Cart::query()->firstOrCreate(['user_id' => $user->id]);
        $variants = ProductVariant::query()
            ->with(['product.category'])
            ->whereIn('id', array_keys($sessionCart))
            ->get()
            ->keyBy('id');

        foreach ($sessionCart as $variantId => $qty) {
            $variant = $variants->get((int) $variantId);
            if (! $variant || ! $this->isVariantSellable($variant) || $variant->stock_qty < 1) {
                continue;
            }

            $existing = CartItem::query()
                ->where('cart_id', $cart->id)
                ->where('variant_id', $variant->id)
                ->first();

            $mergedQty = min(
                self::MAX_ITEM_QTY,
                $variant->stock_qty,
                ($existing?->quantity ?? 0) + (int) $qty
            );

            if ($mergedQty < 1) {
                continue;
            }

            if ($existing) {
                $existing->update(['quantity' => $mergedQty]);
            } else {
                CartItem::query()->create([
                    'cart_id' => $cart->id,
                    'variant_id' => $variant->id,
                    'quantity' => $mergedQty,
                ]);
            }
        }

        session()->forget(self::SESSION_KEY);
    }

    private function isVariantSellable(ProductVariant $variant): bool
    {
        return ! $variant->trashed()
            && $variant->status === 'active'
            && $variant->product !== null
            && ! $variant->product->trashed()
            && $variant->product->status->value === 'active'
            && $variant->product->category !== null
            && ! $variant->product->category->trashed()
            && $variant->product->category->status === 'active';
    }

    private function guardStockLimit(ProductVariant $variant, int $requestedQty): void
    {
        if ($requestedQty > self::MAX_ITEM_QTY) {
            throw new BusinessRuleException('Mỗi sản phẩm chỉ đặt tối đa '.self::MAX_ITEM_QTY.' đơn vị trong một đơn.');
        }

        if ($requestedQty > $variant->stock_qty) {
            throw new OutOfStockException(
                "Số lượng yêu cầu vượt quá tồn kho khả dụng (chỉ còn {$variant->stock_qty} sản phẩm)."
            );
        }
    }

    private function formatItem(?ProductVariant $variant, int $quantity, int $variantId): ?array
    {
        if (! $variant || ! $variant->product) {
            return null;
        }

        $available = $this->isVariantSellable($variant) && $variant->stock_qty >= $quantity;
        $reason = null;

        if (! $this->isVariantSellable($variant)) {
            $reason = 'Sản phẩm đã ngừng kinh doanh';
        } elseif ($variant->stock_qty < 1) {
            $reason = 'Hết hàng';
        } elseif ($variant->stock_qty < $quantity) {
            $reason = "Chỉ còn {$variant->stock_qty} sản phẩm trong kho";
        }

        $unitPrice = $variant->price;

        return [
            'variant_id' => $variantId,
            'variant' => $variant,
            'product' => $variant->product,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'line_total' => $unitPrice * $quantity,
            'is_available' => $available,
            'unavailable_reason' => $reason,
        ];
    }
}
