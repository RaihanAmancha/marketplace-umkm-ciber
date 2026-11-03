<?php

declare(strict_types=1);

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmSaleController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->umkmProfile;

        $paidItems = OrderItem::query()
            ->where('umkm_profile_id', $profile->id)
            ->whereHas('order', fn (Builder $query) => $query->whereNotNull('paid_at'));

        return view('umkm.sales.index', [
            'sales' => (clone $paidItems)
                ->with(['order.user', 'product.primaryImage'])
                ->latest()
                ->paginate(15),
            'totalQuantity' => (int) (clone $paidItems)->sum('quantity'),
            'totalAmount' => (float) (clone $paidItems)->sum('subtotal'),
        ]);
    }
}
