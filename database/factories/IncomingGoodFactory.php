<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\IncomingGood;
use App\Models\Product;
use App\Models\UmkmProfile;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<IncomingGood>
 */
class IncomingGoodFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'IG-'.now()->format('Ymd').'-'.Str::upper(Str::random(5)),
            'product_id' => Product::factory(),
            'umkm_profile_id' => UmkmProfile::factory()->approved(),
            'warehouse_id' => Warehouse::factory(),
            'quantity' => fake()->numberBetween(5, 50),
            'condition_notes' => fake()->sentence(),
            'received_by' => User::factory()->dcOfficer(),
            'received_at' => now(),
        ];
    }
}
