<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\InvoiceStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\RevenueStatus;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentVerificationTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $finance;

    private Product $product;

    private Order $order;

    private Payment $payment;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->customer = User::factory()->customer()->create();
        $this->finance = User::factory()->finance()->create();
        User::factory()->dcOfficer()->create();

        $this->product = Product::factory()->published(10)->create(['price' => 30000]);

        Inventory::factory()
            ->for($this->product)
            ->for(Warehouse::factory()->create())
            ->create(['quantity' => 10, 'safety_stock' => 1]);

        // Place a real order through the checkout flow.
        $this->actingAs($this->customer)->post(route('cart.items.store'), [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);
        $this->actingAs($this->customer)->post(route('checkout.store'), [
            'shipping_method' => 'pickup',
            'recipient_name' => 'Andi',
            'recipient_phone' => '081234567890',
        ]);

        $this->order = Order::query()->firstOrFail();
        $this->payment = $this->order->payments()->firstOrFail();
    }

    public function test_customer_can_upload_payment_proof(): void
    {
        $this->actingAs($this->customer)
            ->post(route('orders.payment-proof.store', $this->order), [
                'proof' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertRedirect();

        $this->payment->refresh();
        $this->assertSame(PaymentStatus::WaitingVerification, $this->payment->status);
        $this->assertNotNull($this->payment->proof_path);
        Storage::disk('public')->assertExists($this->payment->proof_path);
        $this->assertSame(OrderStatus::WaitingVerification, $this->order->fresh()->status);

        // Finance staff is notified.
        $this->assertGreaterThan(0, $this->finance->notifications()->count());
    }

    public function test_finance_verification_triggers_full_automation_chain(): void
    {
        $this->uploadProof();

        $this->actingAs($this->finance)
            ->post(route('finance.payments.verify', $this->payment))
            ->assertRedirect(route('finance.payments.index'));

        $this->payment->refresh();
        $this->order->refresh();

        // Payment, invoice, and order statuses move automatically.
        $this->assertSame(PaymentStatus::Verified, $this->payment->status);
        $this->assertSame(InvoiceStatus::Paid, $this->order->invoice->status);
        $this->assertSame(OrderStatus::Processing, $this->order->status);
        $this->assertNotNull($this->order->paid_at);

        // Financial records are created automatically — never manually.
        $this->assertDatabaseHas('financial_transactions', [
            'payment_id' => $this->payment->id,
            'type' => 'income',
        ]);
        $this->assertDatabaseHas('receipts', ['payment_id' => $this->payment->id]);

        // Revenue split for the UMKM: gross 60000, 5% fee = 3000.
        $this->assertDatabaseHas('revenues', [
            'order_id' => $this->order->id,
            'umkm_profile_id' => $this->product->umkm_profile_id,
            'status' => RevenueStatus::Pending->value,
        ]);
        $revenue = $this->order->revenues()->firstOrFail();
        $this->assertSame(60000.0, (float) $revenue->gross_amount);
        $this->assertSame(57000.0, (float) $revenue->net_amount);

        // Warehouse stock is released with an outgoing-goods document.
        $this->assertDatabaseHas('outgoing_goods', [
            'order_id' => $this->order->id,
            'quantity' => 2,
        ]);
        $this->assertSame(8, Inventory::query()->where('product_id', $this->product->id)->first()->quantity);

        $this->assertDatabaseHas('audit_logs', ['event' => 'payment_verified']);
    }

    public function test_finance_can_reject_payment_proof(): void
    {
        $this->uploadProof();

        $this->actingAs($this->finance)
            ->post(route('finance.payments.reject', $this->payment), [
                'reason' => 'Nominal transfer tidak sesuai.',
            ])
            ->assertRedirect(route('finance.payments.index'));

        $this->payment->refresh();
        $this->assertSame(PaymentStatus::Rejected, $this->payment->status);
        $this->assertSame('Nominal transfer tidak sesuai.', $this->payment->rejection_reason);
        $this->assertSame(OrderStatus::PendingPayment, $this->order->fresh()->status);

        // No financial records are created for rejected payments.
        $this->assertDatabaseMissing('financial_transactions', ['payment_id' => $this->payment->id]);
        $this->assertDatabaseMissing('receipts', ['payment_id' => $this->payment->id]);
    }

    public function test_customer_cannot_verify_payments(): void
    {
        $this->uploadProof();

        $this->actingAs($this->customer)
            ->post(route('finance.payments.verify', $this->payment))
            ->assertForbidden();
    }

    public function test_verification_is_only_allowed_for_waiting_payments(): void
    {
        // Payment is still pending (no proof uploaded).
        $this->actingAs($this->finance)
            ->post(route('finance.payments.verify', $this->payment))
            ->assertForbidden();
    }

    private function uploadProof(): void
    {
        $this->actingAs($this->customer)->post(route('orders.payment-proof.store', $this->order), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $this->payment->refresh();
    }
}
