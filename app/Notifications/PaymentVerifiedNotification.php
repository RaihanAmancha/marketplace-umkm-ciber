<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Payment;

class PaymentVerifiedNotification extends BaseNotification
{
    public function __construct(private readonly Payment $payment) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Pembayaran Terverifikasi',
            'message' => 'Pembayaran pesanan '.$this->payment->order->order_number
                .' telah diverifikasi. Pesanan Anda sedang diproses.',
            'url' => route('orders.show', $this->payment->order, absolute: false),
            'icon' => 'check-badge',
        ];
    }
}
