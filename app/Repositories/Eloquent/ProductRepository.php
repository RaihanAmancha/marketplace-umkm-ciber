<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Enums\ProductStatus;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepository<Product>
 */
class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->query()->where('slug', $slug)->first();
    }

    public function paginateCatalog(
        ?string $search = null,
        ?int $categoryId = null,
        ?string $sort = null,
        int $perPage = 12
    ): LengthAwarePaginator {
        return $this->query()
            ->published()
            ->with(['primaryImage', 'images', 'category', 'umkmProfile'])
            ->when($search, fn (Builder $query, string $search) => $query->search($search))
            ->when($categoryId, fn (Builder $query, int $categoryId) => $query->where('category_id', $categoryId))
            ->when($sort === 'price_asc', fn (Builder $query) => $query->orderBy('price'))
            ->when($sort === 'price_desc', fn (Builder $query) => $query->orderByDesc('price'))
            ->when($sort === 'popular', fn (Builder $query) => $query->orderByDesc('views_count'))
            ->when(
                ! in_array($sort, ['price_asc', 'price_desc', 'popular'], true),
                fn (Builder $query) => $query->orderByDesc('published_at')
            )
            ->paginate($perPage)
            ->withQueryString();
    }

    public function paginateByFilters(
        ?string $search = null,
        ?ProductStatus $status = null,
        ?int $umkmProfileId = null,
        int $perPage = 15
    ): LengthAwarePaginator {
        return $this->query()
            ->with(['category', 'umkmProfile', 'primaryImage'])
            ->when($search, fn (Builder $query, string $search) => $query->search($search))
            ->when($status, fn (Builder $query, ProductStatus $status) => $query->where('status', $status))
            ->when($umkmProfileId, fn (Builder $query, int $id) => $query->where('umkm_profile_id', $id))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function featured(int $limit = 8): Collection
    {
        return $this->query()
            ->published()
            ->where('is_featured', true)
            ->with(['primaryImage', 'images', 'category', 'umkmProfile'])
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    public function latestPublished(int $limit = 8): Collection
    {
        return $this->query()
            ->published()
            ->with(['primaryImage', 'images', 'category', 'umkmProfile'])
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    public function countByStatus(ProductStatus $status): int
    {
        return $this->query()->where('status', $status)->count();
    }
}
