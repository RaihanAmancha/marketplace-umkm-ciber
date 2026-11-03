<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\CheckoutRequest;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
    ) {}

    public function show(Request $request): View|RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $cart->load('items.product.primaryImage', 'items.product.umkmProfile');

        if ($cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('warning', 'Keranjang belanja Anda masih kosong.');
        }

        return view('shop.checkout', ['cart' => $cart]);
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
