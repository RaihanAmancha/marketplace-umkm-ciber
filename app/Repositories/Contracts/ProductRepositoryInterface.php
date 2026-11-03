<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends RepositoryInterface<Product>
 */
interface ProductRepositoryInterface extends RepositoryInterface
{
    public function findBySlug(string $slug): ?Product;

    /**
     * Paginate the public marketplace catalogue.
     *
     * @return LengthAwarePaginator<int, Product>
     */
    public function paginateCatalog(
        ?string $search = null,
        ?int $categoryId = null,
        ?string $sort = null,
        int $perPage = 12
    ): LengthAwarePaginator;

    /**
     * @return LengthAwarePaginator<int, Product>
     */
    public function paginateByFilters(
        ?string $search = null,
        ?ProductStatus $status = null,
        ?int $umkmProfileId = null,
        int $perPage = 15
    ): LengthAwarePaginator;

    /**
     * @return Collection<int, Product>
     */
    public function featured(int $limit = 8): Collection;

    /**
     * @return Collection<int, Product>
     */
    public function latestPublished(int $limit = 8): Collection;

    public function countByStatus(ProductStatus $status): int;
}
