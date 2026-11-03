<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\AuditEvent;
use App\Enums\UserRole;
use App\Enums\VerificationAction;
use App\Events\ProductStatusChanged;
use App\Notifications\ProductAwaitingDeliveryNotification;
use App\Notifications\ProductStatusUpdatedNotification;
use App\Notifications\ProductSubmittedNotification;
use App\Services\AuditLogService;
use App\Services\NotificationService;

class HandleProductStatusChanged
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notifications,
    ) {}

    public function handle(ProductStatusChanged $event): void
    {
        $product = $event->product;
        $owner = $product->umkmProfile->user;

        match ($event->action) {
            VerificationAction::Submitted => $this->notifications->notifyRoles(
                new ProductSubmittedNotification($product),
                UserRole::WebsiteAdmin,
                UserRole::SuperAdmin,
            ),
            VerificationAction::Approved => $this->handleApproved($event),
            default => $owner->notify(
                new ProductStatusUpdatedNotification($product, $event->action, $event->notes)
            ),
        };

        $this->auditLog->log(
            event: $this->auditEventFor($event->action),
            auditable: $product,
            oldValues: ['status' => $event->from->value],
            newValues: ['status' => $event->to->value],
            description: 'Produk "'.$product->name.'": '.$event->action->label()
                .($event->notes ? ' — '.$event->notes : ''),
        );
    }

    private function handleApproved(ProductStatusChanged $event): void
    {
        $product = $event->product;

        $product->umkmProfile->user->notify(
            new ProductStatusUpdatedNotification($product, $event->action, $event->notes)
        );

        $this->notifications->notifyRoles(
            new ProductAwaitingDeliveryNotification($product),
            UserRole::DcOfficer,
        );
    }

    private function auditEventFor(VerificationAction $action): AuditEvent
    {
        return match ($action) {
            VerificationAction::Submitted => AuditEvent::ProductSubmitted,
            VerificationAction::Approved => AuditEvent::ProductApproved,
            VerificationAction::Rejected => AuditEvent::ProductRejected,
            VerificationAction::Revision => AuditEvent::ProductRevision,
            VerificationAction::Received => AuditEvent::ProductReceived,
            VerificationAction::Published => AuditEvent::ProductPublished,
            VerificationAction::Unpublished => AuditEvent::ProductUnpublished,
        };
    }
}
