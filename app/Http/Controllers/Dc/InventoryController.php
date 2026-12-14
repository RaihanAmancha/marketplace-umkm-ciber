<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dc;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dc\AdjustInventoryRequest;
use App\Models\Inventory;
use App\Models\Warehouse;
use App\Repositories\Contracts\InventoryRepositoryInterface;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InventoryController extends Controller
{
    public function __construct(
        private readonly InventoryRepositoryInterface $inventories,
        private readonly InventoryService $inventoryService,
    ) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Inventory::class);

        $search = $request->string('q')->toString();
        $warehouseId = $request->integer('warehouse') ?: null;
        $lowStock = $request->boolean('low_stock');

        $inventories = $this->inventories->paginateByFilters(
            search: $search !== '' ? $search : null,
            warehouseId: $warehouseId,
            lowStockOnly: $lowStock,
        )->through(fn (Inventory $inventory): array => [
            'id' => $inventory->id,
            'product_name' => $inventory->product?->name ?? '-',
            'product_sku' => $inventory->product?->sku,
            'umkm_name' => $inventory->product?->umkmProfile?->business_name ?? '-',
            'warehouse_name' => $inventory->warehouse?->name ?? '-',
            'rack_location' => $inventory->rack_location,
            'quantity' => (int) $inventory->quantity,
            'safety_stock' => (int) $inventory->safety_stock,
            'is_below_safety_stock' => $inventory->isBelowSafetyStock(),
        ]);

        return Inertia::render('Dc/Inventories/Index', [
            'title' => 'Inventori Gudang',
            'inventories' => $inventories,
            'warehouses' => Warehouse::query()
                ->active()
                ->orderBy('name')
                ->get()
                ->map(fn (Warehouse $warehouse): array => [
                    'id' => $warehouse->id,
                    'name' => $warehouse->name,
                ])->values()->all(),
            'filters' => [
                'q' => $search,
                'warehouse' => $warehouseId ? (string) $warehouseId : '',
                'low_stock' => $lowStock,
            ],
        ]);
    }

    public function adjustForm(Inventory $inventory): Response
    {
        $this->authorize('adjust', $inventory);

        $inventory->load(['product', 'warehouse', 'stockMovements' => fn ($query) => $query->latest()->limit(10)]);

        return Inertia::render('Dc/Inventories/Adjust', [
            'title' => 'Penyesuaian Stok',
            'inventory' => [
                'id' => $inventory->id,
                'product_name' => $inventory->product?->name ?? '-',
                'warehouse_name' => $inventory->warehouse?->name ?? '-',
                'quantity' => (int) $inventory->quantity,
                'safety_stock' => (int) $inventory->safety_stock,
                'rack_location' => $inventory->rack_location,
                'stock_movements' => $inventory->stockMovements->map(fn ($movement): array => [
                    'id' => $movement->id,
                    'type' => [
                        'value' => $movement->type->value,
                        'label' => $movement->type->label(),
                        'color' => $movement->type->color(),
                    ],
                    'created_at_formatted' => $movement->created_at?->translatedFormat('d M Y H:i') ?? '-',
                    'reason' => $movement->reason,
                    'quantity' => (int) $movement->quantity,
                    'quantity_before' => (int) $movement->quantity_before,
                    'quantity_after' => (int) $movement->quantity_after,
                ])->values()->all(),
            ],
        ]);
    }

    public function adjust(AdjustInventoryRequest $request, Inventory $inventory): RedirectResponse
    {
        $validated = $request->validated();

        $inventory->fill([
            'safety_stock' => $validated['safety_stock'] ?? $inventory->safety_stock,
            'rack_location' => $validated['rack_location'] ?? $inventory->rack_location,
        ])->save();

        if ((int) $validated['quantity'] !== $inventory->quantity) {
            $this->inventoryService->adjustStock(
                inventory: $inventory,
                newQuantity: (int) $validated['quantity'],
                reason: $validated['reason'],
                actor: $request->user(),
            );
        }

        return redirect()
            ->route('dc.inventories.index')
            ->with('success', 'Stok '.$inventory->product->name.' berhasil disesuaikan.');
    }
}
