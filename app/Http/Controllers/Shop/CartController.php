<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function index(Request $request): Response
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $cart->load('items.product.primaryImage', 'items.product.umkmProfile', 'items.product.category');

        return Inertia::render('Shop/Cart', [
            'title' => 'Keranjang Belanja',
            'cart' => [
                'total_quantity' => $cart->totalQuantity(),
                'subtotal' => $cart->subtotal(),
                'items' => $cart->items->map(fn (CartItem $item): array => [
                    'id' => $item->id,
                    'quantity' => (int) $item->quantity,
                    'subtotal' => (float) $item->subtotal(),
                    'product' => $this->serializeProduct($item->product),
                ])->values()->all(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ], [], ['product_id' => 'produk', 'quantity' => 'jumlah']);

        $product = Product::query()->findOrFail($validated['product_id']);

        try {
            $this->cartService->addItem(
                user: $request->user(),
                product: $product,
                quantity: (int) ($validated['quantity'] ?? 1),
            );
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['cart' => $exception->getMessage()]);
        }

        return back()->with('success', '"'.$product->name.'" ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_if($cartItem->cart->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ], [], ['quantity' => 'jumlah']);

        try {
            $this->cartService->updateQuantity($cartItem, (int) $validated['quantity']);
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['cart' => $exception->getMessage()]);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_if($cartItem->cart->user_id !== $request->user()->id, 403);

        $this->cartService->removeItem($cartItem);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
