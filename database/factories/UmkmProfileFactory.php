<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\UmkmStatus;
use App\Models\UmkmProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<UmkmProfile>
 */
class UmkmProfileFactory extends Factory
{
    public function definition(): array
    {
        $businessName = fake()->unique()->company();

        return [
            'user_id' => User::factory()->umkmMember(),
            'business_name' => $businessName,
            'slug' => Str::slug($businessName).'-'.Str::lower(Str::random(5)),
            'business_type' => fake()->randomElement(['Kuliner', 'Fashion', 'Kerajinan', 'Agribisnis', 'Jasa']),
            'description' => fake()->paragraph(),
            'address' => fake()->streetAddress(),
            'city' => 'Depok',
            'province' => 'Jawa Barat',
            'postal_code' => fake()->postcode(),
            'phone' => fake()->numerify('08##########'),
            'email' => fake()->unique()->companyEmail(),
            'nib_number' => fake()->numerify('##############'),
            'status' => UmkmStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => UmkmStatus::Approved,
            'approved_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => UmkmStatus::Rejected,
            'approval_notes' => fake()->sentence(),
        ]);
    }
}
