<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Order;

class OrderPlacedNotification extends BaseNotification
{
    public function __construct(private readonly Order $order) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Pesanan Berhasil Dibuat',
            'message' => 'Pesanan '.$this->order->order_number.' senilai '
                .rupiah($this->order->total)
                .' menunggu pembayaran. Selesaikan sebelum '
                .$this->order->invoice?->due_at?->translatedFormat('d F Y H:i').'.',
            'url' => route('orders.show', $this->order, absolute: false),
            'icon' => 'shopping-cart',
        ];
    }
}
