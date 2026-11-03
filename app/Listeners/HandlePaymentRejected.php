<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\AuditEvent;
use App\Events\PaymentRejected;
use App\Notifications\PaymentRejectedNotification;
use App\Services\AuditLogService;

class HandlePaymentRejected
{
    public function __construct(private readonly AuditLogService $auditLog) {}

    public function handle(PaymentRejected $event): void
    {
        $payment = $event->payment;

        $payment->user->notify(new PaymentRejectedNotification($payment));

        $this->auditLog->log(
            event: AuditEvent::PaymentRejected,
            user: $payment->verifier,
            auditable: $payment,
            newValues: [
                'payment_number' => $payment->payment_number,
                'reason' => $payment->rejection_reason,
            ],
            description: 'Pembayaran '.$payment->payment_number.' ditolak.',
        );
    }
}
