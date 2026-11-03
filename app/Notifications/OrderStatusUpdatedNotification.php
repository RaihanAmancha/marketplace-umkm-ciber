<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Order;

class OrderStatusUpdatedNotification extends BaseNotification
{
    public function __construct(private readonly Order $order) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Status Pesanan Diperbarui',
            'message' => 'Pesanan '.$this->order->order_number.' kini berstatus: '
                .$this->order->status->label().'.',
            'url' => route('orders.show', $this->order, absolute: false),
            'icon' => 'shopping-bag',
        ];
    }
}
