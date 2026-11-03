<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Enums\UmkmStatus;
use App\Models\UmkmProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * @extends RepositoryInterface<UmkmProfile>
 */
interface UmkmProfileRepositoryInterface extends RepositoryInterface
{
    /**
     * @return LengthAwarePaginator<int, UmkmProfile>
     */
    public function paginateByFilters(?string $search = null, ?UmkmStatus $status = null, int $perPage = 15): LengthAwarePaginator;

    public function countByStatus(UmkmStatus $status): int;
}
