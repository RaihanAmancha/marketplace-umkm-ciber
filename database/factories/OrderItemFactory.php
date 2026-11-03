<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        $price = fake()->numberBetween(5, 100) * 1000;
        $quantity = fake()->numberBetween(1, 5);

        return [
            'order_id' => Order::factory(),
            'product_id' => Product::factory()->published(),
            'umkm_profile_id' => static function (array $attributes): int {
                return Product::query()->findOrFail($attributes['product_id'])->umkm_profile_id;
            },
            'product_name' => fake()->words(3, true),
            'product_sku' => 'SKU-'.fake()->unique()->bothify('########'),
            'price' => $price,
            'quantity' => $quantity,
            'weight' => fake()->numberBetween(100, 2000),
            'subtotal' => $price * $quantity,
        ];
    }
}
