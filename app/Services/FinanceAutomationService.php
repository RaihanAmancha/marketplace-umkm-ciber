<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\RevenueStatus;
use App\Enums\TransactionType;
use App\Models\FinancialTransaction;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\Revenue;
use App\Models\Setting;

/**
 * Creates all financial records automatically once a payment is verified.
 * Finance staff never input transactions manually — this service is the
 * single writer for financial transactions, receipts, and revenue records.
 */
class FinanceAutomationService
{
    public function __construct(
        private readonly ReferenceNumberGenerator $referenceNumber,
    ) {}

    public function createRecordsForVerifiedPayment(Payment $payment): void
    {
        $this->createFinancialTransaction($payment);
        $this->createReceipt($payment);
        $this->createRevenueRecords($payment);
    }

    private function createFinancialTransaction(Payment $payment): void
    {
        if (FinancialTransaction::query()->where('payment_id', $payment->id)->exists()) {
            return;
        }

        FinancialTransaction::query()->create([
            'transaction_number' => $this->referenceNumber->generate('TRX', FinancialTransaction::class, 'transaction_number'),
            'type' => TransactionType::Income,
            'category' => 'sales',
            'payment_id' => $payment->id,
            'order_id' => $payment->order_id,
            'amount' => $payment->amount,
            'description' => 'Penjualan pesanan '.$payment->order->order_number,
            'transaction_date' => now()->toDateString(),
        ]);
    }

    private function createReceipt(Payment $payment): void
    {
        if (Receipt::query()->where('payment_id', $payment->id)->exists()) {
            return;
        }

        Receipt::query()->create([
            'receipt_number' => $this->referenceNumber->generate('RCP', Receipt::class, 'receipt_number'),
            'payment_id' => $payment->id,
            'order_id' => $payment->order_id,
            'amount' => $payment->amount,
            'issued_at' => now(),
        ]);
    }

    /**
     * One revenue record per UMKM involved in the order, split by the
     * subtotal of that UMKM's items minus the platform fee.
     */
    private function createRevenueRecords(Payment $payment): void
    {
        $order = $payment->order;

        if (Revenue::query()->where('order_id', $order->id)->exists()) {
            return;
        }

        $feePercent = (float) Setting::get('payment.platform_fee_percent', '5');

        $order->items()
            ->get()
            ->groupBy('umkm_profile_id')
            ->each(function ($items, int $umkmProfileId) use ($order, $feePercent): void {
                $gross = (float) $items->sum(fn (OrderItem $item): float => (float) $item->subtotal);
                $fee = round($gross * $feePercent / 100, 2);

                Revenue::query()->create([
                    'order_id' => $order->id,
                    'umkm_profile_id' => $umkmProfileId,
                    'gross_amount' => $gross,
                    'platform_fee' => $fee,
                    'net_amount' => $gross - $fee,
                    'status' => RevenueStatus::Pending,
                ]);
            });
    }
}
