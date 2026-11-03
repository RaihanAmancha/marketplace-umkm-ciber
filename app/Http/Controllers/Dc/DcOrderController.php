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
use Illuminate\View\View;
use InvalidArgumentException;

class DcOrderController extends Controller
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly OrderService $orderService,
    ) {}

    public function index(Request $request): View
    {
        $status = OrderStatus::tryFrom($request->string('status')->toString())
            ?? OrderStatus::Processing;

        return view('dc.orders.index', [
            'orders' => $this->orders->paginateByFilters(
                search: $request->string('q')->toString() ?: null,
                status: $status,
            ),
            'statuses' => [OrderStatus::Processing, OrderStatus::Shipped, OrderStatus::Completed],
            'activeStatus' => $status,
            'search' => $request->string('q')->toString(),
        ]);
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load([
            'user',
            'items.product.primaryImage',
            'items.umkmProfile',
            'invoice',
            'payments',
            'outgoingGoods.warehouse',
            'distributionSchedule',
        ]);

        return view('dc.orders.show', [
            'order' => $order,
            'schedules' => DistributionSchedule::query()
                ->where('status', ScheduleStatus::Scheduled)
                ->orderBy('scheduled_date')
                ->get(),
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
