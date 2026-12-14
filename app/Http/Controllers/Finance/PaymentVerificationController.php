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
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PaymentVerificationController extends Controller
{
    public function __construct(
        private readonly PaymentRepositoryInterface $payments,
        private readonly PaymentService $paymentService,
    ) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Payment::class);

        $status = PaymentStatus::tryFrom($request->string('status')->toString())
            ?? PaymentStatus::WaitingVerification;
        $search = $request->string('q')->toString();

        $paginator = $this->payments->paginateByFilters(
            search: $search ?: null,
            status: $status,
        );

        return Inertia::render('Finance/Payments/Index', [
            'title' => 'Verifikasi Pembayaran',
            'payments' => $this->serializePaginator($paginator, fn (Payment $payment): array => [
                'id' => $payment->id,
                'payment_number' => $payment->payment_number,
                'order_number' => $payment->order?->order_number ?? '-',
                'customer_name' => $payment->user?->name ?? '-',
                'method' => [
                    'value' => $payment->method->value,
                    'label' => $payment->method->label(),
                ],
                'amount' => (float) $payment->amount,
                'status' => [
                    'value' => $payment->status->value,
                    'label' => $payment->status->label(),
                    'color' => $payment->status->color(),
                ],
            ]),
            'statuses' => collect(PaymentStatus::cases())->map(fn (PaymentStatus $case): array => [
                'value' => $case->value,
                'label' => $case->label(),
            ])->values()->all(),
            'activeStatus' => $status->value,
            'search' => $search,
        ]);
    }

    public function show(Request $request, Payment $payment): Response
    {
        $this->authorize('view', $payment);

        $payment->load(['order.items', 'invoice', 'user', 'verifier', 'receipt']);

        return Inertia::render('Finance/Payments/Show', [
            'title' => 'Pembayaran '.$payment->payment_number,
            'payment' => [
                'id' => $payment->id,
                'payment_number' => $payment->payment_number,
                'amount' => (float) $payment->amount,
                'method' => [
                    'value' => $payment->method->value,
                    'label' => $payment->method->label(),
                ],
                'status' => [
                    'value' => $payment->status->value,
                    'label' => $payment->status->label(),
                    'color' => $payment->status->color(),
                ],
                'proof_url' => $payment->proof_path !== null
                    ? Storage::disk('public')->url($payment->proof_path)
                    : null,
                'proof_is_pdf' => $payment->proof_path !== null
                    && str_ends_with(strtolower($payment->proof_path), '.pdf'),
                'proof_uploaded_at_formatted' => $payment->proof_uploaded_at?->translatedFormat('d F Y H:i'),
                'verified_at_formatted' => $payment->verified_at?->translatedFormat('d M Y H:i'),
                'rejection_reason' => $payment->rejection_reason,
                'invoice_number' => $payment->invoice?->invoice_number ?? '-',
                'order_number' => $payment->order?->order_number ?? '-',
                'customer_name' => $payment->user?->name ?? '-',
                'verifier_name' => $payment->verifier?->name,
                'items' => $payment->order?->items->map(fn ($item): array => [
                    'id' => $item->id,
                    'product_name' => $item->product_name,
                    'quantity' => (int) $item->quantity,
                    'price' => (float) $item->price,
                    'subtotal' => (float) $item->subtotal,
                ])->values()->all() ?? [],
                'can_verify' => $request->user()->can('verify', $payment),
            ],
        ]);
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
