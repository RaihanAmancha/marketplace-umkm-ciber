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
 * Tripay closed-payment integration. Becomes active once the TRIPAY_*
 * credentials are configured.
 */
class TripayGateway extends AbstractGateway
{
    public function method(): PaymentMethod
    {
        return PaymentMethod::Tripay;
    }

    public function initiate(Invoice $invoice): Payment
    {
        $apiKey = (string) config('payment.gateways.tripay.api_key');
        $privateKey = (string) config('payment.gateways.tripay.private_key');
        $merchantCode = (string) config('payment.gateways.tripay.merchant_code');

        if ($apiKey === '' || $privateKey === '' || $merchantCode === '') {
            throw PaymentGatewayException::notConfigured('tripay');
        }

        $baseUrl = config('payment.gateways.tripay.is_production')
            ? 'https://tripay.co.id/api'
            : 'https://tripay.co.id/api-sandbox';

        $order = $invoice->order;
        $amount = (int) round((float) $invoice->amount);

        $signature = hash_hmac('sha256', $merchantCode.$invoice->invoice_number.$amount, $privateKey);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->post($baseUrl.'/transaction/create', [
                'method' => 'QRIS',
                'merchant_ref' => $invoice->invoice_number,
                'amount' => $amount,
                'customer_name' => $order->recipient_name,
                'customer_email' => $order->user->email,
                'customer_phone' => $order->recipient_phone,
                'order_items' => $order->items->map(static fn ($item): array => [
                    'sku' => $item->product_sku,
                    'name' => $item->product_name,
                    'price' => (int) round((float) $item->price),
                    'quantity' => $item->quantity,
                ])->all(),
                'expired_time' => $invoice->due_at->getTimestamp(),
                'signature' => $signature,
            ]);

        if ($response->failed() || $response->json('success') !== true) {
            throw PaymentGatewayException::requestFailed(
                'tripay',
                (string) $response->json('message', $response->body()),
            );
        }

        return $this->createPaymentRecord(
            invoice: $invoice,
            gatewayReference: (string) $response->json('data.reference'),
            gatewayPayload: [
                'reference' => $response->json('data.reference'),
                'checkout_url' => $response->json('data.checkout_url'),
                'qr_url' => $response->json('data.qr_url'),
            ],
        );
    }

    public function requiresManualVerification(): bool
    {
        return false;
    }
}
