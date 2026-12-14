<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\AuditEvent;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuditLogController extends Controller
{
    public function index(Request $request): Response
    {
        $event = AuditEvent::tryFrom($request->string('event')->toString());
        $search = $request->string('q')->toString();

        $logs = AuditLog::query()
            ->with('user')
            ->when($event, fn (Builder $query, AuditEvent $event) => $query->where('event', $event))
            ->when($search, function (Builder $query, string $search): void {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->where(function (Builder $inner) use ($like): void {
                    $inner->where('description', 'like', $like)
                        ->orWhereHas('user', fn (Builder $q) => $q->where('name', 'like', $like));
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString()
            ->through(fn (AuditLog $log): array => [
                'id' => $log->id,
                'created_at_formatted' => $log->created_at->translatedFormat('d M Y H:i:s'),
                'user_name' => $log->user->name ?? 'Sistem/Tamu',
                'event_label' => $log->event->label(),
                'description' => $log->description,
                'ip_address' => $log->ip_address ?? '-',
            ]);

        return Inertia::render('Admin/AuditLogs/Index', [
            'logs' => $logs,
            'events' => collect(AuditEvent::cases())->map(fn (AuditEvent $e): array => [
                'value' => $e->value,
                'label' => $e->label(),
            ])->values()->all(),
            'filters' => [
                'q' => $search,
                'event' => $event?->value ?? '',
            ],
        ]);
    }
}
