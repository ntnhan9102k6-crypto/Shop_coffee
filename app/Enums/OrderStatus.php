<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Preparing = 'preparing';
    case Shipping = 'shipping';
    case ReadyPickup = 'ready_pickup';
    case Delivered = 'delivered';
    case DeliveryFailed = 'delivery_failed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Chờ xác nhận',
            self::Confirmed => 'Đã xác nhận',
            self::Preparing => 'Đang chuẩn bị',
            self::Shipping => 'Đang giao hàng',
            self::ReadyPickup => 'Chờ nhận tại cửa hàng',
            self::Delivered => 'Giao thành công',
            self::DeliveryFailed => 'Giao thất bại',
            self::Completed => 'Hoàn tất',
            self::Cancelled => 'Đã hủy',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-warning text-dark',
            self::Confirmed => 'bg-info text-dark',
            self::Preparing => 'bg-primary',
            self::Shipping => 'bg-primary',
            self::ReadyPickup => 'bg-info text-dark',
            self::Delivered => 'bg-success',
            self::DeliveryFailed => 'bg-danger',
            self::Completed => 'bg-success',
            self::Cancelled => 'bg-secondary',
        };
    }

    /**
     * Danh sách trạng thái tiếp theo hợp lệ theo SRS mục 6.6 và BR-09.
     *
     * @return array<int, self>
     */
    public function allowedTransitions(?DeliveryMethod $deliveryMethod = null, ?UserRole $actorRole = null): array
    {
        $transitions = match ($this) {
            self::Pending => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::Preparing, self::Cancelled],
            self::Preparing => match ($deliveryMethod) {
                DeliveryMethod::Delivery => [self::Shipping],
                DeliveryMethod::Pickup => [self::ReadyPickup],
                default => [self::Shipping, self::ReadyPickup],
            },
            self::Shipping => [self::Delivered, self::DeliveryFailed],
            self::ReadyPickup => [self::Completed, self::Cancelled],
            self::Delivered => [self::Completed],
            self::DeliveryFailed => [self::Shipping, self::Cancelled],
            self::Completed, self::Cancelled => [],
        };

        // BR-09: Staff chỉ được hủy ở pending hoặc confirmed; Admin hủy thêm ở ready_pickup, delivery_failed
        if ($actorRole === UserRole::Staff) {
            $transitions = array_values(array_filter(
                $transitions,
                fn (self $status) => $status !== self::Cancelled || in_array($this, [self::Pending, self::Confirmed], true)
            ));
        } elseif ($actorRole === UserRole::Customer) {
            $transitions = $this === self::Pending ? [self::Cancelled] : [];
        }

        return $transitions;
    }

    public function canTransitionTo(
        self $target,
        ?DeliveryMethod $deliveryMethod = null,
        ?UserRole $actorRole = null
    ): bool {
        return in_array($target, $this->allowedTransitions($deliveryMethod, $actorRole), true);
    }

    public function canCancelBy(?UserRole $actorRole): bool
    {
        return match ($actorRole) {
            UserRole::Customer => $this === self::Pending,
            UserRole::Staff => in_array($this, [self::Pending, self::Confirmed], true),
            UserRole::Admin => in_array($this, [self::Pending, self::Confirmed, self::ReadyPickup, self::DeliveryFailed], true),
            default => false,
        };
    }
}
