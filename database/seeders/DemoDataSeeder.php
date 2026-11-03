<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\RevenueStatus;
use App\Enums\StockMovementType;
use App\Enums\TransactionType;
use App\Enums\UmkmStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\FinancialTransaction;
use App\Models\IncomingGood;
use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Receipt;
use App\Models\Revenue;
use App\Models\Role;
use App\Models\StockMovement;
use App\Models\UmkmProfile;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Populates a realistic demo dataset for local development:
 * UMKM members with products across the whole verification workflow,
 * DC inventory, and one fully-settled order with its financial chain.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $warehouse = Warehouse::query()->where('code', 'DC-DEPOK-01')->firstOrFail();
        $dcOfficer = User::query()->where('email', 'dc@ciberdepok.id')->firstOrFail();
        $admin = User::query()->where('email', 'admin@ciberdepok.id')->firstOrFail();
        $finance = User::query()->where('email', 'keuangan@ciberdepok.id')->firstOrFail();
        $categories = Category::query()->pluck('id', 'slug');

        // ------------------------------------------------------------------
        // UMKM members
        // ------------------------------------------------------------------
        $umkmRole = Role::query()->where('slug', UserRole::UmkmMember->value)->firstOrFail();

        $umkmData = [
            [
                'email' => 'umkm.dapur@demo.ciberdepok.id',
                'owner' => 'Siti Rahma',
                'business' => 'Dapur Rahma',
                'type' => 'Kuliner',
                'category' => 'makanan-minuman',
            ],
            [
                'email' => 'umkm.batik@demo.ciberdepok.id',
                'owner' => 'Budi Santoso',
                'business' => 'Batik Depok Asri',
                'type' => 'Fashion',
                'category' => 'fashion-aksesoris',
            ],
            [
                'email' => 'umkm.herbal@demo.ciberdepok.id',
                'owner' => 'Dewi Lestari',
                'business' => 'Herbal Nusantara',
                'type' => 'Kesehatan',
                'category' => 'kesehatan-kecantikan',
            ],
        ];

        $profiles = [];

        foreach ($umkmData as $data) {
            $owner = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'role_id' => $umkmRole->id,
                    'name' => $data['owner'],
                    'phone' => '0812'.random_int(10000000, 99999999),
                    'password' => 'password',
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            $profiles[$data['business']] = UmkmProfile::query()->updateOrCreate(
                ['user_id' => $owner->id],
                [
                    'business_name' => $data['business'],
                    'slug' => Str::slug($data['business']),
                    'business_type' => $data['type'],
                    'description' => 'UMKM binaan CIBER Kota Depok bidang '.strtolower($data['type']).'.',
                    'address' => 'Jl. Margonda Raya, Depok',
                    'phone' => '0812'.random_int(10000000, 99999999),
                    'email' => $data['email'],
                    'nib_number' => (string) random_int(10 ** 12, (10 ** 13) - 1),
                    'status' => UmkmStatus::Approved,
                    'approved_by' => $admin->id,
                    'approved_at' => now()->subDays(30),
                ]
            );
        }

        // ------------------------------------------------------------------
        // Products across the verification workflow
        // ------------------------------------------------------------------
        $catalog = [
            ['profile' => 'Dapur Rahma', 'name' => 'Keripik Singkong Balado', 'price' => 15000, 'category' => 'makanan-minuman', 'status' => ProductStatus::Published, 'stock' => 50],
            ['profile' => 'Dapur Rahma', 'name' => 'Sambal Cumi Botol', 'price' => 35000, 'category' => 'makanan-minuman', 'status' => ProductStatus::Published, 'stock' => 30],
            ['profile' => 'Dapur Rahma', 'name' => 'Rendang Kemasan Vakum', 'price' => 65000, 'category' => 'makanan-minuman', 'status' => ProductStatus::WaitingVerification, 'stock' => 0],
            ['profile' => 'Batik Depok Asri', 'name' => 'Kemeja Batik Gong Si Bolong', 'price' => 185000, 'category' => 'fashion-aksesoris', 'status' => ProductStatus::Published, 'stock' => 20],
            ['profile' => 'Batik Depok Asri', 'name' => 'Selendang Batik Belimbing', 'price' => 95000, 'category' => 'fashion-aksesoris', 'status' => ProductStatus::WaitingDelivery, 'stock' => 0],
            ['profile' => 'Herbal Nusantara', 'name' => 'Madu Hutan Asli 500ml', 'price' => 85000, 'category' => 'kesehatan-kecantikan', 'status' => ProductStatus::Published, 'stock' => 40],
            ['profile' => 'Herbal Nusantara', 'name' => 'Minyak Kutus Herbal', 'price' => 55000, 'category' => 'kesehatan-kecantikan', 'status' => ProductStatus::Draft, 'stock' => 0],
        ];

        $products = [];

        foreach ($catalog as $item) {
            $profile = $profiles[$item['profile']];

            $product = Product::query()->updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'umkm_profile_id' => $profile->id,
                    'category_id' => $categories[$item['category']],
                    'name' => $item['name'],
                    'sku' => 'SKU-'.Str::upper(Str::substr(Str::slug($item['name'], ''), 0, 8)).random_int(100, 999),
                    'description' => $item['name'].' merupakan produk unggulan '.$item['profile'].', diproduksi secara higienis dengan bahan baku pilihan dari Kota Depok.',
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'weight' => random_int(200, 1500),
                    'unit' => 'pcs',
                    'status' => $item['status'],
                    'is_featured' => $item['status'] === ProductStatus::Published && $item['price'] >= 65000,
                    'published_at' => $item['status'] === ProductStatus::Published ? now()->subDays(random_int(1, 20)) : null,
                ]
            );

            ProductImage::query()->firstOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                ['path' => 'products/demo/'.Str::slug($item['name']).'.jpg', 'sort_order' => 0]
            );

            $products[$item['name']] = $product;

            // DC inventory + incoming goods for published products.
            if ($item['status'] === ProductStatus::Published) {
                $inventory = Inventory::query()->updateOrCreate(
                    ['product_id' => $product->id, 'warehouse_id' => $warehouse->id],
                    ['quantity' => $item['stock'], 'safety_stock' => 5, 'rack_location' => 'R'.random_int(1, 10).'-A']
                );

                $incoming = IncomingGood::query()->firstOrCreate(
                    ['product_id' => $product->id, 'warehouse_id' => $warehouse->id],
                    [
                        'code' => 'IG-'.now()->subDays(25)->format('Ymd').'-'.Str::upper(Str::random(5)),
                        'umkm_profile_id' => $profile->id,
                        'quantity' => $item['stock'],
                        'condition_notes' => 'Barang diterima dalam kondisi baik.',
                        'received_by' => $dcOfficer->id,
                        'received_at' => now()->subDays(25),
                    ]
                );

                StockMovement::query()->firstOrCreate(
                    ['inventory_id' => $inventory->id, 'reference_type' => IncomingGood::class, 'reference_id' => $incoming->id],
                    [
                        'type' => StockMovementType::In,
                        'quantity' => $item['stock'],
                        'quantity_before' => 0,
                        'quantity_after' => $item['stock'],
                        'reason' => 'Penerimaan barang dari UMKM',
                        'created_by' => $dcOfficer->id,
                    ]
                );
            }
        }

        // ------------------------------------------------------------------
        // Demo customer + one fully settled order
        // ------------------------------------------------------------------
        $customerRole = Role::query()->where('slug', UserRole::Customer->value)->firstOrFail();

        $customer = User::query()->updateOrCreate(
            ['email' => 'pelanggan@demo.ciberdepok.id'],
            [
                'role_id' => $customerRole->id,
                'name' => 'Andi Wijaya',
                'phone' => '081298765432',
                'password' => 'password',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        if (Order::query()->where('user_id', $customer->id)->exists()) {
            return;
        }

        $keripik = $products['Keripik Singkong Balado'];
        $madu = $products['Madu Hutan Asli 500ml'];

        $subtotal = ((float) $keripik->price * 3) + ((float) $madu->price * 1);

        $order = Order::query()->create([
            'order_number' => 'ORD-'.now()->subDays(3)->format('Ymd').'-'.Str::upper(Str::random(6)),
            'user_id' => $customer->id,
            'status' => OrderStatus::Completed,
            'subtotal' => $subtotal,
            'shipping_cost' => 0,
            'total' => $subtotal,
            'shipping_method' => 'pickup',
            'recipient_name' => $customer->name,
            'recipient_phone' => $customer->phone,
            'shipping_address' => 'Diambil di Distribution Center CIBER Depok',
            'paid_at' => now()->subDays(2),
            'completed_at' => now()->subDay(),
        ]);

        foreach ([[$keripik, 3], [$madu, 1]] as [$product, $qty]) {
            OrderItem::query()->create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'umkm_profile_id' => $product->umkm_profile_id,
                'product_name' => $product->name,
                'product_sku' => $product->sku,
                'price' => $product->price,
                'quantity' => $qty,
                'weight' => $product->weight,
                'subtotal' => (float) $product->price * $qty,
            ]);
        }

        $invoice = Invoice::query()->create([
            'invoice_number' => 'INV-'.now()->subDays(3)->format('Ymd').'-'.Str::upper(Str::random(6)),
            'order_id' => $order->id,
            'amount' => $order->total,
            'status' => InvoiceStatus::Paid,
            'due_at' => now()->subDays(2),
            'paid_at' => now()->subDays(2),
        ]);

        $payment = Payment::query()->create([
            'payment_number' => 'PAY-'.now()->subDays(2)->format('Ymd').'-'.Str::upper(Str::random(6)),
            'invoice_id' => $invoice->id,
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'method' => PaymentMethod::QrisStatic,
            'amount' => $invoice->amount,
            'status' => PaymentStatus::Verified,
            'proof_path' => 'payment-proofs/demo/bukti-transfer.jpg',
            'proof_uploaded_at' => now()->subDays(2),
            'verified_by' => $finance->id,
            'verified_at' => now()->subDays(2),
        ]);

        Receipt::query()->create([
            'receipt_number' => 'RCP-'.now()->subDays(2)->format('Ymd').'-'.Str::upper(Str::random(6)),
            'payment_id' => $payment->id,
            'order_id' => $order->id,
            'amount' => $payment->amount,
            'issued_at' => now()->subDays(2),
        ]);

        FinancialTransaction::query()->create([
            'transaction_number' => 'TRX-'.now()->subDays(2)->format('Ymd').'-'.Str::upper(Str::random(6)),
            'type' => TransactionType::Income,
            'category' => 'sales',
            'payment_id' => $payment->id,
            'order_id' => $order->id,
            'amount' => $payment->amount,
            'description' => 'Penjualan pesanan '.$order->order_number,
            'transaction_date' => now()->subDays(2)->toDateString(),
        ]);

        foreach ($order->items()->get()->groupBy('umkm_profile_id') as $umkmProfileId => $items) {
            $gross = (float) $items->sum('subtotal');
            $fee = round($gross * 0.05, 2);

            Revenue::query()->create([
                'order_id' => $order->id,
                'umkm_profile_id' => $umkmProfileId,
                'gross_amount' => $gross,
                'platform_fee' => $fee,
                'net_amount' => $gross - $fee,
                'status' => RevenueStatus::Pending,
            ]);
        }
    }
}
