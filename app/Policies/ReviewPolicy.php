<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\OrderItem;
use App\Models\User;

class ReviewPolicy
{
    /**
     * Chỉ khách đã nhận hàng thành công sản phẩm đó và chưa đánh giá dòng đơn đó (IC-25, BR-12).
     */
    public function create(User $user, OrderItem $orderItem): bool
    {
        if (! $orderItem->order || $orderItem->order->user_id !== $user->id) {
            return false;
        }

        if (! in_array($orderItem->order->status, [OrderStatus::Delivered, OrderStatus::Completed], true)) {
            return false;
        }

        return $orderItem->review()->doesntExist();
    }
}
