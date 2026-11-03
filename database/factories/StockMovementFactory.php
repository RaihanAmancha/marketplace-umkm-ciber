<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\StockMovementType;
use App\Models\Inventory;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 20);
        $before = fake()->numberBetween(0, 50);

        return [
            'inventory_id' => Inventory::factory(),
            'type' => StockMovementType::In,
            'quantity' => $quantity,
            'quantity_before' => $before,
            'quantity_after' => $before + $quantity,
            'reason' => fake()->sentence(),
            'created_by' => User::factory()->dcOfficer(),
        ];
    }
}
