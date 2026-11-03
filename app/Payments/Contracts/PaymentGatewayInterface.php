<?php

declare(strict_types=1);

namespace App\Payments\Contracts;

use App\Enums\PaymentMethod;
use App\Models\Invoice;
use App\Models\Payment;

interface PaymentGatewayInterface
{
    /**
     * The payment method this gateway produces.
     */
    public function method(): PaymentMethod;

    /**
     * Create the payment record (and, for API gateways, the remote
     * transaction) for the given invoice.
     */
    public function initiate(Invoice $invoice): Payment;

    /**
     * Whether the customer must upload a manual payment proof that finance
     * verifies by hand (true for static QRIS, false for API gateways which
     * confirm through callbacks).
     */
    public function requiresManualVerification(): bool;
}
