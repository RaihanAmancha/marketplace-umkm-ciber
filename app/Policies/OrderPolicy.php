<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id || $user->isBackoffice();
    }

    public function cancel(User $user, Order $order): bool
    {
        return $user->id === $order->user_id
            && $order->status->isCancellable();
    }

    public function uploadProof(User $user, Order $order): bool
    {
        return $user->id === $order->user_id
            && in_array($order->status, [OrderStatus::PendingPayment, OrderStatus::WaitingVerification], true);
    }

    public function ship(User $user, Order $order): bool
    {
        return $user->hasRole(UserRole::DcOfficer, UserRole::SuperAdmin)
            && $order->status === OrderStatus::Processing;
    }

    public function complete(User $user, Order $order): bool
    {
        if ($order->status !== OrderStatus::Shipped) {
            return false;
        }

        return $user->id === $order->user_id
            || $user->hasRole(UserRole::DcOfficer, UserRole::SuperAdmin);
    }
}
