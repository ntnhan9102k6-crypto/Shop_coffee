<?php

namespace App\Services;

use App\Enums\DeliveryMethod;
use App\Enums\InventoryReason;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Exceptions\BusinessRuleException;
use App\Exceptions\OutOfStockException;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly PromotionService $promotionService,
        private readonly ShippingService $shippingService,
        private readonly InventoryService $inventoryService,
        private readonly AuditService $auditService,
    ) {}

    /**
     * Tạo đơn hàng nguyên tử trong DB transaction với khóa bi quan và idempotency token (FR-CHK-05, mục 8.2).
     *
     * @throws OutOfStockException|BusinessRuleException
     */
    public function placeOrder(User $customer, array $data): Order
    {
        $idempotencyToken = (string) $data['idempotency_token'];

        return DB::transaction(function () use ($customer, $data, $idempotencyToken) {
            // 1. Chống gửi lặp (BR-18, NFR-REL-01)
            $existingOrder = Order::query()
                ->where('idempotency_token', $idempotencyToken)
                ->first();

            if ($existingOrder) {
                return $existingOrder;
            }

            $cartItems = $this->cartService->items();
            if ($cartItems->isEmpty()) {
                throw new BusinessRuleException('Giỏ hàng của bạn đang trống.');
            }

            // 2. Khóa dòng tồn kho theo thứ tự id tránh deadlock
            $variantIds = $cartItems->pluck('variant_id')->sort()->values()->all();
            $lockedVariants = ProductVariant::query()
                ->with(['product.category'])
                ->whereIn('id', $variantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // 3. Kiểm tra sản phẩm còn kinh doanh và đủ tồn (IC-18, BR-13)
            $subtotal = 0;
            $preparedLines = [];

            foreach ($cartItems as $item) {
                /** @var ProductVariant|null $variant */
                $variant = $lockedVariants->get($item['variant_id']);
                if (! $variant || $variant->trashed() || $variant->status !== 'active'
                    || ! $variant->product || $variant->product->trashed()
                    || $variant->product->status->value !== 'active'
                ) {
                    throw new BusinessRuleException(
                        "Sản phẩm \"{$item['product']->name}\" hiện đã ngừng kinh doanh, vui lòng cập nhật lại giỏ hàng."
                    );
                }

                $qty = (int) $item['quantity'];
                if ($variant->stock_qty < $qty) {
                    throw new OutOfStockException(
                        "Sản phẩm \"{$variant->product->name} ({$variant->label})\" chỉ còn {$variant->stock_qty} sản phẩm."
                    );
                }

                $unitPrice = $variant->price;
                $lineTotal = $unitPrice * $qty;
                $subtotal += $lineTotal;

                $preparedLines[] = [
                    'variant' => $variant,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            // 4. Áp dụng mã giảm giá (nếu có) và tính phí vận chuyển (IC-17, IC-24, BR-05..07)
            $promotion = null;
            $discountAmount = 0;
            $couponCode = trim((string) ($data['coupon_code'] ?? ''));

            if ($couponCode !== '') {
                $promoResult = $this->promotionService->validate($couponCode, $subtotal, lockForUpdate: true);
                $promotion = $promoResult['promotion'];
                $discountAmount = $promoResult['discount'];
            }

            $deliveryMethod = DeliveryMethod::from($data['delivery_method']);
            $afterDiscount = max(0, $subtotal - $discountAmount);
            $shippingFee = $this->shippingService->calculateFee($deliveryMethod, $afterDiscount);
            $total = $afterDiscount + $shippingFee;

            $shippingAddress = $deliveryMethod === DeliveryMethod::Pickup
                ? null
                : trim((string) ($data['shipping_address'] ?? ''));

            // 5. Tạo Order, OrderItem (snapshot), Payment, OrderStatusHistory
            $orderCode = $this->generateUniqueOrderCode();
            $order = Order::query()->create([
                'order_code' => $orderCode,
                'user_id' => $customer->id,
                'promotion_id' => $promotion?->id,
                'recipient' => trim((string) $data['recipient']),
                'phone' => trim((string) $data['phone']),
                'shipping_address' => $shippingAddress,
                'delivery_method' => $deliveryMethod,
                'note' => isset($data['note']) ? trim((string) $data['note']) : null,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'status' => OrderStatus::Pending,
                'idempotency_token' => $idempotencyToken,
            ]);

            foreach ($preparedLines as $line) {
                /** @var ProductVariant $variant */
                $variant = $line['variant'];

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'variant_id' => $variant->id,
                    'product_name_snapshot' => $variant->product->name,
                    'variant_label_snapshot' => $variant->label,
                    'sku_snapshot' => $variant->sku,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'line_total' => $line['line_total'],
                ]);

                // 6. Trừ tồn kho và ghi inventory_logs (IC-19)
                $this->inventoryService->adjust(
                    variant: $variant,
                    changeQty: -$line['quantity'],
                    reason: InventoryReason::Order,
                    reference: $order->order_code,
                    note: 'Trừ tồn khi tạo đơn hàng',
                    actor: $customer,
                    alreadyLocked: true
                );
            }

            $paymentMethod = PaymentMethod::from($data['payment_method']);
            Payment::query()->create([
                'order_id' => $order->id,
                'method' => $paymentMethod,
                'amount' => $total,
                'status' => $paymentMethod === PaymentMethod::Cod
                    ? PaymentStatus::CodPending
                    : PaymentStatus::Unpaid,
            ]);

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'old_status' => null,
                'new_status' => OrderStatus::Pending->value,
                'note' => 'Khách hàng đặt đơn hàng mới',
                'changed_by' => $customer->id,
                'changed_at' => now(),
            ]);

            // 7. Tăng lượt dùng mã khuyến mãi
            if ($promotion) {
                $promotion->increment('used_count');
            }

            // 8. Làm trống giỏ hàng
            $cart = Cart::query()->where('user_id', $customer->id)->first();
            if ($cart) {
                $cart->items()->delete();
            }

            return $order->load(['items', 'payment', 'histories']);
        });
    }

    /**
     * Chuyển trạng thái đơn hàng theo luồng hợp lệ và hoàn kho khi hủy (FR-ORD-03, FR-ORD-04, IC-21, IC-22).
     *
     * @throws BusinessRuleException
     */
    public function transitionStatus(
        Order $order,
        OrderStatus $targetStatus,
        User $actor,
        ?string $note = null,
        ?string $expectedUpdatedAt = null
    ): Order {
        return DB::transaction(function () use ($order, $targetStatus, $actor, $note, $expectedUpdatedAt) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->with(['items', 'payment'])
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($expectedUpdatedAt !== null && $lockedOrder->updated_at?->toIso8601String() !== $expectedUpdatedAt) {
                throw new BusinessRuleException('Đơn hàng vừa được người khác cập nhật, vui lòng tải lại trang.', 409);
            }

            $currentStatus = $lockedOrder->status;
            if ($currentStatus === $targetStatus) {
                throw new BusinessRuleException('Đơn hàng đang ở trạng thái này.');
            }

            if (! $currentStatus->canTransitionTo($targetStatus, $lockedOrder->delivery_method, $actor->role)) {
                throw new BusinessRuleException(
                    "Không thể chuyển đơn hàng từ \"{$currentStatus->label()}\" sang \"{$targetStatus->label()}\"."
                );
            }

            $cleanNote = $note !== null ? trim($note) : null;
            if ($targetStatus === OrderStatus::Cancelled && ($cleanNote === null || $cleanNote === '')) {
                throw new BusinessRuleException('Vui lòng nhập lý do khi hủy đơn hàng.');
            }

            $lockedOrder->status = $targetStatus;
            if ($targetStatus === OrderStatus::Cancelled) {
                $lockedOrder->cancel_reason = $cleanNote;
            }
            $lockedOrder->save();

            // Hoàn tồn kho đúng 1 lần khi hủy đơn (BR-03, IC-22)
            if ($targetStatus === OrderStatus::Cancelled) {
                $reason = $currentStatus === OrderStatus::DeliveryFailed
                    ? InventoryReason::Return
                    : InventoryReason::Cancel;

                foreach ($lockedOrder->items as $item) {
                    $variant = ProductVariant::withTrashed()->whereKey($item->variant_id)->lockForUpdate()->first();
                    if ($variant) {
                        $this->inventoryService->adjust(
                            variant: $variant,
                            changeQty: $item->quantity,
                            reason: $reason,
                            reference: $lockedOrder->order_code,
                            note: 'Hoàn tồn do hủy đơn: '.$cleanNote,
                            actor: $actor,
                            alreadyLocked: true
                        );
                    }
                }

                // BR-10: Hủy đơn đã thanh toán -> chuyển refunded
                if ($lockedOrder->payment && $lockedOrder->payment->status === PaymentStatus::Paid) {
                    $lockedOrder->payment->update(['status' => PaymentStatus::Refunded]);
                }
            }

            // BR-10: COD chuyển paid khi giao thành công hoặc hoàn tất
            if (
                in_array($targetStatus, [OrderStatus::Delivered, OrderStatus::Completed], true)
                && $lockedOrder->payment
                && $lockedOrder->payment->method === PaymentMethod::Cod
                && $lockedOrder->payment->status === PaymentStatus::CodPending
            ) {
                $lockedOrder->payment->update([
                    'status' => PaymentStatus::Paid,
                    'paid_at' => now(),
                    'confirmed_by' => $actor->id,
                ]);
            }

            OrderStatusHistory::query()->create([
                'order_id' => $lockedOrder->id,
                'old_status' => $currentStatus->value,
                'new_status' => $targetStatus->value,
                'note' => $cleanNote,
                'changed_by' => $actor->id,
                'changed_at' => now(),
            ]);

            $this->auditService->log(
                actor: $actor,
                action: 'order.status_updated',
                entity: 'Order',
                entityId: $lockedOrder->id,
                metadata: [
                    'order_code' => $lockedOrder->order_code,
                    'old_status' => $currentStatus->value,
                    'new_status' => $targetStatus->value,
                    'note' => $cleanNote,
                ]
            );

            return $lockedOrder->fresh(['items', 'payment', 'histories']);
        });
    }

    /**
     * Nhân viên / Admin xác nhận đã nhận tiền chuyển khoản (FR-CHK-06, IC-23).
     */
    public function confirmPayment(Order $order, User $actor, ?string $transactionRef = null): Payment
    {
        return DB::transaction(function () use ($order, $actor, $transactionRef) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()->with('payment')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! $lockedOrder->payment) {
                throw new BusinessRuleException('Không tìm thấy thông tin thanh toán của đơn hàng.');
            }

            if ($lockedOrder->status === OrderStatus::Cancelled) {
                throw new BusinessRuleException('Không thể xác nhận thanh toán cho đơn hàng đã hủy.');
            }

            if ($lockedOrder->payment->status === PaymentStatus::Paid) {
                throw new BusinessRuleException('Đơn hàng này đã được xác nhận thanh toán trước đó.');
            }

            $lockedOrder->payment->update([
                'status' => PaymentStatus::Paid,
                'transaction_ref' => $transactionRef ? trim($transactionRef) : $lockedOrder->payment->transaction_ref,
                'paid_at' => now(),
                'confirmed_by' => $actor->id,
            ]);

            $this->auditService->log(
                actor: $actor,
                action: 'payment.confirmed',
                entity: 'Payment',
                entityId: $lockedOrder->payment->id,
                metadata: [
                    'order_code' => $lockedOrder->order_code,
                    'transaction_ref' => $transactionRef,
                ]
            );

            return $lockedOrder->payment->fresh();
        });
    }

    private function generateUniqueOrderCode(): string
    {
        $prefix = 'DD'.now()->format('ymd').'-';
        $latestCode = Order::query()
            ->where('order_code', 'like', $prefix.'%')
            ->orderByDesc('order_code')
            ->lockForUpdate()
            ->value('order_code');

        $nextSeq = 1;
        if ($latestCode) {
            $lastNum = (int) substr($latestCode, strlen($prefix));
            $nextSeq = $lastNum + 1;
        }

        return $prefix.str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }
}
