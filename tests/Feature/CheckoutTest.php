<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AuditEvent;
use App\Enums\InvoiceStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->customer()->create();
        $this->product = Product::factory()->published(10)->create(['price' => 25000]);
    }

    public function test_customer_can_add_product_to_cart(): void
    {
        $this->actingAs($this->customer)
            ->post(route('cart.items.store'), [
                'product_id' => $this->product->id,
                'quantity' => 2,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);
    }

    public function test_cart_rejects_quantity_beyond_stock(): void
    {
        $this->actingAs($this->customer)
            ->post(route('cart.items.store'), [
                'product_id' => $this->product->id,
                'quantity' => 99,
            ])
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseMissing('cart_items', ['product_id' => $this->product->id]);
    }

    public function test_checkout_creates_order_invoice_and_pending_payment(): void
    {
        $this->actingAs($this->customer)->post(route('cart.items.store'), [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($this->customer)->post(route('checkout.store'), [
            'shipping_method' => 'pickup',
            'recipient_name' => 'Andi',
            'recipient_phone' => '081234567890',
            'notes' => 'Ambil sore.',
        ]);

        $order = Order::query()->where('user_id', $this->customer->id)->firstOrFail();

        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame(OrderStatus::PendingPayment, $order->status);
        $this->assertSame(50000.0, (float) $order->total);
        $this->assertCount(1, $order->items);
        $this->assertSame(2, $order->items->first()->quantity);

        // Invoice + payment are created automatically.
        $this->assertNotNull($order->invoice);
        $this->assertSame(InvoiceStatus::Unpaid, $order->invoice->status);
        $payment = $order->payments()->first();
        $this->assertNotNull($payment);
        $this->assertSame(PaymentStatus::Pending, $payment->status);
        $this->assertSame(PaymentMethod::QrisStatic, $payment->method);

        // Stock is reserved and the cart cleared.
        $this->assertSame(8, $this->product->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);

        $this->assertDatabaseHas('audit_logs', [
            'event' => AuditEvent::OrderPlaced->value,
            'auditable_id' => $order->id,
        ]);
    }

    public function test_checkout_with_empty_cart_fails(): void
    {
        $this->actingAs($this->customer)
            ->post(route('checkout.store'), [
                'shipping_method' => 'pickup',
                'recipient_name' => 'Andi',
                'recipient_phone' => '081234567890',
            ])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors('checkout');
    }

    public function test_order_can_be_cancelled_and_stock_restored(): void
    {
        $this->actingAs($this->customer)->post(route('cart.items.store'), [
            'product_id' => $this->product->id,
            'quantity' => 3,
        ]);
        $this->actingAs($this->customer)->post(route('checkout.store'), [
            'shipping_method' => 'pickup',
            'recipient_name' => 'Andi',
            'recipient_phone' => '081234567890',
        ]);

        $order = Order::query()->firstOrFail();
        $this->assertSame(7, $this->product->fresh()->stock);

        $this->actingAs($this->customer)
            ->post(route('orders.cancel', $order))
            ->assertRedirect();

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(InvoiceStatus::Cancelled, $order->invoice->fresh()->status);
        $this->assertSame(10, $this->product->fresh()->stock);
    }

    public function test_customer_cannot_view_someone_elses_order(): void
    {
        $other = User::factory()->customer()->create();
        $order = Order::factory()->for($other)->create();

        $this->actingAs($this->customer)
            ->get(route('orders.show', $order))
            ->assertForbidden();
    }
}
