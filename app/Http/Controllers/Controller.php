<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

abstract class Controller
{
    use AuthorizesRequests;
    use ValidatesRequests;

    /**
     * @return array<string, mixed>
     */
    protected function serializeProduct(Product $product, bool $detailed = false): array
    {
        $data = [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'price' => (float) $product->price,
            'compare_at_price' => $product->compare_at_price !== null ? (float) $product->compare_at_price : null,
            'has_discount' => $product->hasDiscount(),
            'discount_percentage' => $product->discountPercentage(),
            'stock' => (int) $product->stock,
            'weight' => (float) $product->weight,
            'unit' => $product->unit,
            'is_featured' => (bool) $product->is_featured,
            'views_count' => (int) $product->views_count,
            'primary_image_url' => $product->primaryImageUrl(),
            'status' => [
                'value' => $product->status->value,
                'label' => $product->status->label(),
                'color' => $product->status->color(),
            ],
            'category' => $product->category ? [
                'id' => $product->category->id,
                'name' => $product->category->name,
                'slug' => $product->category->slug,
            ] : null,
            'umkm' => $product->umkmProfile ? [
                'id' => $product->umkmProfile->id,
                'business_name' => $product->umkmProfile->business_name,
                'city' => $product->umkmProfile->city,
                'province' => $product->umkmProfile->province,
            ] : null,
        ];

        if ($detailed) {
            $data['description'] = $product->description;
            $data['images'] = $product->images->map(fn ($image): array => [
                'id' => $image->id,
                'url' => $image->url(),
                'is_primary' => (bool) $image->is_primary,
            ])->values()->all();
            $data['documents'] = $product->documents->map(fn ($document): array => [
                'id' => $document->id,
                'type_label' => $document->type->label(),
            ])->values()->all();
        }

        return $data;
    }

    /**
     * @param  callable(mixed): array<string, mixed>  $mapper
     * @return array<string, mixed>
     */
    protected function serializePaginator(LengthAwarePaginator $paginator, callable $mapper): array
    {
        return [
            'data' => collect($paginator->items())->map($mapper)->values()->all(),
            'links' => $paginator->linkCollection()->toArray(),
            'total' => $paginator->total(),
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
        ];
    }
}
