<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Inventory;
use App\Repositories\Contracts\InventoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepository<Inventory>
 */
class InventoryRepository extends BaseRepository implements InventoryRepositoryInterface
{
    public function __construct(Inventory $model)
    {
        parent::__construct($model);
    }

    public function findForProductInWarehouse(int $productId, int $warehouseId): ?Inventory
    {
        return $this->query()
            ->where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();
    }

    public function firstOrCreateForProduct(int $productId, int $warehouseId): Inventory
    {
        return $this->query()->firstOrCreate(
            ['product_id' => $productId, 'warehouse_id' => $warehouseId],
            ['quantity' => 0, 'safety_stock' => 0]
        );
    }

    public function paginateByFilters(?string $search = null, ?int $warehouseId = null, bool $lowStockOnly = false, int $perPage = 15): LengthAwarePaginator
    {
        return $this->query()
            ->with(['product.umkmProfile', 'product.category', 'warehouse'])
            ->when($search, function (Builder $query, string $search): void {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->whereHas('product', function (Builder $inner) use ($like): void {
                    $inner->where('name', 'like', $like)->orWhere('sku', 'like', $like);
                });
            })
            ->when($warehouseId, fn (Builder $query, int $warehouseId) => $query->where('warehouse_id', $warehouseId))
            ->when($lowStockOnly, fn (Builder $query) => $query->belowSafetyStock())
            ->latest('updated_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function lowStock(int $limit = 10): Collection
    {
        return $this->query()
            ->belowSafetyStock()
            ->with(['product', 'warehouse'])
            ->orderBy('quantity')
            ->limit($limit)
            ->get();
    }

    public function totalQuantity(): int
    {
        return (int) $this->query()->sum('quantity');
    }
}
