<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        return view('shop.wishlist', [
            'wishlists' => Wishlist::query()
                ->where('user_id', $request->user()->id)
                ->with(['product.primaryImage', 'product.images', 'product.category', 'product.umkmProfile'])
                ->latest()
                ->paginate(12),
        ]);
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->isPublished(), 404);

        $existing = Wishlist::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing !== null) {
            $existing->delete();

            return back()->with('success', '"'.$product->name.'" dihapus dari wishlist.');
        }

        Wishlist::query()->create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        return back()->with('success', '"'.$product->name.'" ditambahkan ke wishlist.');
    }
}
