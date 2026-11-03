<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\AuditEvent;
use App\Enums\UserRole;
use App\Events\PaymentVerified;
use App\Notifications\OrderPaidNotification;
use App\Notifications\PaymentVerifiedNotification;
use App\Services\AuditLogService;
use App\Services\FinanceAutomationService;
use App\Services\InventoryService;
use App\Services\NotificationService;

/**
 * Automation chain that runs when finance verifies a payment:
 *  1. financial transaction + receipt + revenue records are created,
 *  2. warehouse stock is released for the order (outgoing goods + ledger),
 *  3. customer and DC officers are notified,
 *  4. the audit trail is written.
 */
class HandlePaymentVerified
{
    public function __construct(
        private readonly FinanceAutomationService $financeAutomation,
        private readonly InventoryService $inventoryService,
        private readonly NotificationService $notifications,
        private readonly AuditLogService $auditLog,
    ) {}

    public function handle(PaymentVerified $event): void
    {
        $payment = $event->payment;
        $order = $payment->order;

        $this->financeAutomation->createRecordsForVerifiedPayment($payment);
        $this->inventoryService->releaseForOrder($order, $payment->verifier);

        $payment->user->notify(new PaymentVerifiedNotification($payment));
        $this->notifications->notifyRoles(
            new OrderPaidNotification($order),
            UserRole::DcOfficer,
        );

        $this->auditLog->log(
            event: AuditEvent::PaymentVerified,
            user: $payment->verifier,
            auditable: $payment,
            newValues: [
                'payment_number' => $payment->payment_number,
                'amount' => (string) $payment->amount,
            ],
            description: 'Pembayaran '.$payment->payment_number.' diverifikasi.',
        );
    }
}
