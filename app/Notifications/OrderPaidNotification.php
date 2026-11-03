<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Order;

/**
 * Sent to DC officers when an order is paid so they can prepare the goods.
 */
class OrderPaidNotification extends BaseNotification
{
    public function __construct(private readonly Order $order) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Pesanan Siap Diproses',
            'message' => 'Pesanan '.$this->order->order_number
                .' telah dibayar. Siapkan barang untuk pengiriman/pengambilan.',
            'url' => route('dc.orders.show', $this->order, absolute: false),
            'icon' => 'archive-box',
        ];
    }
}
