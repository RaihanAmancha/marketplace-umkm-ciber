<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Payment;

class PaymentRejectedNotification extends BaseNotification
{
    public function __construct(private readonly Payment $payment) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Bukti Pembayaran Ditolak',
            'message' => 'Bukti pembayaran pesanan '.$this->payment->order->order_number
                .' ditolak'
                .($this->payment->rejection_reason ? ': '.$this->payment->rejection_reason : '.')
                .' Silakan unggah ulang bukti pembayaran yang valid.',
            'url' => route('orders.show', $this->payment->order, absolute: false),
            'icon' => 'x-circle',
        ];
    }
}
