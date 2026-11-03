<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\ScheduleStatus;
use App\Enums\UserRole;
use App\Models\DistributionSchedule;
use App\Models\User;

class DistributionSchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::DcOfficer, UserRole::SuperAdmin, UserRole::Chairman);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::DcOfficer, UserRole::SuperAdmin);
    }

    public function update(User $user, DistributionSchedule $schedule): bool
    {
        return $user->hasRole(UserRole::DcOfficer, UserRole::SuperAdmin)
            && $schedule->status !== ScheduleStatus::Delivered;
    }

    public function delete(User $user, DistributionSchedule $schedule): bool
    {
        return $user->hasRole(UserRole::DcOfficer, UserRole::SuperAdmin)
            && $schedule->status === ScheduleStatus::Scheduled;
    }
}
