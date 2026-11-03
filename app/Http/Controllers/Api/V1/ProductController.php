<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function __construct(private readonly ProductRepositoryInterface $products) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return ProductResource::collection(
            $this->products->paginateCatalog(
                search: $request->string('q')->toString() ?: null,
                categoryId: $request->integer('category_id') ?: null,
                sort: $request->string('sort')->toString() ?: null,
                perPage: min(50, max(1, $request->integer('per_page', 12))),
            )
        );
    }

    public function show(Product $product): ProductResource
    {
        abort_unless($product->isPublished(), 404);

        $product->load(['images', 'category', 'umkmProfile']);

        return new ProductResource($product);
    }
}
