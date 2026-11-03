<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dc;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dc\StoreOutgoingGoodRequest;
use App\Models\OutgoingGood;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class OutgoingGoodController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        return view('dc.outgoing.index', [
            'outgoingGoods' => OutgoingGood::query()
                ->with(['product', 'warehouse', 'order', 'releaser'])
                ->when($search, function (Builder $query, string $search): void {
                    $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                    $query->where(function (Builder $inner) use ($like): void {
                        $inner->where('code', 'like', $like)
                            ->orWhereHas('product', fn (Builder $q) => $q->where('name', 'like', $like))
                            ->orWhereHas('order', fn (Builder $q) => $q->where('order_number', 'like', $like));
                    });
                })
                ->latest('released_at')
                ->paginate(15)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('dc.outgoing.create', [
            'products' => Product::query()
                ->whereHas('inventories', fn (Builder $query) => $query->where('quantity', '>', 0))
                ->with('inventories.warehouse')
                ->orderBy('name')
                ->get(),
            'warehouses' => Warehouse::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreOutgoingGoodRequest $request): RedirectResponse
    {
        $product = Product::query()->findOrFail($request->validated('product_id'));
        $warehouse = Warehouse::query()->findOrFail($request->validated('warehouse_id'));

        try {
            $outgoing = $this->inventoryService->releaseOutgoing(
                product: $product,
                warehouse: $warehouse,
                quantity: (int) $request->validated('quantity'),
                releaser: $request->user(),
                destination: $request->validated('destination'),
                notes: $request->validated('notes'),
            );
        } catch (InvalidArgumentException $exception) {
            return back()->withInput()->withErrors(['quantity' => $exception->getMessage()]);
        }

        return redirect()
            ->route('dc.outgoing.index')
            ->with('success', 'Barang keluar '.$outgoing->code.' berhasil dicatat.');
    }
}
