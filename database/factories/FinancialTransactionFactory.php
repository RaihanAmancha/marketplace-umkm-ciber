<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\FinancialTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<FinancialTransaction>
 */
class FinancialTransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaction_number' => 'TRX-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'type' => TransactionType::Income,
            'category' => 'sales',
            'amount' => fake()->numberBetween(20, 500) * 1000,
            'description' => fake()->sentence(),
            'transaction_date' => now()->toDateString(),
        ];
    }
}
