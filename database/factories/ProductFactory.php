<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\UmkmProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(3, true));
        $price = fake()->numberBetween(5, 500) * 1000;

        return [
            'umkm_profile_id' => UmkmProfile::factory()->approved(),
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'sku' => 'SKU-'.Str::upper(Str::random(8)),
            'description' => fake()->paragraphs(2, true),
            'price' => $price,
            'compare_at_price' => fake()->boolean(30) ? (int) round($price * 1.2) : null,
            'stock' => 0,
            'weight' => fake()->numberBetween(100, 5000),
            'unit' => fake()->randomElement(['pcs', 'pack', 'box', 'kg']),
            'status' => ProductStatus::Draft,
            'is_featured' => false,
        ];
    }

    public function waitingVerification(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProductStatus::WaitingVerification,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProductStatus::Approved,
        ]);
    }

    public function waitingDelivery(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProductStatus::WaitingDelivery,
        ]);
    }

    public function receivedByDc(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProductStatus::ReceivedByDc,
        ]);
    }

    public function published(int $stock = 25): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProductStatus::Published,
            'stock' => $stock,
            'published_at' => now(),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => true,
        ]);
    }
}
