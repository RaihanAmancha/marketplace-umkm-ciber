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
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class OutgoingGoodController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService) {}

    public function index(Request $request): Response
    {
        $search = $request->string('q')->toString();

        $outgoingGoods = OutgoingGood::query()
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
            ->withQueryString()
            ->through(fn (OutgoingGood $outgoing): array => [
                'id' => $outgoing->id,
                'code' => $outgoing->code,
                'product_name' => $outgoing->product?->name ?? '-',
                'warehouse_name' => $outgoing->warehouse?->name ?? '-',
                'quantity' => (int) $outgoing->quantity,
                'order_number' => $outgoing->order?->order_number,
                'destination' => $outgoing->destination,
                'released_at_formatted' => $outgoing->released_at?->translatedFormat('d M Y H:i') ?? '-',
            ]);

        return Inertia::render('Dc/Outgoing/Index', [
            'title' => 'Barang Keluar',
            'outgoingGoods' => $outgoingGoods,
            'search' => $search,
        ]);
    }

    public function create(): Response
    {
        $products = Product::query()
            ->whereHas('inventories', fn (Builder $query) => $query->where('quantity', '>', 0))
            ->with('inventories.warehouse')
            ->orderBy('name')
            ->get()
            ->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'total_stock' => (int) $product->inventories->sum('quantity'),
            ])->values()->all();

        $warehouses = Warehouse::query()
            ->active()
            ->orderBy('name')
            ->get()
            ->map(fn (Warehouse $warehouse): array => [
                'id' => $warehouse->id,
                'name' => $warehouse->name,
            ])->values()->all();

        return Inertia::render('Dc/Outgoing/Create', [
            'title' => 'Rilis Barang Keluar',
            'products' => $products,
            'warehouses' => $warehouses,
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
