<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * @extends RepositoryInterface<Payment>
 */
interface PaymentRepositoryInterface extends RepositoryInterface
{
    /**
     * @return LengthAwarePaginator<int, Payment>
     */
    public function paginateByFilters(?string $search = null, ?PaymentStatus $status = null, int $perPage = 15): LengthAwarePaginator;

    public function countByStatus(PaymentStatus $status): int;
}
