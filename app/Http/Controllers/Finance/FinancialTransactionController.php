<?php

declare(strict_types=1);

namespace App\Http\Controllers\Finance;

use App\Enums\TransactionType;
use App\Http\Controllers\Controller;
use App\Repositories\Contracts\FinancialTransactionRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class FinancialTransactionController extends Controller
{
    public function __construct(
        private readonly FinancialTransactionRepositoryInterface $transactions,
    ) {}

    public function index(Request $request): View
    {
        $type = TransactionType::tryFrom($request->string('type')->toString());
        $from = $this->parseDate($request->string('dari')->toString());
        $until = $this->parseDate($request->string('sampai')->toString());

        return view('finance.transactions.index', [
            'transactions' => $this->transactions->paginateByFilters(
                type: $type,
                from: $from,
                until: $until,
            ),
            'totalIncome' => $this->transactions->sumByType(TransactionType::Income, $from, $until),
            'totalExpense' => $this->transactions->sumByType(TransactionType::Expense, $from, $until),
            'types' => TransactionType::cases(),
            'activeType' => $type,
            'from' => $from?->toDateString(),
            'until' => $until?->toDateString(),
        ]);
    }

    private function parseDate(string $value): ?Carbon
    {
        if ($value === '') {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}
