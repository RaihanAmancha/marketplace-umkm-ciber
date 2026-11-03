<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Enums\TransactionType;
use App\Models\FinancialTransaction;
use App\Repositories\Contracts\FinancialTransactionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * @extends BaseRepository<FinancialTransaction>
 */
class FinancialTransactionRepository extends BaseRepository implements FinancialTransactionRepositoryInterface
{
    public function __construct(FinancialTransaction $model)
    {
        parent::__construct($model);
    }

    public function paginateByFilters(
        ?TransactionType $type = null,
        ?Carbon $from = null,
        ?Carbon $until = null,
        int $perPage = 15
    ): LengthAwarePaginator {
        return $this->query()
            ->with(['payment', 'order'])
            ->when($type, fn (Builder $query, TransactionType $type) => $query->where('type', $type))
            ->when($from, fn (Builder $query, Carbon $from) => $query->whereDate('transaction_date', '>=', $from))
            ->when($until, fn (Builder $query, Carbon $until) => $query->whereDate('transaction_date', '<=', $until))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function sumByType(TransactionType $type, ?Carbon $from = null, ?Carbon $until = null): float
    {
        return (float) $this->query()
            ->where('type', $type)
            ->when($from, fn (Builder $query, Carbon $from) => $query->whereDate('transaction_date', '>=', $from))
            ->when($until, fn (Builder $query, Carbon $until) => $query->whereDate('transaction_date', '<=', $until))
            ->sum('amount');
    }

    public function dailyIncomeTotals(Carbon $from, Carbon $until): Collection
    {
        return $this->query()
            ->select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('SUM(amount) as total')
            )
            ->where('type', TransactionType::Income)
            ->whereDate('transaction_date', '>=', $from)
            ->whereDate('transaction_date', '<=', $until)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}
