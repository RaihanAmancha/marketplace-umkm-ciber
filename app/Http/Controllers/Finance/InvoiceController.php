<?php

declare(strict_types=1);

namespace App\Http\Controllers\Finance;

use App\Enums\InvoiceStatus;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $status = InvoiceStatus::tryFrom($request->string('status')->toString());
        $search = $request->string('q')->toString();

        return view('finance.invoices.index', [
            'invoices' => Invoice::query()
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
                ->withQueryString(),
            'statuses' => InvoiceStatus::cases(),
            'activeStatus' => $status,
            'search' => $search,
        ]);
    }
}
