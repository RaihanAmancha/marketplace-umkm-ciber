<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\AuditEvent;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $event = AuditEvent::tryFrom($request->string('event')->toString());
        $search = $request->string('q')->toString();

        return view('admin.audit-logs.index', [
            'logs' => AuditLog::query()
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
                ->withQueryString(),
            'events' => AuditEvent::cases(),
            'activeEvent' => $event,
            'search' => $search,
        ]);
    }
}
