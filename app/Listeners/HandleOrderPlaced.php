<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\AuditEvent;
use App\Events\OrderPlaced;
use App\Notifications\OrderPlacedNotification;
use App\Services\AuditLogService;

class HandleOrderPlaced
{
    public function __construct(private readonly AuditLogService $auditLog) {}

    public function handle(OrderPlaced $event): void
    {
        $order = $event->order;

        $order->user->notify(new OrderPlacedNotification($order));

        $this->auditLog->log(
            event: AuditEvent::OrderPlaced,
            user: $order->user,
            auditable: $order,
            newValues: ['order_number' => $order->order_number, 'total' => (string) $order->total],
            description: 'Pesanan '.$order->order_number.' dibuat senilai '.rupiah($order->total).'.',
        );
    }
}
