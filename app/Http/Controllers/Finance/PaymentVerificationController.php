<?php

declare(strict_types=1);

namespace App\Http\Controllers\Finance;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentVerificationController extends Controller
{
    public function __construct(
        private readonly PaymentRepositoryInterface $payments,
        private readonly PaymentService $paymentService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Payment::class);

        $status = PaymentStatus::tryFrom($request->string('status')->toString())
            ?? PaymentStatus::WaitingVerification;

        return view('finance.payments.index', [
            'payments' => $this->payments->paginateByFilters(
                search: $request->string('q')->toString() ?: null,
                status: $status,
            ),
            'statuses' => PaymentStatus::cases(),
            'activeStatus' => $status,
            'search' => $request->string('q')->toString(),
        ]);
    }

    public function show(Payment $payment): View
    {
        $this->authorize('view', $payment);

        $payment->load(['order.items', 'invoice', 'user', 'verifier', 'receipt']);

        return view('finance.payments.show', ['payment' => $payment]);
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorize('verify', $payment);

        $this->paymentService->verify($payment, $request->user());

        return redirect()
            ->route('finance.payments.index')
            ->with('success', 'Pembayaran '.$payment->payment_number.' diverifikasi. Transaksi, kwitansi, dan pendapatan dibuat otomatis.');
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorize('verify', $payment);

        $validated = $request->validate(
            ['reason' => ['required', 'string', 'max:500']],
            [],
            ['reason' => 'alasan penolakan'],
        );

        $this->paymentService->reject($payment, $request->user(), $validated['reason']);

        return redirect()
            ->route('finance.payments.index')
            ->with('success', 'Pembayaran '.$payment->payment_number.' ditolak.');
    }
}
