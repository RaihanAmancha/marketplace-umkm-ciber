<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Inventory;
use App\Models\User;

class InventoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::DcOfficer, UserRole::SuperAdmin, UserRole::Chairman);
    }

    public function adjust(User $user, Inventory $inventory): bool
    {
        return $user->hasRole(UserRole::DcOfficer, UserRole::SuperAdmin);
    }
}
