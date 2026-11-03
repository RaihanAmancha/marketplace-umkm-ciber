<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'payment_number' => 'PAY-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'invoice_id' => Invoice::factory(),
            'order_id' => static function (array $attributes): int {
                return Invoice::query()->findOrFail($attributes['invoice_id'])->order_id;
            },
            'user_id' => User::factory()->customer(),
            'method' => PaymentMethod::QrisStatic,
            'amount' => static function (array $attributes): float {
                return (float) Invoice::query()->findOrFail($attributes['invoice_id'])->amount;
            },
            'status' => PaymentStatus::Pending,
        ];
    }

    public function waitingVerification(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PaymentStatus::WaitingVerification,
            'proof_path' => 'payment-proofs/'.fake()->uuid().'.jpg',
            'proof_uploaded_at' => now(),
        ]);
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PaymentStatus::Verified,
            'proof_path' => 'payment-proofs/'.fake()->uuid().'.jpg',
            'proof_uploaded_at' => now()->subHour(),
            'verified_at' => now(),
        ]);
    }
}
