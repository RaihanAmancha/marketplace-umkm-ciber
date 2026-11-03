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
 * Midtrans Snap integration. Becomes active once MIDTRANS_SERVER_KEY is set.
 */
class MidtransGateway extends AbstractGateway
{
    public function method(): PaymentMethod
    {
        return PaymentMethod::Midtrans;
    }

    public function initiate(Invoice $invoice): Payment
    {
        $serverKey = (string) config('payment.gateways.midtrans.server_key');

        if ($serverKey === '') {
            throw PaymentGatewayException::notConfigured('midtrans');
        }

        $baseUrl = config('payment.gateways.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';

        $order = $invoice->order;

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($baseUrl.'/snap/v1/transactions', [
                'transaction_details' => [
                    'order_id' => $invoice->invoice_number,
                    'gross_amount' => (int) round((float) $invoice->amount),
                ],
                'customer_details' => [
                    'first_name' => $order->recipient_name,
                    'email' => $order->user->email,
                    'phone' => $order->recipient_phone,
                ],
                'item_details' => $order->items->map(static fn ($item): array => [
                    'id' => $item->product_sku,
                    'name' => str($item->product_name)->limit(50)->toString(),
                    'price' => (int) round((float) $item->price),
                    'quantity' => $item->quantity,
                ])->all(),
            ]);

        if ($response->failed()) {
            throw PaymentGatewayException::requestFailed(
                'midtrans',
                (string) $response->json('error_messages.0', $response->body()),
            );
        }

        return $this->createPaymentRecord(
            invoice: $invoice,
            gatewayReference: (string) $response->json('token'),
            gatewayPayload: [
                'snap_token' => $response->json('token'),
                'redirect_url' => $response->json('redirect_url'),
            ],
        );
    }

    public function requiresManualVerification(): bool
    {
        return false;
    }
}
