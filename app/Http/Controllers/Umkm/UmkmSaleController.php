<?php

declare(strict_types=1);

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UmkmSaleController extends Controller
{
    public function index(Request $request): Response
    {
        $profile = $request->user()->umkmProfile;

        $paidItems = OrderItem::query()
            ->where('umkm_profile_id', $profile->id)
            ->whereHas('order', fn (Builder $query) => $query->whereNotNull('paid_at'));

        $sales = (clone $paidItems)
            ->with(['order.user', 'product.primaryImage'])
            ->latest()
            ->paginate(15)
            ->through(fn (OrderItem $sale): array => [
                'id' => $sale->id,
                'product_name' => $sale->product_name,
                'order_number' => $sale->order->order_number,
                'paid_at_formatted' => $sale->order->paid_at?->translatedFormat('d M Y') ?? '-',
                'quantity' => (int) $sale->quantity,
                'subtotal' => (float) $sale->subtotal,
            ]);

        return Inertia::render('Umkm/Sales/Index', [
            'title' => 'Penjualan',
            'sales' => $sales,
            'totalQuantity' => (int) (clone $paidItems)->sum('quantity'),
            'totalAmount' => (float) (clone $paidItems)->sum('subtotal'),
        ]);
    }
}
