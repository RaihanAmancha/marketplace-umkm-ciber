<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotificationController extends Controller
{
    public function index(Request $request): Response
    {
        $paginator = $request->user()
            ->notifications()
            ->paginate(15);

        return Inertia::render('Notifications/Index', [
            'title' => 'Notifikasi',
            'notificationsList' => $this->serializePaginator($paginator, fn ($notification): array => [
                'id' => $notification->id,
                'title' => data_get($notification->data, 'title'),
                'message' => data_get($notification->data, 'message'),
                'icon' => data_get($notification->data, 'icon', 'bell'),
                'read_at' => $notification->read_at?->toIso8601String(),
                'time_ago' => $notification->created_at->diffForHumans(),
            ]),
        ]);
    }

    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = data_get($notification->data, 'url');

        return $url !== null ? redirect($url) : back();
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }
}
