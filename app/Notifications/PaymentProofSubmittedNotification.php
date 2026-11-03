<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Payment;

class PaymentProofSubmittedNotification extends BaseNotification
{
    public function __construct(private readonly Payment $payment) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Bukti Pembayaran Baru',
            'message' => 'Bukti pembayaran untuk pesanan '.$this->payment->order->order_number
                .' senilai '.rupiah($this->payment->amount).' menunggu verifikasi.',
            'url' => route('finance.payments.show', $this->payment, absolute: false),
            'icon' => 'banknotes',
        ];
    }
}
