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
use App\Models\OutgoingGood;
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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Showcase dataset for the thesis demo.
 *
 * Adds 10 UMKM, 24 products and 10 orders ON TOP of existing data, with every
 * workflow state represented separately so each one can be pointed at and
 * explained during the defence:
 *   - UMKM      : approved / pending / revision / rejected
 *   - Products  : published / waiting verification / waiting delivery /
 *                 received by DC / draft
 *   - Orders    : completed(paid) / processing(paid) / waiting payment
 *                 verification / unpaid
 *
 * Paid orders get the full financial chain (invoice, payment, receipt,
 * financial transaction, UMKM revenue, outgoing goods, stock movement).
 */
class DemoShowcaseSeeder extends Seeder
{
    private string $tag = 'SHOW';

    public function run(): void
    {
        // Seeded rows carry back-dated timestamps, which are guarded by default.
        Model::unguarded(fn () => $this->seed());
    }

    private function seed(): void
    {
        $warehouse = Warehouse::query()->where('code', 'DC-DEPOK-01')->firstOrFail();
        $dcOfficer = User::query()->where('email', 'dc@ciberdepok.id')->firstOrFail();
        $admin = User::query()->where('email', 'admin@ciberdepok.id')->firstOrFail();
        $finance = User::query()->where('email', 'keuangan@ciberdepok.id')->firstOrFail();
        $categories = Category::query()->pluck('id', 'slug');

        $umkmRole = Role::query()->where('slug', UserRole::UmkmMember->value)->firstOrFail();
        $customerRole = Role::query()->where('slug', UserRole::Customer->value)->firstOrFail();

        Storage::disk('public')->makeDirectory('products/showcase');

        // ------------------------------------------------------------------
        // 1. Customers
        // ------------------------------------------------------------------
        $customers = collect([
            ['Andi Pratama', 'andi.pratama'],
            ['Dewi Lestari', 'dewi.lestari'],
            ['Rizky Ramadhan', 'rizky.ramadhan'],
            ['Nabila Putri', 'nabila.putri'],
            ['Fajar Nugroho', 'fajar.nugroho'],
            ['Sinta Maharani', 'sinta.maharani'],
        ])->map(fn (array $c): User => User::query()->updateOrCreate(
            ['email' => $c[1].'@demo.ciberdepok.id'],
            [
                'role_id' => $customerRole->id,
                'name' => $c[0],
                'phone' => '0812'.random_int(10000000, 99999999),
                'password' => 'password',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        ));

        // ------------------------------------------------------------------
        // 2. UMKM — 6 approved, 2 pending, 1 revision, 1 rejected
        // ------------------------------------------------------------------
        $umkmSpec = [
            ['Dapur Bunda Depok', 'Kuliner', 'Ibu Marlina', UmkmStatus::Approved, null],
            ['Kopi Margonda Roastery', 'Kuliner', 'Arif Setiawan', UmkmStatus::Approved, null],
            ['Rajut Cantik Sawangan', 'Kerajinan', 'Yuni Astuti', UmkmStatus::Approved, null],
            ['Herbal Sehat Cimanggis', 'Kesehatan', 'Pak Sugeng', UmkmStatus::Approved, null],
            ['Tas Kulit Beji', 'Fashion', 'Dimas Prakoso', UmkmStatus::Approved, null],
            ['Sayur Segar Tapos', 'Agribisnis', 'Bu Ningsih', UmkmStatus::Approved, null],
            ['Snack Kriuk Pancoran Mas', 'Kuliner', 'Rina Wulandari', UmkmStatus::Pending, null],
            ['Batik Tulis Limo', 'Fashion', 'Hendra Gunawan', UmkmStatus::Pending, null],
            ['Madu Murni Cilodong', 'Kesehatan', 'Joko Riyanto', UmkmStatus::Revision, 'Foto legalitas kurang jelas, mohon unggah ulang NIB yang terbaca.'],
            ['Sabun Herbal Bojongsari', 'Kesehatan', 'Lia Kurnia', UmkmStatus::Rejected, 'Dokumen NIB tidak sesuai dengan nama pemilik usaha.'],
        ];

        $profiles = [];

        foreach ($umkmSpec as $i => [$business, $type, $owner, $status, $notes]) {
            $slug = Str::slug($business);

            $user = User::query()->updateOrCreate(
                ['email' => $slug.'@demo.ciberdepok.id'],
                [
                    'role_id' => $umkmRole->id,
                    'name' => $owner,
                    'phone' => '0813'.random_int(10000000, 99999999),
                    'password' => 'password',
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            $decided = in_array($status, [UmkmStatus::Approved, UmkmStatus::Rejected, UmkmStatus::Revision], true);

            $profiles[$business] = UmkmProfile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'business_name' => $business,
                    'slug' => $slug,
                    'business_type' => $type,
                    'description' => 'UMKM binaan CIBER Kota Depok bidang '.strtolower($type).'. Memproduksi secara higienis dengan bahan baku pilihan.',
                    'address' => 'Jl. Raya Depok No. '.(10 + $i).', Kota Depok',
                    'city' => 'Depok',
                    'province' => 'Jawa Barat',
                    'postal_code' => '164'.str_pad((string) (20 + $i), 2, '0', STR_PAD_LEFT),
                    'phone' => '0813'.random_int(10000000, 99999999),
                    'email' => $slug.'@demo.ciberdepok.id',
                    'nib_number' => (string) random_int(10 ** 12, (10 ** 13) - 1),
                    'status' => $status,
                    'approval_notes' => $notes,
                    'approved_by' => $decided ? $admin->id : null,
                    'approved_at' => $status === UmkmStatus::Approved ? now()->subDays(random_int(20, 60)) : null,
                ]
            );
        }

        // ------------------------------------------------------------------
        // 3. Products — grouped by workflow status
        // ------------------------------------------------------------------
        $productSpec = [
            // [nama, UMKM, kategori, harga, status, stok]
            ['Rendang Daging Kemasan 250gr', 'Dapur Bunda Depok', 'makanan-minuman', 72000, ProductStatus::Published, 35],
            ['Sambal Bawang Pedas 200ml', 'Dapur Bunda Depok', 'makanan-minuman', 28000, ProductStatus::Published, 60],
            ['Kopi Robusta Depok 200gr', 'Kopi Margonda Roastery', 'makanan-minuman', 55000, ProductStatus::Published, 48],
            ['Kopi Arabika Gayo 200gr', 'Kopi Margonda Roastery', 'makanan-minuman', 85000, ProductStatus::Published, 30],
            ['Tas Rajut Motif Bunga', 'Rajut Cantik Sawangan', 'kerajinan-tangan', 135000, ProductStatus::Published, 18],
            ['Dompet Rajut Handmade', 'Rajut Cantik Sawangan', 'kerajinan-tangan', 65000, ProductStatus::Published, 25],
            ['Jamu Kunyit Asam 350ml', 'Herbal Sehat Cimanggis', 'kesehatan-kecantikan', 25000, ProductStatus::Published, 70],
            ['Minyak Herbal Pijat 100ml', 'Herbal Sehat Cimanggis', 'kesehatan-kecantikan', 48000, ProductStatus::Published, 40],
            ['Tas Kulit Selempang Pria', 'Tas Kulit Beji', 'fashion-aksesoris', 285000, ProductStatus::Published, 12],
            ['Dompet Kulit Asli Premium', 'Tas Kulit Beji', 'fashion-aksesoris', 165000, ProductStatus::Published, 20],
            ['Paket Sayur Organik 5kg', 'Sayur Segar Tapos', 'pertanian-perkebunan', 95000, ProductStatus::Published, 22],
            ['Beras Merah Organik 2kg', 'Sayur Segar Tapos', 'pertanian-perkebunan', 48000, ProductStatus::Published, 38],

            ['Keripik Talas Original 150gr', 'Dapur Bunda Depok', 'makanan-minuman', 18000, ProductStatus::WaitingVerification, 0],
            ['Cold Brew Botol 250ml', 'Kopi Margonda Roastery', 'makanan-minuman', 32000, ProductStatus::WaitingVerification, 0],
            ['Syal Rajut Wol Premium', 'Rajut Cantik Sawangan', 'kerajinan-tangan', 98000, ProductStatus::WaitingVerification, 0],
            ['Kapsul Herbal Daun Sirsak', 'Herbal Sehat Cimanggis', 'kesehatan-kecantikan', 62000, ProductStatus::WaitingVerification, 0],
            ['Ikat Pinggang Kulit Sapi', 'Tas Kulit Beji', 'fashion-aksesoris', 125000, ProductStatus::WaitingVerification, 0],

            ['Bolu Talas Depok Spesial', 'Dapur Bunda Depok', 'makanan-minuman', 45000, ProductStatus::WaitingDelivery, 0],
            ['Kopi Susu Gula Aren 250ml', 'Kopi Margonda Roastery', 'makanan-minuman', 22000, ProductStatus::WaitingDelivery, 0],
            ['Madu Hutan Kemasan 500ml', 'Herbal Sehat Cimanggis', 'kesehatan-kecantikan', 88000, ProductStatus::WaitingDelivery, 0],

            ['Taplak Meja Rajut Besar', 'Rajut Cantik Sawangan', 'rumah-tangga', 155000, ProductStatus::ReceivedByDc, 15],
            ['Selada Hidroponik 500gr', 'Sayur Segar Tapos', 'pertanian-perkebunan', 24000, ProductStatus::ReceivedByDc, 28],

            ['Nasi Kotak Catering (uji coba)', 'Dapur Bunda Depok', 'makanan-minuman', 30000, ProductStatus::Draft, 0],
            ['Gantungan Kunci Rajut', 'Rajut Cantik Sawangan', 'kerajinan-tangan', 15000, ProductStatus::Draft, 0],
        ];

        $products = [];

        foreach ($productSpec as $i => [$name, $business, $catSlug, $price, $status, $stock]) {
            $profile = $profiles[$business];
            $slug = Str::slug($name);

            $product = Product::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'umkm_profile_id' => $profile->id,
                    'category_id' => $categories[$catSlug],
                    'name' => $name,
                    'sku' => $this->tag.'-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                    'description' => $name.' merupakan produk unggulan '.$business
                        .', diproduksi dengan bahan baku pilihan dan dikemas secara higienis. '
                        .'Produk telah melalui proses kurasi Distribution Center CIBER Kota Depok.',
                    'price' => $price,
                    'stock' => $stock,
                    'weight' => random_int(150, 2000),
                    'unit' => 'pcs',
                    'status' => $status,
                    'is_featured' => $status === ProductStatus::Published && $price >= 85000,
                    'published_at' => $status === ProductStatus::Published ? now()->subDays(random_int(1, 30)) : null,
                ]
            );

            $this->attachImage($product, $i);

            // Products physically present at the DC get inventory + goods receipt.
            if (in_array($status, [ProductStatus::Published, ProductStatus::ReceivedByDc], true)) {
                $inventory = Inventory::query()->updateOrCreate(
                    ['product_id' => $product->id, 'warehouse_id' => $warehouse->id],
                    ['quantity' => $stock, 'safety_stock' => 5, 'rack_location' => 'R'.random_int(1, 12).'-'.chr(65 + ($i % 6))]
                );

                $incoming = IncomingGood::query()->firstOrCreate(
                    ['product_id' => $product->id, 'warehouse_id' => $warehouse->id],
                    [
                        'code' => $this->tag.'-IG-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                        'umkm_profile_id' => $profile->id,
                        'quantity' => $stock,
                        'condition_notes' => 'Barang diterima dalam kondisi baik, kemasan utuh.',
                        'received_by' => $dcOfficer->id,
                        'received_at' => now()->subDays(random_int(5, 40)),
                    ]
                );

                StockMovement::query()->firstOrCreate(
                    ['inventory_id' => $inventory->id, 'reference_type' => IncomingGood::class, 'reference_id' => $incoming->id],
                    [
                        'type' => StockMovementType::In,
                        'quantity' => $stock,
                        'quantity_before' => 0,
                        'quantity_after' => $stock,
                        'reason' => 'Penerimaan barang dari UMKM',
                        'created_by' => $dcOfficer->id,
                    ]
                );
            }

            $products[$name] = $product;
        }

        // ------------------------------------------------------------------
        // 4. Orders — 4 completed, 2 processing, 2 awaiting verification, 2 unpaid
        // ------------------------------------------------------------------
        $published = collect($productSpec)
            ->filter(fn (array $p): bool => $p[4] === ProductStatus::Published)
            ->map(fn (array $p): Product => $products[$p[0]])
            ->values();

        $orderPlan = [
            [OrderStatus::Completed, [0, 6], 'pickup'],
            [OrderStatus::Completed, [2, 10], 'delivery'],
            [OrderStatus::Completed, [4], 'pickup'],
            [OrderStatus::Completed, [7, 11], 'delivery'],
            [OrderStatus::Processing, [1, 3], 'pickup'],
            [OrderStatus::Processing, [8], 'delivery'],
            [OrderStatus::WaitingVerification, [5, 9], 'pickup'],
            [OrderStatus::WaitingVerification, [0, 3], 'delivery'],
            [OrderStatus::PendingPayment, [6, 11], 'pickup'],
            [OrderStatus::PendingPayment, [9], 'delivery'],
        ];

        foreach ($orderPlan as $n => [$status, $itemIdx, $shipping]) {
            $customer = $customers[$n % $customers->count()];
            $seq = str_pad((string) ($n + 1), 3, '0', STR_PAD_LEFT);
            $orderNumber = $this->tag.'-ORD-'.$seq;

            if (Order::query()->where('order_number', $orderNumber)->exists()) {
                continue;
            }

            $daysAgo = 30 - ($n * 2);
            $createdAt = now()->subDays(max(1, $daysAgo));

            $lines = collect($itemIdx)->map(function (int $idx) use ($published): array {
                $product = $published[$idx];
                $qty = random_int(1, 3);

                return ['product' => $product, 'qty' => $qty, 'subtotal' => (float) $product->price * $qty];
            });

            $subtotal = (float) $lines->sum('subtotal');

            $order = Order::query()->create([
                'order_number' => $orderNumber,
                'user_id' => $customer->id,
                'status' => $status,
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                'total' => $subtotal,
                'shipping_method' => $shipping,
                'recipient_name' => $customer->name,
                'recipient_phone' => $customer->phone,
                'shipping_address' => $shipping === 'delivery'
                    ? 'Jl. Kemang Raya No. '.(5 + $n).', Kota Depok, Jawa Barat'
                    : 'Diambil di Distribution Center CIBER Depok',
                'notes' => $n % 3 === 0 ? 'Mohon dikemas rapi.' : null,
                'paid_at' => in_array($status, [OrderStatus::Completed, OrderStatus::Processing], true)
                    ? $createdAt->copy()->addHours(3)
                    : null,
                'shipped_at' => $status === OrderStatus::Completed ? $createdAt->copy()->addDay() : null,
                'completed_at' => $status === OrderStatus::Completed ? $createdAt->copy()->addDays(2) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($lines as $line) {
                /** @var Product $product */
                $product = $line['product'];

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'umkm_profile_id' => $product->umkm_profile_id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'price' => $product->price,
                    'quantity' => $line['qty'],
                    'weight' => $product->weight,
                    'subtotal' => $line['subtotal'],
                ]);
            }

            $isPaid = in_array($status, [OrderStatus::Completed, OrderStatus::Processing], true);

            $invoice = Invoice::query()->create([
                'invoice_number' => $this->tag.'-INV-'.$seq,
                'order_id' => $order->id,
                'amount' => $order->total,
                'status' => $isPaid ? InvoiceStatus::Paid : InvoiceStatus::Unpaid,
                'due_at' => $createdAt->copy()->addDay(),
                'paid_at' => $isPaid ? $createdAt->copy()->addHours(3) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $paymentStatus = match (true) {
                $isPaid => PaymentStatus::Verified,
                $status === OrderStatus::WaitingVerification => PaymentStatus::WaitingVerification,
                default => PaymentStatus::Pending,
            };

            $payment = Payment::query()->create([
                'payment_number' => $this->tag.'-PAY-'.$seq,
                'invoice_id' => $invoice->id,
                'order_id' => $order->id,
                'user_id' => $customer->id,
                'method' => PaymentMethod::QrisStatic,
                'amount' => $invoice->amount,
                'status' => $paymentStatus,
                'proof_path' => $paymentStatus !== PaymentStatus::Pending
                    ? 'payment-proofs/showcase/bukti-'.$seq.'.jpg'
                    : null,
                'proof_uploaded_at' => $paymentStatus !== PaymentStatus::Pending
                    ? $createdAt->copy()->addHours(2)
                    : null,
                'verified_by' => $isPaid ? $finance->id : null,
                'verified_at' => $isPaid ? $createdAt->copy()->addHours(3) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            if (! $isPaid) {
                continue;
            }

            // Full financial chain for paid orders.
            Receipt::query()->create([
                'receipt_number' => $this->tag.'-RCP-'.$seq,
                'payment_id' => $payment->id,
                'order_id' => $order->id,
                'amount' => $payment->amount,
                'issued_at' => $createdAt->copy()->addHours(3),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            FinancialTransaction::query()->create([
                'transaction_number' => $this->tag.'-TRX-'.$seq,
                'type' => TransactionType::Income,
                'category' => 'sales',
                'payment_id' => $payment->id,
                'order_id' => $order->id,
                'amount' => $payment->amount,
                'description' => 'Penjualan pesanan '.$order->order_number,
                'transaction_date' => $createdAt->copy()->addHours(3)->toDateString(),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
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
                    'status' => $status === OrderStatus::Completed && $n % 2 === 0
                        ? RevenueStatus::Settled
                        : RevenueStatus::Pending,
                    'settled_at' => $status === OrderStatus::Completed && $n % 2 === 0
                        ? $createdAt->copy()->addDays(3)
                        : null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }

            // Warehouse release for paid orders.
            foreach ($order->items()->get() as $k => $item) {
                $inventory = Inventory::query()
                    ->where('product_id', $item->product_id)
                    ->where('warehouse_id', $warehouse->id)
                    ->first();

                if ($inventory === null) {
                    continue;
                }

                $outgoing = OutgoingGood::query()->create([
                    'code' => $this->tag.'-OG-'.$seq.'-'.($k + 1),
                    'product_id' => $item->product_id,
                    'warehouse_id' => $warehouse->id,
                    'order_id' => $order->id,
                    'quantity' => $item->quantity,
                    'destination' => $order->shipping_address,
                    'released_by' => $dcOfficer->id,
                    'released_at' => $createdAt->copy()->addHours(5),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $before = $inventory->quantity;
                $after = max(0, $before - $item->quantity);
                $inventory->forceFill(['quantity' => $after])->save();

                StockMovement::query()->create([
                    'inventory_id' => $inventory->id,
                    'type' => StockMovementType::Out,
                    'quantity' => -$item->quantity,
                    'quantity_before' => $before,
                    'quantity_after' => $after,
                    'reference_type' => OutgoingGood::class,
                    'reference_id' => $outgoing->id,
                    'reason' => 'Pengeluaran barang untuk pesanan '.$order->order_number,
                    'created_by' => $dcOfficer->id,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }
    }

    /**
     * Generate a simple coloured placeholder image so the catalogue does not
     * look empty during the demo.
     */
    private function attachImage(Product $product, int $index): void
    {
        $path = 'products/showcase/'.$product->slug.'.jpg';

        if (! Storage::disk('public')->exists($path)) {
            $palette = [
                [14, 165, 233], [59, 130, 246], [99, 102, 241], [139, 92, 246],
                [20, 184, 166], [16, 185, 129], [245, 158, 11], [239, 68, 68],
            ];
            [$r, $g, $b] = $palette[$index % count($palette)];

            $img = imagecreatetruecolor(600, 600);

            // Vertical gradient from the base colour to a darker shade.
            for ($y = 0; $y < 600; $y++) {
                $t = $y / 600;
                $line = imagecolorallocate(
                    $img,
                    (int) ($r * (1 - 0.35 * $t)),
                    (int) ($g * (1 - 0.35 * $t)),
                    (int) ($b * (1 - 0.35 * $t))
                );
                imageline($img, 0, $y, 600, $y, $line);
            }

            $white = imagecolorallocate($img, 255, 255, 255);
            $soft = imagecolorallocatealpha($img, 255, 255, 255, 110);
            imagefilledellipse($img, 470, 130, 260, 260, $soft);
            imagefilledellipse($img, 120, 500, 200, 200, $soft);

            // Product name, wrapped over up to three centred lines.
            $lines = str_split(mb_substr($product->name, 0, 60), 22);
            $startY = 300 - (count($lines) * 11);

            foreach ($lines as $li => $text) {
                $x = (int) max(10, (600 - strlen($text) * 9) / 2);
                imagestring($img, 5, $x, $startY + ($li * 22), $text, $white);
            }

            ob_start();
            imagejpeg($img, null, 85);
            $binary = (string) ob_get_clean();
            imagedestroy($img);

            Storage::disk('public')->put($path, $binary);
        }

        ProductImage::query()->updateOrCreate(
            ['product_id' => $product->id, 'is_primary' => true],
            ['path' => $path, 'sort_order' => 0]
        );
    }
}
