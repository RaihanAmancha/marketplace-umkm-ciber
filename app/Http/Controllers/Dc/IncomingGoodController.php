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
use Inertia\Inertia;
use Inertia\Response;

class IncomingGoodController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
        private readonly ProductVerificationService $verificationService,
    ) {}

    public function index(Request $request): Response
    {
        $search = $request->string('q')->toString();

        $incomingGoods = IncomingGood::query()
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
            ->withQueryString()
            ->through(fn (IncomingGood $incoming): array => [
                'id' => $incoming->id,
                'code' => $incoming->code,
                'product_name' => $incoming->product?->name ?? '-',
                'umkm_name' => $incoming->umkmProfile?->business_name ?? '-',
                'warehouse_name' => $incoming->warehouse?->name ?? '-',
                'quantity' => (int) $incoming->quantity,
                'received_at_formatted' => $incoming->received_at?->translatedFormat('d M Y H:i') ?? '-',
                'receiver_name' => $incoming->receiver?->name ?? '-',
            ]);

        return Inertia::render('Dc/Incoming/Index', [
            'title' => 'Barang Masuk',
            'incomingGoods' => $incomingGoods,
            'search' => $search,
        ]);
    }

    public function create(Request $request): Response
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

        return Inertia::render('Dc/Incoming/Create', [
            'title' => 'Terima Barang Masuk',
            'products' => $awaitingProducts->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'umkm_name' => $product->umkmProfile?->business_name ?? '-',
            ])->values()->all(),
            'warehouses' => Warehouse::query()
                ->active()
                ->orderBy('name')
                ->get()
                ->map(fn (Warehouse $warehouse): array => [
                    'id' => $warehouse->id,
                    'name' => $warehouse->name,
                ])->values()->all(),
            'preselectedId' => $preselected?->id,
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
