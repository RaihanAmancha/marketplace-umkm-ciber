<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dc;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dc\StoreIncomingGoodRequest;
use App\Models\IncomingGood;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\InventoryService;
use App\Services\ProductVerificationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IncomingGoodController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
        private readonly ProductVerificationService $verificationService,
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        return view('dc.incoming.index', [
            'incomingGoods' => IncomingGood::query()
                ->with(['product', 'umkmProfile', 'warehouse', 'receiver'])
                ->when($search, function (Builder $query, string $search): void {
                    $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                    $query->where(function (Builder $inner) use ($like): void {
                        $inner->where('code', 'like', $like)
                            ->orWhereHas('product', fn (Builder $q) => $q->where('name', 'like', $like));
                    });
                })
                ->latest('received_at')
                ->paginate(15)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $awaitingProducts = Product::query()
            ->where('status', ProductStatus::WaitingDelivery)
            ->with(['umkmProfile', 'category'])
            ->orderBy('name')
            ->get();

        $preselected = null;

        if ($request->filled('product')) {
            $preselected = $awaitingProducts->firstWhere('uuid', $request->string('product')->toString());
        }

        return view('dc.incoming.create', [
            'products' => $awaitingProducts,
            'warehouses' => Warehouse::query()->active()->orderBy('name')->get(),
            'preselected' => $preselected,
        ]);
    }

    public function store(StoreIncomingGoodRequest $request): RedirectResponse
    {
        $product = Product::query()->findOrFail($request->validated('product_id'));
        $warehouse = Warehouse::query()->findOrFail($request->validated('warehouse_id'));

        $this->authorize('receive', $product);

        $incoming = $this->inventoryService->receiveIncoming(
            product: $product,
            warehouse: $warehouse,
            quantity: (int) $request->validated('quantity'),
            receiver: $request->user(),
            conditionNotes: $request->validated('condition_notes'),
        );

        $this->verificationService->markReceived(
            product: $product,
            actor: $request->user(),
            notes: 'Diterima di '.$warehouse->name.' ('.$incoming->code.').',
        );

        return redirect()
            ->route('dc.incoming.index')
            ->with('success', 'Barang masuk '.$incoming->code.' berhasil dicatat. Produk siap dipublikasikan oleh admin.');
    }
}
