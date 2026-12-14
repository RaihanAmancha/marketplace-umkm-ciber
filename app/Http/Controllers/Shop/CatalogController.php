<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    public function __construct(private readonly ProductRepositoryInterface $products) {}

    public function index(Request $request): Response
    {
        // Katalog publik hanya menampilkan produk terbit, jadi hitungannya
        // harus ikut disaring agar angka pada filter kategori tidak menyesatkan.
        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount(['products' => fn ($query) => $query->published()])
            ->get();

        $activeCategory = $categories->firstWhere('slug', $request->string('kategori')->toString());
        $search = $request->string('q')->toString();
        $sort = $request->string('urutkan')->toString();

        $paginator = $this->products->paginateCatalog(
            search: $search ?: null,
            categoryId: $activeCategory?->id,
            sort: $sort ?: null,
        );

        return Inertia::render('Shop/Catalog', [
            'title' => $activeCategory ? $activeCategory->name : 'Katalog Produk',
            'products' => $this->serializePaginator($paginator, fn (Product $product): array => $this->serializeProduct($product)),
            'categories' => $categories->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'products_count' => (int) $category->products_count,
            ])->values()->all(),
            'activeCategory' => $activeCategory ? [
                'id' => $activeCategory->id,
                'name' => $activeCategory->name,
                'slug' => $activeCategory->slug,
            ] : null,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function show(Request $request, Product $product): Response
    {
        abort_unless($product->isPublished(), 404);

        $product->load(['images', 'category', 'umkmProfile', 'documents']);
        $product->increment('views_count');

        $inWishlist = $request->user() !== null
            && Wishlist::query()
                ->where('user_id', $request->user()->id)
                ->where('product_id', $product->id)
                ->exists();

        return Inertia::render('Shop/Product', [
            'title' => $product->name,
            'product' => $this->serializeProduct($product, true),
            'inWishlist' => $inWishlist,
            'relatedProducts' => $this->products->query()
                ->published()
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)
                ->with(['primaryImage', 'images', 'category', 'umkmProfile'])
                ->limit(4)
                ->get()
                ->map(fn (Product $related): array => $this->serializeProduct($related))
                ->values()
                ->all(),
        ]);
    }

    public function category(Request $request, Category $category): RedirectResponse
    {
        abort_unless($category->is_active, 404);

        return redirect()->route('shop.catalog', ['kategori' => $category->slug]);
    }
}
