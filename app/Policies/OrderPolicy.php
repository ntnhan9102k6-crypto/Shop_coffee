<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        if ($user->hasRole(UserRole::Admin->value, UserRole::Staff->value)) {
            return true;
        }

        return $order->user_id === $user->id;
    }

    public function cancel(User $user, Order $order): bool
    {
        if ($user->isCustomer()) {
            return $order->user_id === $user->id && $order->status === OrderStatus::Pending;
        }

        return $order->status->canCancelBy($user->role);
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->hasRole(UserRole::Admin->value, UserRole::Staff->value);
    }

    public function confirmPayment(User $user, Order $order): bool
    {
        return $user->hasRole(UserRole::Admin->value, UserRole::Staff->value);
    }
}
