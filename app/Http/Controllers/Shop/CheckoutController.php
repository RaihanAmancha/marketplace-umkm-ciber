<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\CheckoutRequest;
use App\Models\CartItem;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
    ) {}

    public function show(Request $request): Response|RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $cart->load('items.product.primaryImage', 'items.product.umkmProfile', 'items.product.category');

        if ($cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('warning', 'Keranjang belanja Anda masih kosong.');
        }

        return Inertia::render('Shop/Checkout', [
            'title' => 'Checkout',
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

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->checkoutService->placeOrder($request->user(), $request->validated());
        } catch (InvalidArgumentException $exception) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['checkout' => $exception->getMessage()]);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan '.$order->order_number.' berhasil dibuat. Segera lakukan pembayaran.');
    }
}
