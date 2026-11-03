<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CartService
{
    public function getOrCreateCart(User $user): Cart
    {
        return Cart::query()->firstOrCreate(['user_id' => $user->id]);
    }

    public function addItem(User $user, Product $product, int $quantity = 1): CartItem
    {
        if (! $product->isPublished()) {
            throw new InvalidArgumentException('Produk ini tidak tersedia di marketplace.');
        }

        return DB::transaction(function () use ($user, $product, $quantity): CartItem {
            $cart = $this->getOrCreateCart($user);

            $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
            $newQuantity = ($item->exists ? $item->quantity : 0) + $quantity;

            if ($newQuantity > $product->stock) {
                throw new InvalidArgumentException(
                    'Stok tidak mencukupi. Tersisa '.$product->stock.' '.$product->unit.'.'
                );
            }

            $item->quantity = $newQuantity;
            $item->save();

            return $item;
        });
    }

    public function updateQuantity(CartItem $item, int $quantity): CartItem
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah minimal 1.');
        }

        if ($quantity > $item->product->stock) {
            throw new InvalidArgumentException(
                'Stok tidak mencukupi. Tersisa '.$item->product->stock.' '.$item->product->unit.'.'
            );
        }

        $item->forceFill(['quantity' => $quantity])->save();

        return $item;
    }

    public function removeItem(CartItem $item): void
    {
        $item->delete();
    }

    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
    }
}
