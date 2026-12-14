<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dc;

use App\Enums\OrderStatus;
use App\Enums\ScheduleStatus;
use App\Http\Controllers\Controller;
use App\Models\DistributionSchedule;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class DcOrderController extends Controller
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly OrderService $orderService,
    ) {}

    public function index(Request $request): Response
    {
        $status = OrderStatus::tryFrom($request->string('status')->toString())
            ?? OrderStatus::Processing;
        $search = $request->string('q')->toString();

        $orders = $this->orders->paginateByFilters(
            search: $search !== '' ? $search : null,
            status: $status,
        )->through(fn (Order $order): array => [
            'id' => $order->id,
            'uuid' => $order->uuid,
            'order_number' => $order->order_number,
            'recipient_name' => $order->recipient_name,
            'shipping_method' => $order->shipping_method,
            'total_quantity' => $order->totalQuantity(),
            'total' => (float) $order->total,
            'paid_at_formatted' => $order->paid_at?->translatedFormat('d M Y H:i') ?? '-',
        ]);

        return Inertia::render('Dc/Orders/Index', [
            'title' => 'Pesanan (DC)',
            'orders' => $orders,
            'statuses' => collect([OrderStatus::Processing, OrderStatus::Shipped, OrderStatus::Completed])
                ->map(fn (OrderStatus $case): array => [
                    'value' => $case->value,
                    'label' => $case->label(),
                ])->values()->all(),
            'activeStatus' => $status->value,
            'search' => $search,
        ]);
    }

    public function show(Request $request, Order $order): Response
    {
        $this->authorize('view', $order);

        $order->load([
            'user',
            'items.product.primaryImage',
            'items.umkmProfile',
            'invoice',
            'payments',
            'outgoingGoods.warehouse',
            'outgoingGoods.product',
            'distributionSchedule',
        ]);

        $schedules = DistributionSchedule::query()
            ->where('status', ScheduleStatus::Scheduled)
            ->orderBy('scheduled_date')
            ->get()
            ->map(fn (DistributionSchedule $schedule): array => [
                'id' => $schedule->id,
                'code' => $schedule->code,
                'scheduled_date_formatted' => $schedule->scheduled_date?->translatedFormat('d M Y') ?? '-',
            ])->values()->all();

        return Inertia::render('Dc/Orders/Show', [
            'title' => 'Pesanan '.$order->order_number,
            'order' => [
                'id' => $order->id,
                'uuid' => $order->uuid,
                'order_number' => $order->order_number,
                'user_name' => $order->user?->name ?? '-',
                'created_at_formatted' => $order->created_at?->translatedFormat('d F Y H:i') ?? '-',
                'status' => [
                    'value' => $order->status->value,
                    'label' => $order->status->label(),
                    'color' => $order->status->color(),
                ],
                'shipping_method' => $order->shipping_method,
                'recipient_name' => $order->recipient_name,
                'recipient_phone' => $order->recipient_phone,
                'shipping_address' => $order->shipping_address,
                'total' => (float) $order->total,
                'distribution_schedule_id' => $order->distribution_schedule_id,
                'distribution_schedule_code' => $order->distributionSchedule?->code,
                'can_ship' => $request->user()->can('ship', $order),
                'can_complete' => $request->user()->can('complete', $order),
                'items' => $order->items->map(fn ($item): array => [
                    'id' => $item->id,
                    'product_name' => $item->product_name,
                    'product_sku' => $item->product_sku,
                    'umkm_name' => $item->umkmProfile?->business_name ?? '-',
                    'quantity' => (int) $item->quantity,
                ])->values()->all(),
                'outgoing_goods' => $order->outgoingGoods->map(fn ($outgoing): array => [
                    'id' => $outgoing->id,
                    'code' => $outgoing->code,
                    'product_name' => $outgoing->product?->name ?? '-',
                    'warehouse_name' => $outgoing->warehouse?->name ?? '-',
                    'quantity' => (int) $outgoing->quantity,
                ])->values()->all(),
            ],
            'schedules' => $schedules,
        ]);
    }

    public function ship(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('ship', $order);

        $validated = $request->validate([
            'distribution_schedule_id' => ['nullable', 'integer', Rule::exists('distribution_schedules', 'id')],
        ]);

        try {
            $this->orderService->ship(
                order: $order,
                actor: $request->user(),
                distributionScheduleId: isset($validated['distribution_schedule_id'])
                    ? (int) $validated['distribution_schedule_id']
                    : null,
            );
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['order' => $exception->getMessage()]);
        }

        return back()->with('success', 'Pesanan '.$order->order_number.' ditandai dikirim/siap diambil.');
    }

    public function complete(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('complete', $order);

        try {
            $this->orderService->complete($order, $request->user());
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['order' => $exception->getMessage()]);
        }

        return back()->with('success', 'Pesanan '.$order->order_number.' selesai.');
    }
}
