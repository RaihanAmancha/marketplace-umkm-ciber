<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * @extends RepositoryInterface<User>
 */
interface UserRepositoryInterface extends RepositoryInterface
{
    public function findByEmail(string $email): ?User;

    /**
     * @return LengthAwarePaginator<int, User>
     */
    public function paginateByFilters(?string $search = null, ?UserRole $role = null, int $perPage = 15): LengthAwarePaginator;

    public function countByRole(UserRole $role): int;
}
