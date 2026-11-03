<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UmkmStatus;
use App\Enums\UserRole;
use App\Models\UmkmProfile;
use App\Models\User;

class UmkmProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::WebsiteAdmin, UserRole::SuperAdmin, UserRole::Chairman);
    }

    public function view(User $user, UmkmProfile $profile): bool
    {
        return $user->id === $profile->user_id
            || $user->hasRole(UserRole::WebsiteAdmin, UserRole::SuperAdmin, UserRole::Chairman);
    }

    public function update(User $user, UmkmProfile $profile): bool
    {
        return $user->id === $profile->user_id
            && $profile->status !== UmkmStatus::Suspended;
    }

    public function approve(User $user, UmkmProfile $profile): bool
    {
        return $user->hasRole(UserRole::WebsiteAdmin, UserRole::SuperAdmin)
            && in_array($profile->status, [UmkmStatus::Pending, UmkmStatus::Revision], true);
    }

    public function suspend(User $user, UmkmProfile $profile): bool
    {
        return $user->hasRole(UserRole::SuperAdmin)
            && $profile->status === UmkmStatus::Approved;
    }
}
