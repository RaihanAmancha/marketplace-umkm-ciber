<?php

declare(strict_types=1);

namespace App\Payments\Gateways;

use App\Enums\PaymentMethod;
use App\Exceptions\PaymentGatewayException;
use App\Models\Invoice;
use App\Models\Payment;
use App\Payments\AbstractGateway;
use Illuminate\Support\Facades\Http;

/**
 * Xendit invoice integration. Becomes active once XENDIT_SECRET_KEY is set.
 */
class XenditGateway extends AbstractGateway
{
    public function method(): PaymentMethod
    {
        return PaymentMethod::Xendit;
    }

    public function initiate(Invoice $invoice): Payment
    {
        $secretKey = (string) config('payment.gateways.xendit.secret_key');

        if ($secretKey === '') {
            throw PaymentGatewayException::notConfigured('xendit');
        }

        $order = $invoice->order;

        $response = Http::withBasicAuth($secretKey, '')
            ->acceptJson()
            ->post('https://api.xendit.co/v2/invoices', [
                'external_id' => $invoice->invoice_number,
                'amount' => (int) round((float) $invoice->amount),
                'description' => 'Pembayaran pesanan '.$order->order_number,
                'invoice_duration' => max(60, $invoice->due_at->diffInSeconds(now(), true)),
                'customer' => [
                    'given_names' => $order->recipient_name,
                    'email' => $order->user->email,
                    'mobile_number' => $order->recipient_phone,
                ],
                'currency' => 'IDR',
            ]);

        if ($response->failed()) {
            throw PaymentGatewayException::requestFailed(
                'xendit',
                (string) $response->json('message', $response->body()),
            );
        }

        return $this->createPaymentRecord(
            invoice: $invoice,
            gatewayReference: (string) $response->json('id'),
            gatewayPayload: [
                'invoice_id' => $response->json('id'),
                'invoice_url' => $response->json('invoice_url'),
            ],
        );
    }

    public function requiresManualVerification(): bool
    {
        return false;
    }
}
