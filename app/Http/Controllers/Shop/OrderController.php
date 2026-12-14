<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\StorePaymentProofRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\AuditLogService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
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

    public function index(Request $request): InertiaResponse
    {
        $status = OrderStatus::tryFrom($request->string('status')->toString());
        $paginator = $this->orders->paginateForUser(
            userId: $request->user()->id,
            status: $status,
        );

        return Inertia::render('Shop/Orders/Index', [
            'title' => 'Pesanan Saya',
            'orders' => $this->serializePaginator($paginator, fn (Order $order): array => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'created_at_formatted' => $order->created_at->translatedFormat('d F Y H:i'),
                'status' => [
                    'value' => $order->status->value,
                    'label' => $order->status->label(),
                    'color' => $order->status->color(),
                ],
                'total_quantity' => $order->totalQuantity(),
                'total' => (float) $order->total,
                'thumbnails' => $order->items->take(3)->map(fn (OrderItem $item): ?string => $item->product?->primaryImageUrl())->values()->all(),
            ]),
            'statuses' => collect(OrderStatus::cases())->map(fn (OrderStatus $case): array => [
                'value' => $case->value,
                'label' => $case->label(),
            ])->values()->all(),
            'activeStatus' => $status?->value,
        ]);
    }

    public function show(Request $request, Order $order): InertiaResponse
    {
        $this->authorize('view', $order);

        $order->load([
            'items.product.primaryImage',
            'invoice',
            'payments' => fn ($query) => $query->latest(),
            'receipt',
        ]);

        $payment = $order->payments->first();
        $qrisPath = $payment !== null
            ? (data_get($payment->gateway_payload, 'qris_image') ?? Setting::get('payment.qris_image'))
            : null;

        return Inertia::render('Shop/Orders/Show', [
            'title' => 'Pesanan '.$order->order_number,
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'created_at_formatted' => $order->created_at->translatedFormat('d F Y H:i'),
                'status' => [
                    'value' => $order->status->value,
                    'label' => $order->status->label(),
                    'color' => $order->status->color(),
                ],
                'subtotal' => (float) $order->subtotal,
                'shipping_cost' => (float) $order->shipping_cost,
                'total' => (float) $order->total,
                'shipping_method' => $order->shipping_method,
                'recipient_name' => $order->recipient_name,
                'recipient_phone' => $order->recipient_phone,
                'shipping_address' => $order->shipping_address,
                'notes' => $order->notes,
                'items' => $order->items->map(fn (OrderItem $item): array => [
                    'id' => $item->id,
                    'product_name' => $item->product_name,
                    'quantity' => (int) $item->quantity,
                    'price' => (float) $item->price,
                    'subtotal' => (float) $item->subtotal,
                    'image_url' => $item->product?->primaryImageUrl(),
                ])->values()->all(),
                'invoice' => $order->invoice ? [
                    'id' => $order->invoice->id,
                    'invoice_number' => $order->invoice->invoice_number,
                    'due_at_formatted' => $order->invoice->due_at->translatedFormat('d F Y H:i'),
                ] : null,
                'receipt' => $order->receipt ? [
                    'id' => $order->receipt->id,
                    'receipt_number' => $order->receipt->receipt_number,
                ] : null,
                'can_cancel' => $request->user()->can('cancel', $order),
                'can_complete' => $request->user()->can('complete', $order),
            ],
            'payment' => $payment ? [
                'id' => $payment->id,
                'status' => $payment->status->value,
                'rejection_reason' => $payment->rejection_reason,
                'qris_image_url' => $qrisPath ? Storage::disk('public')->url($qrisPath) : null,
            ] : null,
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
