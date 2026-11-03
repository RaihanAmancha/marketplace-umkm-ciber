<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Enums\TransactionType;
use App\Models\FinancialTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * @extends RepositoryInterface<FinancialTransaction>
 */
interface FinancialTransactionRepositoryInterface extends RepositoryInterface
{
    /**
     * @return LengthAwarePaginator<int, FinancialTransaction>
     */
    public function paginateByFilters(
        ?TransactionType $type = null,
        ?Carbon $from = null,
        ?Carbon $until = null,
        int $perPage = 15
    ): LengthAwarePaginator;

    public function sumByType(TransactionType $type, ?Carbon $from = null, ?Carbon $until = null): float;

    /**
     * Daily income totals for the given period (for dashboard charts).
     *
     * @return Collection<int, object{date: string, total: string}>
     */
    public function dailyIncomeTotals(Carbon $from, Carbon $until): Collection;
}
