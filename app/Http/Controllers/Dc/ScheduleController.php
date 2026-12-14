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
use Inertia\Inertia;
use Inertia\Response;

class ScheduleController extends Controller
{
    public function __construct(
        private readonly ReferenceNumberGenerator $referenceNumber,
        private readonly AuditLogService $auditLog,
    ) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', DistributionSchedule::class);

        $status = ScheduleStatus::tryFrom($request->string('status')->toString());

        $schedules = DistributionSchedule::query()
            ->with(['warehouse', 'creator'])
            ->withCount('orders')
            ->when($status, fn (Builder $query, ScheduleStatus $status) => $query->where('status', $status))
            ->orderByDesc('scheduled_date')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (DistributionSchedule $schedule): array => [
                'id' => $schedule->id,
                'uuid' => $schedule->uuid,
                'code' => $schedule->code,
                'title' => $schedule->title,
                'scheduled_date_formatted' => $schedule->scheduled_date?->translatedFormat('d M Y') ?? '-',
                'destination' => $schedule->destination,
                'orders_count' => (int) $schedule->orders_count,
                'status' => [
                    'value' => $schedule->status->value,
                    'label' => $schedule->status->label(),
                    'color' => $schedule->status->color(),
                ],
            ]);

        return Inertia::render('Dc/Schedules/Index', [
            'title' => 'Jadwal Distribusi',
            'schedules' => $schedules,
            'statuses' => collect(ScheduleStatus::cases())->map(fn (ScheduleStatus $case): array => [
                'value' => $case->value,
                'label' => $case->label(),
            ])->values()->all(),
            'activeStatus' => $status?->value ?? '',
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', DistributionSchedule::class);

        return Inertia::render('Dc/Schedules/Create', [
            'title' => 'Buat Jadwal Distribusi',
            'warehouses' => Warehouse::query()
                ->active()
                ->orderBy('name')
                ->get()
                ->map(fn (Warehouse $warehouse): array => [
                    'id' => $warehouse->id,
                    'name' => $warehouse->name,
                ])->values()->all(),
            'assignableOrders' => $this->assignableOrders()
                ->map(fn (Order $order): array => [
                    'id' => $order->id,
                    'uuid' => $order->uuid,
                    'order_number' => $order->order_number,
                    'recipient_name' => $order->recipient_name,
                    'total' => (float) $order->total,
                ])->values()->all(),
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

    public function show(Request $request, DistributionSchedule $schedule): Response
    {
        $this->authorize('viewAny', DistributionSchedule::class);

        $schedule->load(['warehouse', 'creator', 'orders.user', 'orders.items']);

        return Inertia::render('Dc/Schedules/Show', [
            'title' => 'Jadwal '.$schedule->code,
            'schedule' => [
                'id' => $schedule->id,
                'uuid' => $schedule->uuid,
                'code' => $schedule->code,
                'title' => $schedule->title,
                'status' => [
                    'value' => $schedule->status->value,
                    'label' => $schedule->status->label(),
                    'color' => $schedule->status->color(),
                ],
                'scheduled_date_formatted' => $schedule->scheduled_date?->translatedFormat('l, d F Y') ?? '-',
                'warehouse_name' => $schedule->warehouse?->name ?? '-',
                'destination' => $schedule->destination,
                'driver_name' => $schedule->driver_name,
                'vehicle_number' => $schedule->vehicle_number,
                'creator_name' => $schedule->creator?->name ?? '-',
                'notes' => $schedule->notes,
                'can_update' => $request->user()->can('update', $schedule),
                'can_delete' => $request->user()->can('delete', $schedule),
                'orders' => $schedule->orders->map(fn (Order $order): array => [
                    'id' => $order->id,
                    'uuid' => $order->uuid,
                    'order_number' => $order->order_number,
                    'recipient_name' => $order->recipient_name,
                    'recipient_phone' => $order->recipient_phone,
                    'shipping_address' => $order->shipping_address,
                    'total' => (float) $order->total,
                    'status' => [
                        'value' => $order->status->value,
                        'label' => $order->status->label(),
                        'color' => $order->status->color(),
                    ],
                ])->values()->all(),
            ],
            'statuses' => collect(ScheduleStatus::cases())->map(fn (ScheduleStatus $case): array => [
                'value' => $case->value,
                'label' => $case->label(),
            ])->values()->all(),
        ]);
    }

    public function edit(DistributionSchedule $schedule): Response
    {
        $this->authorize('update', $schedule);

        $schedule->load('orders');

        return Inertia::render('Dc/Schedules/Edit', [
            'title' => 'Edit Jadwal Distribusi',
            'schedule' => [
                'id' => $schedule->id,
                'uuid' => $schedule->uuid,
                'code' => $schedule->code,
                'title' => $schedule->title,
                'warehouse_id' => $schedule->warehouse_id,
                'scheduled_date' => $schedule->scheduled_date?->toDateString() ?? '',
                'driver_name' => $schedule->driver_name ?? '',
                'vehicle_number' => $schedule->vehicle_number ?? '',
                'destination' => $schedule->destination ?? '',
                'notes' => $schedule->notes ?? '',
                'order_ids' => $schedule->orders->pluck('id')->map(fn ($id): int => (int) $id)->values()->all(),
            ],
            'warehouses' => Warehouse::query()
                ->active()
                ->orderBy('name')
                ->get()
                ->map(fn (Warehouse $warehouse): array => [
                    'id' => $warehouse->id,
                    'name' => $warehouse->name,
                ])->values()->all(),
            'assignableOrders' => $this->assignableOrders($schedule)
                ->map(fn (Order $order): array => [
                    'id' => $order->id,
                    'uuid' => $order->uuid,
                    'order_number' => $order->order_number,
                    'recipient_name' => $order->recipient_name,
                    'total' => (float) $order->total,
                ])->values()->all(),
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
