<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Payments\Contracts\PaymentGatewayInterface;
use App\Services\ReferenceNumberGenerator;

abstract class AbstractGateway implements PaymentGatewayInterface
{
    public function __construct(protected readonly ReferenceNumberGenerator $referenceNumber) {}

    /**
     * @param  array<string, mixed>|null  $gatewayPayload
     */
    protected function createPaymentRecord(
        Invoice $invoice,
        ?string $gatewayReference = null,
        ?array $gatewayPayload = null,
    ): Payment {
        return Payment::query()->create([
            'payment_number' => $this->referenceNumber->generate('PAY', Payment::class, 'payment_number'),
            'invoice_id' => $invoice->id,
            'order_id' => $invoice->order_id,
            'user_id' => $invoice->order->user_id,
            'method' => $this->method(),
            'gateway_reference' => $gatewayReference,
            'gateway_payload' => $gatewayPayload,
            'amount' => $invoice->amount,
            'status' => PaymentStatus::Pending,
        ]);
    }
}
