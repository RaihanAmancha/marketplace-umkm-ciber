<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\AuditEvent;
use App\Enums\UserRole;
use App\Events\PaymentProofSubmitted;
use App\Notifications\PaymentProofSubmittedNotification;
use App\Services\AuditLogService;
use App\Services\NotificationService;

class HandlePaymentProofSubmitted
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notifications,
    ) {}

    public function handle(PaymentProofSubmitted $event): void
    {
        $payment = $event->payment;

        $this->notifications->notifyRoles(
            new PaymentProofSubmittedNotification($payment),
            UserRole::Finance,
            UserRole::SuperAdmin,
        );

        $this->auditLog->log(
            event: AuditEvent::PaymentProofUploaded,
            user: $payment->user,
            auditable: $payment,
            newValues: ['payment_number' => $payment->payment_number],
            description: 'Bukti pembayaran '.$payment->payment_number.' diunggah.',
        );
    }
}
