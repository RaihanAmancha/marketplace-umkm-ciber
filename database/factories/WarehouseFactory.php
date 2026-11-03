<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Warehouse>
 */
class WarehouseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'WH-'.Str::upper(Str::random(6)),
            'name' => 'Gudang '.fake()->city(),
            'address' => fake()->address(),
            'phone' => fake()->numerify('021#######'),
            'is_active' => true,
        ];
    }
}
