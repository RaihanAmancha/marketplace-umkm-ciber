<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __construct(private readonly ProductRepositoryInterface $products) {}

    public function index(): Response
    {
        return Inertia::render('Shop/Home', [
            'title' => 'Beranda',
            'featuredProducts' => $this->products->featured(8)
                ->map(fn ($product): array => $this->serializeProduct($product))
                ->values()
                ->all(),
            'latestProducts' => $this->products->latestPublished(8)
                ->map(fn ($product): array => $this->serializeProduct($product))
                ->values()
                ->all(),
            'categories' => Category::query()
                ->active()
                ->whereNull('parent_id')
                ->ordered()
                ->withCount('products')
                ->get()
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'icon' => $category->icon ?? 'squares-2x2',
                    'products_count' => (int) $category->products_count,
                ])
                ->values()
                ->all(),
        ]);
    }
}
