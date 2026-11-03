<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Enums\OrderStatus;
use App\Events\OrderPlaced;
use App\Models\Cart;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CheckoutService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly PaymentService $paymentService,
        private readonly ReferenceNumberGenerator $referenceNumber,
    ) {}

    /**
     * Turn the user's cart into an order with its invoice and pending
     * payment. Stock is reserved (decremented) inside the same transaction;
     * cancellation or expiry gives it back.
     *
     * @param  array{shipping_method: string, recipient_name: string, recipient_phone: string, shipping_address?: string|null, notes?: string|null}  $data
     */
    public function placeOrder(User $user, array $data): Order
    {
        $cart = $this->cartService->getOrCreateCart($user);
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            throw new InvalidArgumentException('Keranjang belanja Anda kosong.');
        }

        $order = DB::transaction(function () use ($user, $cart, $data): Order {
            // Lock all products in a deterministic order to avoid deadlocks,
            // then validate availability while holding the lock.
            $products = Product::query()
                ->whereIn('id', $cart->items->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);

                if ($product === null || ! $product->isPublished()) {
                    throw new InvalidArgumentException(
                        'Produk "'.($product?->name ?? 'tidak dikenal').'" sudah tidak tersedia.'
                    );
                }

                if ($item->quantity > $product->stock) {
                    throw new InvalidArgumentException(
                        'Stok "'.$product->name.'" tersisa '.$product->stock.' '.$product->unit.'.'
                    );
                }
            }

            $subtotal = $cart->items->sum(
                fn ($item): float => (float) $products[$item->product_id]->price * $item->quantity
            );

            $order = Order::query()->create([
                'order_number' => $this->referenceNumber->generate('ORD', Order::class, 'order_number'),
                'user_id' => $user->id,
                'status' => OrderStatus::PendingPayment,
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                'total' => $subtotal,
                'shipping_method' => $data['shipping_method'],
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'shipping_address' => $data['shipping_method'] === 'delivery'
                    ? ($data['shipping_address'] ?? null)
                    : 'Diambil di Distribution Center CIBER Depok',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $product = $products[$item->product_id];

                $order->items()->create([
                    'product_id' => $product->id,
                    'umkm_profile_id' => $product->umkm_profile_id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'price' => $product->price,
                    'quantity' => $item->quantity,
                    'weight' => $product->weight,
                    'subtotal' => (float) $product->price * $item->quantity,
                ]);

                // Reserve sellable stock immediately.
                $product->decrement('stock', $item->quantity);
            }

            $invoice = Invoice::query()->create([
                'invoice_number' => $this->referenceNumber->generate('INV', Invoice::class, 'invoice_number'),
                'order_id' => $order->id,
                'amount' => $order->total,
                'status' => InvoiceStatus::Unpaid,
                'due_at' => now()->addHours((int) config('payment.invoice_ttl_hours', 24)),
            ]);

            $this->paymentService->initiateForInvoice($invoice);

            $this->cartService->clear($cart);

            return $order;
        });

        $order->load(['items', 'invoice', 'user']);

        event(new OrderPlaced($order));

        return $order;
    }
}
