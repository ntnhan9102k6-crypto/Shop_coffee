<?php

namespace Database\Seeders;

use App\Enums\DeliveryMethod;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::query()->count() >= 15) {
            return;
        }

        $customers = User::query()->where('role', 'customer')->with('addresses')->get();
        $staff = User::query()->where('role', 'staff')->first();
        $admin = User::query()->where('role', 'admin')->first();
        $variants = ProductVariant::query()->with('product')->get();
        $promoGiam10 = Promotion::query()->where('code', 'GIAM10')->first();

        $statuses = [
            OrderStatus::Completed,
            OrderStatus::Completed,
            OrderStatus::Completed,
            OrderStatus::Completed,
            OrderStatus::Completed,
            OrderStatus::Delivered,
            OrderStatus::Delivered,
            OrderStatus::Shipping,
            OrderStatus::Preparing,
            OrderStatus::ReadyPickup,
            OrderStatus::Confirmed,
            OrderStatus::Pending,
            OrderStatus::Pending,
            OrderStatus::DeliveryFailed,
            OrderStatus::Cancelled,
        ];

        foreach ($statuses as $idx => $status) {
            $customer = $customers[$idx % $customers->count()];
            $address = $customer->addresses->first();
            $createdAt = now()->subDays(14 - $idx)->setHour(9 + ($idx % 10))->setMinute(15);
            $orderCode = 'DD'.$createdAt->format('ymd').'-'.str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT);

            if (Order::query()->where('order_code', $orderCode)->exists()) {
                continue;
            }

            $deliveryMethod = $status === OrderStatus::ReadyPickup || ($idx === 4)
                ? DeliveryMethod::Pickup
                : DeliveryMethod::Delivery;

            $pickedVariants = $variants->shuffle()->take(($idx % 2) + 1);
            $subtotal = 0;
            $itemsPayload = [];

            foreach ($pickedVariants as $v) {
                $qty = ($idx % 2) + 1;
                $lineTotal = $v->price * $qty;
                $subtotal += $lineTotal;
                $itemsPayload[] = [
                    'variant_id' => $v->id,
                    'product_id' => $v->product_id,
                    'product_name_snapshot' => $v->product->name,
                    'variant_label_snapshot' => $v->label,
                    'sku_snapshot' => $v->sku,
                    'quantity' => $qty,
                    'unit_price' => $v->price,
                    'line_total' => $lineTotal,
                ];
            }

            $promotion = ($idx % 3 === 0 && $promoGiam10) ? $promoGiam10 : null;
            $discount = $promotion ? $promotion->calculateDiscount($subtotal) : 0;
            $afterDiscount = max(0, $subtotal - $discount);
            $shippingFee = $deliveryMethod === DeliveryMethod::Pickup || $afterDiscount >= 500000 ? 0 : 25000;
            $total = $afterDiscount + $shippingFee;

            $paymentMethod = $idx % 3 === 0 ? PaymentMethod::BankTransfer : PaymentMethod::Cod;
            $paymentStatus = match ($status) {
                OrderStatus::Completed, OrderStatus::Delivered => PaymentStatus::Paid,
                OrderStatus::Cancelled => $paymentMethod === PaymentMethod::BankTransfer ? PaymentStatus::Refunded : PaymentStatus::CodPending,
                default => $paymentMethod === PaymentMethod::BankTransfer
                    ? ($idx % 2 === 0 ? PaymentStatus::Paid : PaymentStatus::Unpaid)
                    : PaymentStatus::CodPending,
            };

            $order = Order::query()->create([
                'order_code' => $orderCode,
                'user_id' => $customer->id,
                'promotion_id' => $promotion?->id,
                'recipient' => $address?->recipient ?? $customer->name,
                'phone' => $address?->phone ?? $customer->phone,
                'shipping_address' => $deliveryMethod === DeliveryMethod::Pickup ? null : ($address?->full_address ?? '140 Lê Trọng Tấn, Tân Phú, TP.HCM'),
                'delivery_method' => $deliveryMethod,
                'note' => $idx % 4 === 0 ? 'Giao giờ hành chính giúp mình nhé.' : null,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'status' => $status,
                'cancel_reason' => $status === OrderStatus::Cancelled ? 'Khách thay đổi địa chỉ nhận hàng' : null,
                'idempotency_token' => (string) Str::uuid(),
                'created_at' => $createdAt,
                'updated_at' => $createdAt->copy()->addHours(2),
            ]);

            foreach ($itemsPayload as $itemData) {
                $productId = $itemData['product_id'];
                unset($itemData['product_id']);
                $orderItem = OrderItem::query()->create(array_merge($itemData, [
                    'order_id' => $order->id,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]));

                if ($status === OrderStatus::Completed && $idx < 4) {
                    Review::query()->create([
                        'product_id' => $productId,
                        'user_id' => $customer->id,
                        'order_item_id' => $orderItem->id,
                        'rating' => $idx % 2 === 0 ? 5 : 4,
                        'comment' => $idx % 2 === 0
                            ? 'Cà phê thơm nức, rang mới rất ngon, đóng gói cẩn thận!'
                            : 'Vị đậm vừa phải, giao hàng đúng hẹn.',
                        'status' => 'visible',
                    ]);
                }
            }

            Payment::query()->create([
                'order_id' => $order->id,
                'method' => $paymentMethod,
                'amount' => $total,
                'status' => $paymentStatus,
                'transaction_ref' => $paymentMethod === PaymentMethod::BankTransfer && $paymentStatus === PaymentStatus::Paid
                    ? 'VCB'.str_pad((string) ($idx + 1001), 6, '0', STR_PAD_LEFT)
                    : null,
                'paid_at' => $paymentStatus === PaymentStatus::Paid ? $createdAt->copy()->addHours(3) : null,
                'confirmed_by' => $paymentStatus === PaymentStatus::Paid ? ($staff?->id ?? $admin?->id) : null,
            ]);

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'old_status' => null,
                'new_status' => OrderStatus::Pending->value,
                'note' => 'Khách hàng tạo đơn hàng',
                'changed_by' => $customer->id,
                'changed_at' => $createdAt,
            ]);

            if ($status !== OrderStatus::Pending) {
                OrderStatusHistory::query()->create([
                    'order_id' => $order->id,
                    'old_status' => OrderStatus::Pending->value,
                    'new_status' => $status->value,
                    'note' => $status === OrderStatus::Cancelled ? 'Khách thay đổi địa chỉ nhận hàng' : 'Cập nhật trạng thái xử lý đơn',
                    'changed_by' => $staff?->id ?? $admin?->id,
                    'changed_at' => $createdAt->copy()->addHours(2),
                ]);
            }
        }
    }
}
