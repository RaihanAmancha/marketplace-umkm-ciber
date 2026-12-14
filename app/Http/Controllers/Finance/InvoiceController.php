<?php

declare(strict_types=1);

namespace App\Http\Controllers\Finance;

use App\Enums\InvoiceStatus;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InvoiceController extends Controller
{
    public function index(Request $request): Response
    {
        $status = InvoiceStatus::tryFrom($request->string('status')->toString());
        $search = $request->string('q')->toString();

        $paginator = Invoice::query()
            ->with(['order.user'])
            ->when($status, fn (Builder $query, InvoiceStatus $status) => $query->where('status', $status))
            ->when($search, function (Builder $query, string $search): void {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->where(function (Builder $inner) use ($like): void {
                    $inner->where('invoice_number', 'like', $like)
                        ->orWhereHas('order', fn (Builder $q) => $q->where('order_number', 'like', $like));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Finance/Invoices/Index', [
            'title' => 'Invoice',
            'invoices' => $this->serializePaginator($paginator, fn (Invoice $invoice): array => [
                'id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'order_number' => $invoice->order?->order_number ?? '-',
                'customer_name' => $invoice->order?->user?->name ?? '-',
                'due_at_formatted' => $invoice->due_at->translatedFormat('d M Y H:i'),
                'amount' => (float) $invoice->amount,
                'status' => [
                    'value' => $invoice->status->value,
                    'label' => $invoice->status->label(),
                    'color' => $invoice->status->color(),
                ],
                'pdf_url' => $invoice->order_id ? route('orders.invoice', $invoice->order_id) : null,
            ]),
            'statuses' => collect(InvoiceStatus::cases())->map(fn (InvoiceStatus $case): array => [
                'value' => $case->value,
                'label' => $case->label(),
            ])->values()->all(),
            'activeStatus' => $status?->value ?? '',
            'search' => $search,
        ]);
    }
}
