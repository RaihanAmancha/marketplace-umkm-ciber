<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AuditEvent;
use App\Enums\InvoiceStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OrderService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
    ) {}

    /**
     * Cancel an unpaid order and give the reserved stock back to the catalog.
     */
    public function cancel(Order $order, User $actor): Order
    {
        if (! $order->status->isCancellable()) {
            throw new InvalidArgumentException('Pesanan ini tidak dapat dibatalkan.');
        }

        return DB::transaction(function () use ($order, $actor): Order {
            $order->forceFill([
                'status' => OrderStatus::Cancelled,
                'cancelled_at' => now(),
            ])->save();

            $order->invoice?->forceFill(['status' => InvoiceStatus::Cancelled])->save();

            $order->payments()
                ->whereIn('status', [PaymentStatus::Pending, PaymentStatus::WaitingVerification])
                ->update(['status' => PaymentStatus::Expired]);

            $this->restoreReservedStock($order);

            $this->auditLog->log(
                event: AuditEvent::OrderCancelled,
                user: $actor,
                auditable: $order,
                newValues: ['status' => OrderStatus::Cancelled->value],
                description: 'Pesanan '.$order->order_number.' dibatalkan.',
            );

            $order->user->notify(new OrderStatusUpdatedNotification($order));

            return $order;
        });
    }

    /**
     * Mark a processed (paid) order as shipped / ready for pickup.
     */
    public function ship(Order $order, User $actor, ?int $distributionScheduleId = null): Order
    {
        if ($order->status !== OrderStatus::Processing) {
            throw new InvalidArgumentException('Hanya pesanan berstatus diproses yang dapat dikirim.');
        }

        return DB::transaction(function () use ($order, $actor, $distributionScheduleId): Order {
            $order->forceFill([
                'status' => OrderStatus::Shipped,
                'shipped_at' => now(),
                'distribution_schedule_id' => $distributionScheduleId ?? $order->distribution_schedule_id,
            ])->save();

            $this->auditLog->log(
                event: AuditEvent::OrderShipped,
                user: $actor,
                auditable: $order,
                newValues: ['status' => OrderStatus::Shipped->value],
                description: 'Pesanan '.$order->order_number.' dikirim/siap diambil.',
            );

            $order->user->notify(new OrderStatusUpdatedNotification($order));

            return $order;
        });
    }

    /**
     * Complete a shipped order (by the customer or the DC officer).
     */
    public function complete(Order $order, User $actor): Order
    {
        if ($order->status !== OrderStatus::Shipped) {
            throw new InvalidArgumentException('Hanya pesanan berstatus dikirim yang dapat diselesaikan.');
        }

        return DB::transaction(function () use ($order, $actor): Order {
            $order->forceFill([
                'status' => OrderStatus::Completed,
                'completed_at' => now(),
            ])->save();

            $this->auditLog->log(
                event: AuditEvent::OrderCompleted,
                user: $actor,
                auditable: $order,
                newValues: ['status' => OrderStatus::Completed->value],
                description: 'Pesanan '.$order->order_number.' selesai.',
            );

            $order->user->notify(new OrderStatusUpdatedNotification($order));

            return $order;
        });
    }

    /**
     * Expire unpaid orders whose invoice passed its due date. Intended to be
     * run from the scheduler.
     */
    public function expireOverdueOrders(): int
    {
        $expired = 0;

        Order::query()
            ->where('status', OrderStatus::PendingPayment)
            ->whereHas('invoice', function ($query): void {
                $query->where('status', InvoiceStatus::Unpaid)->where('due_at', '<', now());
            })
            ->with(['invoice', 'items', 'user'])
            ->each(function (Order $order) use (&$expired): void {
                DB::transaction(function () use ($order): void {
                    $order->forceFill([
                        'status' => OrderStatus::Expired,
                        'cancelled_at' => now(),
                    ])->save();

                    $order->invoice?->forceFill(['status' => InvoiceStatus::Expired])->save();

                    $order->payments()
                        ->where('status', PaymentStatus::Pending)
                        ->update(['status' => PaymentStatus::Expired]);

                    $this->restoreReservedStock($order);

                    $order->user->notify(new OrderStatusUpdatedNotification($order));
                });

                $expired++;
            });

        return $expired;
    }

    private function restoreReservedStock(Order $order): void
    {
        foreach ($order->items as $item) {
            Product::query()
                ->whereKey($item->product_id)
                ->increment('stock', $item->quantity);
        }
    }
}
