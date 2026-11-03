<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Enums\UserRole;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends BaseRepository<User>
 */
class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->query()->where('email', $email)->first();
    }

    public function paginateByFilters(?string $search = null, ?UserRole $role = null, int $perPage = 15): LengthAwarePaginator
    {
        return $this->query()
            ->with('role')
            ->when($search, function (Builder $query, string $search): void {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->where(function (Builder $inner) use ($like): void {
                    $inner->where('name', 'like', $like)->orWhere('email', 'like', $like);
                });
            })
            ->when($role, function (Builder $query, UserRole $role): void {
                $query->whereHas('role', fn (Builder $q) => $q->where('slug', $role->value));
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function countByRole(UserRole $role): int
    {
        return $this->query()
            ->whereHas('role', fn (Builder $q) => $q->where('slug', $role->value))
            ->count();
    }
}
