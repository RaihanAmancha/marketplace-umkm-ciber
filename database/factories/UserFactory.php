<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'role_id' => static fn (): int => self::roleId(UserRole::Customer),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }

    public function role(UserRole $role): static
    {
        return $this->state(fn (array $attributes): array => [
            'role_id' => self::roleId($role),
        ]);
    }

    public function superAdmin(): static
    {
        return $this->role(UserRole::SuperAdmin);
    }

    public function chairman(): static
    {
        return $this->role(UserRole::Chairman);
    }

    public function finance(): static
    {
        return $this->role(UserRole::Finance);
    }

    public function dcOfficer(): static
    {
        return $this->role(UserRole::DcOfficer);
    }

    public function websiteAdmin(): static
    {
        return $this->role(UserRole::WebsiteAdmin);
    }

    public function umkmMember(): static
    {
        return $this->role(UserRole::UmkmMember);
    }

    public function customer(): static
    {
        return $this->role(UserRole::Customer);
    }

    /**
     * Resolve (or create) the role row for the given enum case.
     */
    protected static function roleId(UserRole $role): int
    {
        return Role::query()->firstOrCreate(
            ['slug' => $role->value],
            ['name' => $role->label()]
        )->id;
    }
}
