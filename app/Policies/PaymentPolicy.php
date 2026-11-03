<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Finance, UserRole::SuperAdmin, UserRole::Chairman);
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->id === $payment->user_id
            || $user->hasRole(UserRole::Finance, UserRole::SuperAdmin, UserRole::Chairman);
    }

    public function verify(User $user, Payment $payment): bool
    {
        return $user->hasRole(UserRole::Finance, UserRole::SuperAdmin)
            && $payment->status === PaymentStatus::WaitingVerification;
    }
}
