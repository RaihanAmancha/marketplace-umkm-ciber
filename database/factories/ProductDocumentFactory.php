<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ProductDocumentType;
use App\Models\Product;
use App\Models\ProductDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductDocument>
 */
class ProductDocumentFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(ProductDocumentType::cases());

        return [
            'product_id' => Product::factory(),
            'type' => $type,
            'name' => $type->label(),
            'file_path' => 'product-documents/'.fake()->uuid().'.pdf',
            'mime_type' => 'application/pdf',
            'size' => fake()->numberBetween(50_000, 2_000_000),
        ];
    }
}
