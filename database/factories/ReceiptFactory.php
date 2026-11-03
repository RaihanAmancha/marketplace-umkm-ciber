<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Receipt;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Receipt>
 */
class ReceiptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'receipt_number' => 'RCP-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'payment_id' => Payment::factory()->verified(),
            'order_id' => static function (array $attributes): int {
                return Payment::query()->findOrFail($attributes['payment_id'])->order_id;
            },
            'amount' => static function (array $attributes): float {
                return (float) Payment::query()->findOrFail($attributes['payment_id'])->amount;
            },
            'issued_at' => now(),
        ];
    }
}
