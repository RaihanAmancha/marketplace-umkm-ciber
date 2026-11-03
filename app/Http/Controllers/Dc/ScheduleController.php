<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dc;

use App\Enums\AuditEvent;
use App\Enums\OrderStatus;
use App\Enums\ScheduleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dc\StoreScheduleRequest;
use App\Http\Requests\Dc\UpdateScheduleRequest;
use App\Models\DistributionSchedule;
use App\Models\Order;
use App\Models\Warehouse;
use App\Services\AuditLogService;
use App\Services\ReferenceNumberGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(
        private readonly ReferenceNumberGenerator $referenceNumber,
        private readonly AuditLogService $auditLog,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', DistributionSchedule::class);

        $status = ScheduleStatus::tryFrom($request->string('status')->toString());

        return view('dc.schedules.index', [
            'schedules' => DistributionSchedule::query()
                ->with(['warehouse', 'creator'])
                ->withCount('orders')
                ->when($status, fn (Builder $query, ScheduleStatus $status) => $query->where('status', $status))
                ->orderByDesc('scheduled_date')
                ->paginate(15)
                ->withQueryString(),
            'statuses' => ScheduleStatus::cases(),
            'activeStatus' => $status,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', DistributionSchedule::class);

        return view('dc.schedules.create', [
            'warehouses' => Warehouse::query()->active()->orderBy('name')->get(),
            'assignableOrders' => $this->assignableOrders(),
        ]);
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $schedule = DB::transaction(function () use ($request): DistributionSchedule {
            $schedule = DistributionSchedule::query()->create([
                ...$request->safe()->except('order_ids'),
                'code' => $this->referenceNumber->generate('DS', DistributionSchedule::class, 'code'),
                'status' => ScheduleStatus::Scheduled,
                'created_by' => $request->user()->id,
            ]);

            $this->syncOrders($schedule, $request->validated('order_ids') ?? []);

            return $schedule;
        });

        $this->auditLog->log(
            event: AuditEvent::ScheduleCreated,
            user: $request->user(),
            auditable: $schedule,
            newValues: ['code' => $schedule->code, 'scheduled_date' => $schedule->scheduled_date->toDateString()],
            description: 'Jadwal distribusi '.$schedule->code.' dibuat.',
        );

        return redirect()
            ->route('dc.schedules.show', $schedule)
            ->with('success', 'Jadwal distribusi '.$schedule->code.' berhasil dibuat.');
    }

    public function show(DistributionSchedule $schedule): View
    {
        $this->authorize('viewAny', DistributionSchedule::class);

        $schedule->load(['warehouse', 'creator', 'orders.user', 'orders.items']);

        return view('dc.schedules.show', ['schedule' => $schedule]);
    }

    public function edit(DistributionSchedule $schedule): View
    {
        $this->authorize('update', $schedule);

        $schedule->load('orders');

        return view('dc.schedules.edit', [
            'schedule' => $schedule,
            'warehouses' => Warehouse::query()->active()->orderBy('name')->get(),
            'assignableOrders' => $this->assignableOrders($schedule),
        ]);
    }

    public function update(UpdateScheduleRequest $request, DistributionSchedule $schedule): RedirectResponse
    {
        DB::transaction(function () use ($request, $schedule): void {
            $schedule->fill($request->safe()->except('order_ids'))->save();

            $this->syncOrders($schedule, $request->validated('order_ids') ?? []);
        });

        $this->auditLog->log(
            event: AuditEvent::ScheduleUpdated,
            user: $request->user(),
            auditable: $schedule,
            description: 'Jadwal distribusi '.$schedule->code.' diperbarui.',
        );

        return redirect()
            ->route('dc.schedules.show', $schedule)
            ->with('success', 'Jadwal distribusi berhasil diperbarui.');
    }

    public function destroy(DistributionSchedule $schedule): RedirectResponse
    {
        $this->authorize('delete', $schedule);

        DB::transaction(function () use ($schedule): void {
            $schedule->orders()->update(['distribution_schedule_id' => null]);
            $schedule->delete();
        });

        return redirect()
            ->route('dc.schedules.index')
            ->with('success', 'Jadwal distribusi dihapus.');
    }

    public function updateStatus(Request $request, DistributionSchedule $schedule): RedirectResponse
    {
        $this->authorize('update', $schedule);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(ScheduleStatus::class)],
        ]);

        $schedule->forceFill(['status' => ScheduleStatus::from($validated['status'])])->save();

        $this->auditLog->log(
            event: AuditEvent::ScheduleUpdated,
            user: $request->user(),
            auditable: $schedule,
            newValues: ['status' => $schedule->status->value],
            description: 'Status jadwal '.$schedule->code.' menjadi '.$schedule->status->label().'.',
        );

        return back()->with('success', 'Status jadwal diperbarui.');
    }

    /**
     * Paid delivery orders that may be attached to a schedule.
     */
    private function assignableOrders(?DistributionSchedule $current = null)
    {
        return Order::query()
            ->whereIn('status', [OrderStatus::Processing, OrderStatus::Shipped])
            ->where('shipping_method', 'delivery')
            ->where(function (Builder $query) use ($current): void {
                $query->whereNull('distribution_schedule_id');

                if ($current !== null) {
                    $query->orWhere('distribution_schedule_id', $current->id);
                }
            })
            ->with('user')
            ->latest()
            ->get();
    }

    /**
     * @param  array<int, int>  $orderIds
     */
    private function syncOrders(DistributionSchedule $schedule, array $orderIds): void
    {
        Order::query()
            ->where('distribution_schedule_id', $schedule->id)
            ->whereNotIn('id', $orderIds)
            ->update(['distribution_schedule_id' => null]);

        if ($orderIds !== []) {
            Order::query()
                ->whereIn('id', $orderIds)
                ->update(['distribution_schedule_id' => $schedule->id]);
        }
    }
}
