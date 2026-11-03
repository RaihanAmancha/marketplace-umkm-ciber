<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Enums\UmkmStatus;
use App\Models\UmkmProfile;
use App\Repositories\Contracts\UmkmProfileRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends BaseRepository<UmkmProfile>
 */
class UmkmProfileRepository extends BaseRepository implements UmkmProfileRepositoryInterface
{
    public function __construct(UmkmProfile $model)
    {
        parent::__construct($model);
    }

    public function paginateByFilters(?string $search = null, ?UmkmStatus $status = null, int $perPage = 15): LengthAwarePaginator
    {
        return $this->query()
            ->with(['user', 'approver'])
            ->withCount('products')
            ->when($search, function (Builder $query, string $search): void {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->where(function (Builder $inner) use ($like): void {
                    $inner->where('business_name', 'like', $like)
                        ->orWhere('nib_number', 'like', $like)
                        ->orWhereHas('user', fn (Builder $q) => $q->where('name', 'like', $like));
                });
            })
            ->when($status, fn (Builder $query, UmkmStatus $status) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function countByStatus(UmkmStatus $status): int
    {
        return $this->query()->where('status', $status)->count();
    }
}
