<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\OutgoingGood;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<OutgoingGood>
 */
class OutgoingGoodFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'OG-'.now()->format('Ymd').'-'.Str::upper(Str::random(5)),
            'product_id' => Product::factory(),
            'warehouse_id' => Warehouse::factory(),
            'order_id' => null,
            'quantity' => fake()->numberBetween(1, 20),
            'destination' => fake()->address(),
            'notes' => fake()->sentence(),
            'released_by' => User::factory()->dcOfficer(),
            'released_at' => now(),
        ];
    }
}
