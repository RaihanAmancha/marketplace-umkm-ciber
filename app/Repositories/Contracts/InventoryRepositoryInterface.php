<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Inventory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends RepositoryInterface<Inventory>
 */
interface InventoryRepositoryInterface extends RepositoryInterface
{
    public function findForProductInWarehouse(int $productId, int $warehouseId): ?Inventory;

    public function firstOrCreateForProduct(int $productId, int $warehouseId): Inventory;

    /**
     * @return LengthAwarePaginator<int, Inventory>
     */
    public function paginateByFilters(?string $search = null, ?int $warehouseId = null, bool $lowStockOnly = false, int $perPage = 15): LengthAwarePaginator;

    /**
     * @return Collection<int, Inventory>
     */
    public function lowStock(int $limit = 10): Collection;

    public function totalQuantity(): int;
}
