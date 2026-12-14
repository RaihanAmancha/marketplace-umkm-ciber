<?php

declare(strict_types=1);

namespace App\Http\Controllers\Finance;

use App\Enums\TransactionType;
use App\Http\Controllers\Controller;
use App\Models\FinancialTransaction;
use App\Repositories\Contracts\FinancialTransactionRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class FinancialTransactionController extends Controller
{
    public function __construct(
        private readonly FinancialTransactionRepositoryInterface $transactions,
    ) {}

    public function index(Request $request): Response
    {
        $type = TransactionType::tryFrom($request->string('type')->toString());
        $from = $this->parseDate($request->string('dari')->toString());
        $until = $this->parseDate($request->string('sampai')->toString());

        $paginator = $this->transactions->paginateByFilters(
            type: $type,
            from: $from,
            until: $until,
        );

        return Inertia::render('Finance/Transactions/Index', [
            'title' => 'Transaksi Keuangan',
            'transactions' => $this->serializePaginator($paginator, fn (FinancialTransaction $transaction): array => [
                'id' => $transaction->id,
                'transaction_number' => $transaction->transaction_number,
                'transaction_date_formatted' => $transaction->transaction_date->translatedFormat('d M Y'),
                'type' => [
                    'value' => $transaction->type->value,
                    'label' => $transaction->type->label(),
                    'color' => $transaction->type->color(),
                ],
                'description' => $transaction->description,
                'amount' => (float) $transaction->amount,
            ]),
            'totalIncome' => (float) $this->transactions->sumByType(TransactionType::Income, $from, $until),
            'totalExpense' => (float) $this->transactions->sumByType(TransactionType::Expense, $from, $until),
            'types' => collect(TransactionType::cases())->map(fn (TransactionType $case): array => [
                'value' => $case->value,
                'label' => $case->label(),
            ])->values()->all(),
            'activeType' => $type?->value ?? '',
            'from' => $from?->toDateString() ?? '',
            'until' => $until?->toDateString() ?? '',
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
