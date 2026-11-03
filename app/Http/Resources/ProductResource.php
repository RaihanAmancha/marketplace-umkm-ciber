<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class ProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'description' => $this->description,
            'price' => (float) $this->price,
            'compare_at_price' => $this->compare_at_price !== null ? (float) $this->compare_at_price : null,
            'stock' => $this->stock,
            'weight' => (float) $this->weight,
            'unit' => $this->unit,
            'is_featured' => $this->is_featured,
            'published_at' => $this->published_at?->toIso8601String(),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'umkm' => $this->whenLoaded('umkmProfile', fn (): array => [
                'uuid' => $this->umkmProfile->uuid,
                'business_name' => $this->umkmProfile->business_name,
                'slug' => $this->umkmProfile->slug,
                'city' => $this->umkmProfile->city,
            ]),
            'images' => $this->whenLoaded(
                'images',
                fn () => $this->images->map(static fn (ProductImage $image): array => [
                    'url' => $image->url(),
                    'is_primary' => $image->is_primary,
                ])
            ),
        ];
    }
}
