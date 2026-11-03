<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\RevenueStatus;
use App\Models\Order;
use App\Models\Revenue;
use App\Models\UmkmProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Revenue>
 */
class RevenueFactory extends Factory
{
    public function definition(): array
    {
        $gross = fake()->numberBetween(20, 500) * 1000;
        $fee = (int) round($gross * 0.05);

        return [
            'order_id' => Order::factory()->processing(),
            'umkm_profile_id' => UmkmProfile::factory()->approved(),
            'gross_amount' => $gross,
            'platform_fee' => $fee,
            'net_amount' => $gross - $fee,
            'status' => RevenueStatus::Pending,
        ];
    }
}
