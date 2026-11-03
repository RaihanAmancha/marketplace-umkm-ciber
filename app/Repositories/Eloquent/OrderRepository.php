<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * @extends BaseRepository<Order>
 */
class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    public function findByOrderNumber(string $orderNumber): ?Order
    {
        return $this->query()->where('order_number', $orderNumber)->first();
    }

    public function paginateForUser(int $userId, ?OrderStatus $status = null, int $perPage = 10): LengthAwarePaginator
    {
        return $this->query()
            ->where('user_id', $userId)
            ->with(['items.product.primaryImage', 'invoice', 'payments'])
            ->when($status, fn (Builder $query, OrderStatus $status) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function paginateByFilters(?string $search = null, ?OrderStatus $status = null, int $perPage = 15): LengthAwarePaginator
    {
        return $this->query()
            ->with(['user', 'items', 'invoice', 'payments'])
            ->when($search, function (Builder $query, string $search): void {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->where(function (Builder $inner) use ($like): void {
                    $inner->where('order_number', 'like', $like)
                        ->orWhere('recipient_name', 'like', $like)
                        ->orWhereHas('user', fn (Builder $q) => $q->where('name', 'like', $like));
                });
            })
            ->when($status, fn (Builder $query, OrderStatus $status) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function countByStatus(OrderStatus $status): int
    {
        return $this->query()->where('status', $status)->count();
    }

    public function sumRevenueBetween(Carbon $from, Carbon $until): float
    {
        return (float) $this->query()
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$from, $until])
            ->sum('total');
    }
}
