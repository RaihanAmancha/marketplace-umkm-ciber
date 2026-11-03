<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

/**
 * @extends RepositoryInterface<Order>
 */
interface OrderRepositoryInterface extends RepositoryInterface
{
    public function findByOrderNumber(string $orderNumber): ?Order;

    /**
     * @return LengthAwarePaginator<int, Order>
     */
    public function paginateForUser(int $userId, ?OrderStatus $status = null, int $perPage = 10): LengthAwarePaginator;

    /**
     * @return LengthAwarePaginator<int, Order>
     */
    public function paginateByFilters(?string $search = null, ?OrderStatus $status = null, int $perPage = 15): LengthAwarePaginator;

    public function countByStatus(OrderStatus $status): int;

    public function sumRevenueBetween(Carbon $from, Carbon $until): float;
}
