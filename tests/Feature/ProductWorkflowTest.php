<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Enums\VerificationAction;
use App\Models\Category;
use App\Models\Product;
use App\Models\UmkmProfile;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private UmkmProfile $profile;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->profile = UmkmProfile::factory()->approved()->create();
        $this->admin = User::factory()->websiteAdmin()->create();
    }

    public function test_approved_umkm_member_can_create_product_as_draft(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->profile->user)->post(route('umkm.products.store'), [
            'name' => 'Keripik Pisang Manis',
            'category_id' => $category->id,
            'description' => 'Keripik pisang renyah dengan gula aren asli.',
            'price' => 15000,
            'weight' => 250,
            'unit' => 'pcs',
            'images' => [UploadedFile::fake()->image('produk.jpg', 800, 800)],
        ]);

        $product = Product::query()->where('name', 'Keripik Pisang Manis')->firstOrFail();

        $response->assertRedirect(route('umkm.products.show', $product));
        $this->assertSame(ProductStatus::Draft, $product->status);
        $this->assertSame(0, $product->stock);
        $this->assertCount(1, $product->images);
        $this->assertTrue($product->images->first()->is_primary);
        Storage::disk('public')->assertExists($product->images->first()->path);
    }

    public function test_customer_cannot_create_product(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->get(route('umkm.products.create'))
            ->assertForbidden();
    }

    public function test_product_can_be_submitted_for_verification(): void
    {
        $product = Product::factory()->for($this->profile, 'umkmProfile')->create();

        $this->actingAs($this->profile->user)
            ->post(route('umkm.products.submit', $product))
            ->assertRedirect(route('umkm.products.show', $product));

        $product->refresh();
        $this->assertSame(ProductStatus::WaitingVerification, $product->status);
        $this->assertDatabaseHas('product_verifications', [
            'product_id' => $product->id,
            'action' => VerificationAction::Submitted->value,
        ]);
        // Website admin gets the verification-request notification.
        $this->assertGreaterThan(0, $this->admin->notifications()->count());
    }

    public function test_admin_can_approve_product_into_delivery_queue(): void
    {
        $product = Product::factory()->for($this->profile, 'umkmProfile')->waitingVerification()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.verifications.approve', $product), ['notes' => 'Produk layak jual.'])
            ->assertRedirect(route('admin.verifications.index'));

        $product->refresh();
        $this->assertSame(ProductStatus::WaitingDelivery, $product->status);
        $this->assertDatabaseHas('product_verifications', [
            'product_id' => $product->id,
            'action' => VerificationAction::Approved->value,
        ]);
    }

    public function test_admin_can_reject_product_with_notes(): void
    {
        $product = Product::factory()->for($this->profile, 'umkmProfile')->waitingVerification()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.verifications.reject', $product), ['notes' => 'Foto produk tidak jelas.'])
            ->assertRedirect(route('admin.verifications.index'));

        $this->assertSame(ProductStatus::Rejected, $product->refresh()->status);
    }

    public function test_rejection_requires_notes(): void
    {
        $product = Product::factory()->for($this->profile, 'umkmProfile')->waitingVerification()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.verifications.reject', $product), ['notes' => ''])
            ->assertSessionHasErrors('notes');
    }

    public function test_dc_receiving_updates_inventory_and_product_status(): void
    {
        $product = Product::factory()->for($this->profile, 'umkmProfile')->waitingDelivery()->create();
        $warehouse = Warehouse::factory()->create();
        $officer = User::factory()->dcOfficer()->create();

        $this->actingAs($officer)
            ->post(route('dc.incoming.store'), [
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 40,
                'condition_notes' => 'Kondisi baik.',
            ])
            ->assertRedirect(route('dc.incoming.index'));

        $product->refresh();
        $this->assertSame(ProductStatus::ReceivedByDc, $product->status);
        $this->assertSame(40, $product->stock);
        $this->assertDatabaseHas('inventories', [
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 40,
        ]);
        $this->assertDatabaseHas('incoming_goods', ['product_id' => $product->id, 'quantity' => 40]);
        $this->assertDatabaseHas('stock_movements', ['quantity' => 40, 'quantity_after' => 40]);
    }

    public function test_admin_can_publish_received_product_to_marketplace(): void
    {
        $product = Product::factory()->for($this->profile, 'umkmProfile')->receivedByDc()->create(['stock' => 40]);

        $this->actingAs($this->admin)
            ->post(route('admin.products.publish', $product))
            ->assertRedirect();

        $product->refresh();
        $this->assertSame(ProductStatus::Published, $product->status);
        $this->assertNotNull($product->published_at);

        $this->get(route('shop.products.show', $product))->assertOk()->assertSee($product->name);
    }
}
