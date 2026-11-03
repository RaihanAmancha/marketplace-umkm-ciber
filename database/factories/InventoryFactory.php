<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inventory>
 */
class InventoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'warehouse_id' => Warehouse::factory(),
            'quantity' => fake()->numberBetween(10, 100),
            'safety_stock' => fake()->numberBetween(2, 10),
            'rack_location' => 'R'.fake()->numberBetween(1, 20).'-'.fake()->randomLetter(),
        ];
    }
}
