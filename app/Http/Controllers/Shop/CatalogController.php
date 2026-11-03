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
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(private readonly ProductRepositoryInterface $products) {}

    public function index(Request $request): View
    {
        // Katalog publik hanya menampilkan produk terbit, jadi hitungannya
        // harus ikut disaring agar angka pada filter kategori tidak menyesatkan.
        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount(['products' => fn ($query) => $query->published()])
            ->get();
        $activeCategory = $categories->firstWhere('slug', $request->string('kategori')->toString());

        return view('shop.catalog', [
            'products' => $this->products->paginateCatalog(
                search: $request->string('q')->toString() ?: null,
                categoryId: $activeCategory?->id,
                sort: $request->string('urutkan')->toString() ?: null,
            ),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'search' => $request->string('q')->toString(),
            'sort' => $request->string('urutkan')->toString(),
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        abort_unless($product->isPublished(), 404);

        $product->load(['images', 'category', 'umkmProfile', 'documents']);
        $product->increment('views_count');

        $inWishlist = $request->user() !== null
            && Wishlist::query()
                ->where('user_id', $request->user()->id)
                ->where('product_id', $product->id)
                ->exists();

        return view('shop.product', [
            'product' => $product,
            'inWishlist' => $inWishlist,
            'relatedProducts' => $this->products->query()
                ->published()
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)
                ->with(['primaryImage', 'images', 'umkmProfile'])
                ->limit(4)
                ->get(),
        ]);
    }

    public function category(Request $request, Category $category): RedirectResponse
    {
        abort_unless($category->is_active, 404);

        return redirect()->route('shop.catalog', ['kategori' => $category->slug]);
    }
}
