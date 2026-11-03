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
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(
        private readonly InventoryRepositoryInterface $inventories,
        private readonly InventoryService $inventoryService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Inventory::class);

        return view('dc.inventories.index', [
            'inventories' => $this->inventories->paginateByFilters(
                search: $request->string('q')->toString() ?: null,
                warehouseId: $request->integer('warehouse') ?: null,
                lowStockOnly: $request->boolean('low_stock'),
            ),
            'warehouses' => Warehouse::query()->active()->orderBy('name')->get(),
            'search' => $request->string('q')->toString(),
        ]);
    }

    public function adjustForm(Inventory $inventory): View
    {
        $this->authorize('adjust', $inventory);

        $inventory->load(['product', 'warehouse', 'stockMovements' => fn ($query) => $query->latest()->limit(10)]);

        return view('dc.inventories.adjust', ['inventory' => $inventory]);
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
