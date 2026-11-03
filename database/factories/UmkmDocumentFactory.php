<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DocumentStatus;
use App\Enums\UmkmDocumentType;
use App\Models\UmkmDocument;
use App\Models\UmkmProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UmkmDocument>
 */
class UmkmDocumentFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(UmkmDocumentType::cases());

        return [
            'umkm_profile_id' => UmkmProfile::factory(),
            'type' => $type,
            'name' => $type->label(),
            'file_path' => 'umkm-documents/'.fake()->uuid().'.pdf',
            'mime_type' => 'application/pdf',
            'size' => fake()->numberBetween(50_000, 2_000_000),
            'status' => DocumentStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => DocumentStatus::Approved,
            'verified_at' => now(),
        ]);
    }
}
