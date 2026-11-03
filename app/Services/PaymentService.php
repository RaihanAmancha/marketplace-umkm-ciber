<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Events\PaymentProofSubmitted;
use App\Events\PaymentRejected;
use App\Events\PaymentVerified;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use App\Payments\PaymentGatewayManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PaymentService
{
    public function __construct(
        private readonly PaymentGatewayManager $gateways,
        private readonly FileStorageService $files,
    ) {}

    /**
     * Create the payment for a freshly issued invoice using the configured
     * gateway (static QRIS by default).
     */
    public function initiateForInvoice(Invoice $invoice, ?string $gateway = null): Payment
    {
        return $this->gateways->gateway($gateway)->initiate($invoice);
    }

    /**
     * Customer uploads a manual transfer/QRIS proof.
     */
    public function uploadProof(Payment $payment, UploadedFile $proof, User $customer): Payment
    {
        if (! in_array($payment->status, [PaymentStatus::Pending, PaymentStatus::WaitingVerification, PaymentStatus::Rejected], true)) {
            throw new InvalidArgumentException('Pembayaran ini tidak dapat menerima bukti baru.');
        }

        return DB::transaction(function () use ($payment, $proof, $customer): Payment {
            $this->files->deletePublic($payment->proof_path);

            $payment->fill([
                'proof_path' => $this->files->storePublic($proof, 'payment-proofs/'.$customer->id),
                'proof_uploaded_at' => now(),
                'status' => PaymentStatus::WaitingVerification,
                'rejection_reason' => null,
            ])->save();

            $order = $payment->order;

            if ($order->status === OrderStatus::PendingPayment) {
                $order->forceFill(['status' => OrderStatus::WaitingVerification])->save();
            }

            event(new PaymentProofSubmitted($payment));

            return $payment;
        });
    }

    /**
     * Finance verifies the payment. Downstream automation (financial records,
     * stock release, notifications, audit) runs in the PaymentVerified
     * listener within this same transaction.
     */
    public function verify(Payment $payment, User $verifier): Payment
    {
        return DB::transaction(function () use ($payment, $verifier): Payment {
            $payment->fill([
                'status' => PaymentStatus::Verified,
                'verified_by' => $verifier->id,
                'verified_at' => now(),
            ])->save();

            $payment->invoice->fill([
                'status' => InvoiceStatus::Paid,
                'paid_at' => now(),
            ])->save();

            $payment->order->forceFill([
                'status' => OrderStatus::Processing,
                'paid_at' => now(),
            ])->save();

            $payment->refresh()->load(['order.items', 'invoice', 'user', 'verifier']);

            event(new PaymentVerified($payment));

            return $payment;
        });
    }

    /**
     * Finance rejects the proof; the customer may upload a new one.
     */
    public function reject(Payment $payment, User $verifier, string $reason): Payment
    {
        return DB::transaction(function () use ($payment, $verifier, $reason): Payment {
            $payment->fill([
                'status' => PaymentStatus::Rejected,
                'verified_by' => $verifier->id,
                'verified_at' => now(),
                'rejection_reason' => $reason,
            ])->save();

            $payment->order->forceFill(['status' => OrderStatus::PendingPayment])->save();

            event(new PaymentRejected($payment));

            return $payment;
        });
    }
}
