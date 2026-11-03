<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\StorePaymentProofRequest;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\AuditLogService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly OrderService $orderService,
        private readonly PaymentService $paymentService,
        private readonly AuditLogService $auditLog,
    ) {}

    public function index(Request $request): View
    {
        $status = OrderStatus::tryFrom($request->string('status')->toString());

        return view('shop.orders.index', [
            'orders' => $this->orders->paginateForUser(
                userId: $request->user()->id,
                status: $status,
            ),
            'statuses' => OrderStatus::cases(),
            'activeStatus' => $status,
        ]);
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load([
            'items.product.primaryImage',
            'invoice',
            'payments' => fn ($query) => $query->latest(),
            'receipt',
        ]);

        return view('shop.orders.show', [
            'order' => $order,
            'payment' => $order->payments->first(),
        ]);
    }

    public function invoice(Order $order): Response
    {
        $this->authorize('view', $order);

        $order->load(['items', 'invoice', 'user']);

        abort_if($order->invoice === null, 404);

        return Pdf::loadView('pdf.invoice', ['order' => $order, 'invoice' => $order->invoice])
            ->setPaper('a4')
            ->download($order->invoice->invoice_number.'.pdf');
    }

    public function receipt(Order $order): Response
    {
        $this->authorize('view', $order);

        $order->load(['items', 'receipt.payment', 'user']);

        abort_if($order->receipt === null, 404);

        return Pdf::loadView('pdf.receipt', ['order' => $order, 'receipt' => $order->receipt])
            ->setPaper('a5', 'landscape')
            ->download($order->receipt->receipt_number.'.pdf');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('cancel', $order);

        try {
            $this->orderService->cancel($order, $request->user());
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['order' => $exception->getMessage()]);
        }

        return back()->with('success', 'Pesanan '.$order->order_number.' dibatalkan.');
    }

    public function complete(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('complete', $order);

        try {
            $this->orderService->complete($order, $request->user());
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['order' => $exception->getMessage()]);
        }

        return back()->with('success', 'Terima kasih! Pesanan telah selesai.');
    }

    public function storePaymentProof(StorePaymentProofRequest $request, Order $order): RedirectResponse
    {
        $payment = $order->payments()->latest()->first();

        if ($payment === null) {
            return back()->withErrors(['proof' => 'Data pembayaran tidak ditemukan untuk pesanan ini.']);
        }

        try {
            $this->paymentService->uploadProof($payment, $request->file('proof'), $request->user());
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['proof' => $exception->getMessage()]);
        }

        return back()->with('success', 'Bukti pembayaran terkirim dan menunggu verifikasi tim keuangan.');
    }
}
