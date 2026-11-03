<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class NotificationService
{
    /**
     * Send a notification to every active user holding one of the given roles.
     */
    public function notifyRoles(Notification $notification, UserRole ...$roles): void
    {
        $slugs = array_map(static fn (UserRole $role): string => $role->value, $roles);

        $users = User::query()
            ->where('is_active', true)
            ->whereHas('role', fn (Builder $query) => $query->whereIn('slug', $slugs))
            ->get();

        if ($users->isNotEmpty()) {
            NotificationFacade::send($users, $notification);
        }
    }
}
