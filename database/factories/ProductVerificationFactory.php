<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ProductStatus;
use App\Enums\VerificationAction;
use App\Models\Product;
use App\Models\ProductVerification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductVerification>
 */
class ProductVerificationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'actor_id' => User::factory()->websiteAdmin(),
            'action' => VerificationAction::Submitted,
            'status_from' => ProductStatus::Draft->value,
            'status_to' => ProductStatus::WaitingVerification->value,
            'notes' => fake()->sentence(),
        ];
    }
}
