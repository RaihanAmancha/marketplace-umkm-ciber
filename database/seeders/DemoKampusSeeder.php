<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Enums\StockMovementType;
use App\Enums\UmkmStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\IncomingGood;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Role;
use App\Models\StockMovement;
use App\Models\UmkmProfile;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data demo minimal untuk instalasi/demonstrasi di kampus.
 *
 * Isi: data inti (peran, 5 akun pengelola, kategori, gudang, pengaturan),
 * 1 UMKM (Dapur Rahma), 3 produk (2 tayang + 1 menunggu verifikasi),
 * dan 1 akun pelanggan. Tanpa pesanan dan tanpa transaksi keuangan.
 *
 * Hanya untuk basis data BARU:
 *   php artisan migrate --seed --seeder=DemoKampusSeeder
 */
class DemoKampusSeeder extends Seeder
{
    public function run(): void
    {
        // Data inti, sama seperti DatabaseSeeder (tanpa DemoDataSeeder).
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            WarehouseSeeder::class,
            SettingSeeder::class,
        ]);

        $warehouse = Warehouse::query()->where('code', 'DC-DEPOK-01')->firstOrFail();
        $dcOfficer = User::query()->where('email', 'dc@ciberdepok.id')->firstOrFail();
        $admin = User::query()->where('email', 'admin@ciberdepok.id')->firstOrFail();
        $categoryId = Category::query()->where('slug', 'makanan-minuman')->value('id');

        // ------------------------------------------------------------------
        // 1 UMKM
        // ------------------------------------------------------------------
        $umkmRole = Role::query()->where('slug', UserRole::UmkmMember->value)->firstOrFail();

        $owner = User::query()->updateOrCreate(
            ['email' => 'umkm.dapur@demo.ciberdepok.id'],
            [
                'role_id' => $umkmRole->id,
                'name' => 'Siti Rahma',
                'phone' => '081211110001',
                'password' => 'password',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $profile = UmkmProfile::query()->updateOrCreate(
            ['user_id' => $owner->id],
            [
                'business_name' => 'Dapur Rahma',
                'slug' => 'dapur-rahma',
                'business_type' => 'Kuliner',
                'description' => 'UMKM binaan CIBER Kota Depok bidang kuliner.',
                'address' => 'Jl. Margonda Raya, Depok',
                'phone' => '081211110001',
                'email' => 'umkm.dapur@demo.ciberdepok.id',
                'nib_number' => '1234567890123',
                'status' => UmkmStatus::Approved,
                'approved_by' => $admin->id,
                'approved_at' => now()->subDays(7),
            ]
        );

        // ------------------------------------------------------------------
        // 3 produk: 2 tayang (dengan stok DC), 1 menunggu verifikasi
        // ------------------------------------------------------------------
        $catalog = [
            ['name' => 'Keripik Singkong Balado', 'sku' => 'SKU-KERIPIK001', 'price' => 15000, 'weight' => 250, 'stock' => 50, 'status' => ProductStatus::Published, 'rack' => 'R1-A'],
            ['name' => 'Sambal Cumi Botol', 'sku' => 'SKU-SAMBAL001', 'price' => 35000, 'weight' => 300, 'stock' => 30, 'status' => ProductStatus::Published, 'rack' => 'R1-B'],
            ['name' => 'Rendang Kemasan Vakum', 'sku' => 'SKU-RENDANG001', 'price' => 65000, 'weight' => 500, 'stock' => 0, 'status' => ProductStatus::WaitingVerification, 'rack' => null],
        ];

        foreach ($catalog as $item) {
            $slug = Str::slug($item['name']);
            $published = $item['status'] === ProductStatus::Published;

            $product = Product::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'umkm_profile_id' => $profile->id,
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'sku' => $item['sku'],
                    'description' => $item['name'].' merupakan produk unggulan Dapur Rahma, diproduksi secara higienis dengan bahan baku pilihan dari Kota Depok.',
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'weight' => $item['weight'],
                    'unit' => 'pcs',
                    'status' => $item['status'],
                    'is_featured' => $published,
                    'published_at' => $published ? now()->subDays(3) : null,
                ]
            );

            ProductImage::query()->firstOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                ['path' => 'products/demo/'.$slug.'.jpg', 'sort_order' => 0]
            );

            if (! $published) {
                continue;
            }

            $inventory = Inventory::query()->updateOrCreate(
                ['product_id' => $product->id, 'warehouse_id' => $warehouse->id],
                ['quantity' => $item['stock'], 'safety_stock' => 5, 'rack_location' => $item['rack']]
            );

            $incoming = IncomingGood::query()->firstOrCreate(
                ['product_id' => $product->id, 'warehouse_id' => $warehouse->id],
                [
                    'code' => 'IG-'.now()->subDays(5)->format('Ymd').'-'.Str::upper(Str::random(5)),
                    'umkm_profile_id' => $profile->id,
                    'quantity' => $item['stock'],
                    'condition_notes' => 'Barang diterima dalam kondisi baik.',
                    'received_by' => $dcOfficer->id,
                    'received_at' => now()->subDays(5),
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

        // ------------------------------------------------------------------
        // 1 akun pelanggan (tanpa pesanan)
        // ------------------------------------------------------------------
        $customerRole = Role::query()->where('slug', UserRole::Customer->value)->firstOrFail();

        User::query()->updateOrCreate(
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
    }
}
