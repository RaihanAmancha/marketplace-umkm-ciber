<?php

declare(strict_types=1);

namespace App\Payments\Gateways;

use App\Enums\PaymentMethod;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Setting;
use App\Payments\AbstractGateway;

/**
 * Static QRIS flow: the customer scans the cooperative's static QRIS image
 * and uploads a transfer proof which finance verifies manually.
 */
class QrisStaticGateway extends AbstractGateway
{
    public function method(): PaymentMethod
    {
        return PaymentMethod::QrisStatic;
    }

    public function initiate(Invoice $invoice): Payment
    {
        return $this->createPaymentRecord(
            invoice: $invoice,
            gatewayPayload: [
                'qris_image' => Setting::get('payment.qris_image'),
                'merchant_name' => Setting::get('payment.qris_merchant_name', config('app.name')),
            ],
        );
    }

    public function requiresManualVerification(): bool
    {
        return true;
    }
}
