<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductManagementController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UmkmApprovalController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dc\DcOrderController;
use App\Http\Controllers\Dc\IncomingGoodController;
use App\Http\Controllers\Dc\InventoryController;
use App\Http\Controllers\Dc\OutgoingGoodController;
use App\Http\Controllers\Dc\ScheduleController;
use App\Http\Controllers\Dc\StockMovementController;
use App\Http\Controllers\Dc\WarehouseController;
use App\Http\Controllers\Finance\FinancialTransactionController;
use App\Http\Controllers\Finance\InvoiceController;
use App\Http\Controllers\Finance\PaymentVerificationController;
use App\Http\Controllers\Finance\RevenueController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Report\ReportController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CatalogController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Shop\WishlistController;
use App\Http\Controllers\Umkm\UmkmDashboardController;
use App\Http\Controllers\Umkm\UmkmDocumentController;
use App\Http\Controllers\Umkm\UmkmProductController;
use App\Http\Controllers\Umkm\UmkmProfileController;
use App\Http\Controllers\Umkm\UmkmRevenueController;
use App\Http\Controllers\Umkm\UmkmSaleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public marketplace
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('shop.catalog');
Route::get('/produk/{product:slug}', [CatalogController::class, 'show'])->name('shop.products.show');
Route::get('/kategori/{category:slug}', [CatalogController::class, 'category'])->name('shop.categories.show');
Route::inertia('/offline', 'Pwa/Offline', ['title' => 'Offline'])->name('pwa.offline');

/*
|--------------------------------------------------------------------------
| Authentication (manual — no starter kit)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Authenticated shared area
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/{id}/baca', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    /*
    |----------------------------------------------------------------------
    | Shopping (cart, wishlist, checkout, orders)
    |----------------------------------------------------------------------
    */

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.items.store');
    Route::patch('/keranjang/{cartItem}', [CartController::class, 'update'])->name('cart.items.update');
    Route::delete('/keranjang/{cartItem}', [CartController::class, 'destroy'])->name('cart.items.destroy');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    Route::get('/pesanan/{order}/kwitansi', [OrderController::class, 'receipt'])->name('orders.receipt');
    Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/{order}/selesai', [OrderController::class, 'complete'])->name('orders.complete');
    Route::post('/pesanan/{order}/bukti-pembayaran', [OrderController::class, 'storePaymentProof'])
        ->middleware('throttle:uploads')
        ->name('orders.payment-proof.store');
});

/*
|--------------------------------------------------------------------------
| UMKM member area
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:umkm_member'])
    ->prefix('umkm')
    ->name('umkm.')
    ->group(function (): void {
        Route::get('/dashboard', UmkmDashboardController::class)->name('dashboard');

        Route::get('/profil', [UmkmProfileController::class, 'show'])->name('profile.show');
        Route::get('/profil/edit', [UmkmProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profil', [UmkmProfileController::class, 'update'])->name('profile.update');

        Route::post('/dokumen', [UmkmDocumentController::class, 'store'])
            ->middleware('throttle:uploads')
            ->name('documents.store');
        Route::delete('/dokumen/{document}', [UmkmDocumentController::class, 'destroy'])->name('documents.destroy');

        Route::middleware('umkm.approved')->group(function (): void {
            Route::resource('produk', UmkmProductController::class)
                ->names('products')
                ->parameters(['produk' => 'product']);
            Route::post('/produk/{product}/ajukan', [UmkmProductController::class, 'submit'])->name('products.submit');
            Route::delete('/produk-gambar/{image}', [UmkmProductController::class, 'destroyImage'])->name('products.images.destroy');
            Route::post('/produk-gambar/{image}/utama', [UmkmProductController::class, 'setPrimaryImage'])->name('products.images.primary');
            Route::delete('/produk-dokumen/{document}', [UmkmProductController::class, 'destroyDocument'])->name('products.documents.destroy');

            Route::get('/penjualan', [UmkmSaleController::class, 'index'])->name('sales.index');
            Route::get('/pendapatan', [UmkmRevenueController::class, 'index'])->name('revenues.index');
        });
    });

/*
|--------------------------------------------------------------------------
| Website admin & super admin area
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:website_admin,super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        Route::get('/umkm', [UmkmApprovalController::class, 'index'])->name('umkm.index');
        Route::get('/umkm/{profile}', [UmkmApprovalController::class, 'show'])->name('umkm.show');
        Route::post('/umkm/{profile}/setujui', [UmkmApprovalController::class, 'approve'])->name('umkm.approve');
        Route::post('/umkm/{profile}/tolak', [UmkmApprovalController::class, 'reject'])->name('umkm.reject');
        Route::post('/umkm/{profile}/revisi', [UmkmApprovalController::class, 'requestRevision'])->name('umkm.revision');
        Route::post('/umkm-dokumen/{document}/verifikasi', [UmkmApprovalController::class, 'verifyDocument'])->name('umkm.documents.verify');

        Route::get('/verifikasi-produk', [VerificationController::class, 'index'])->name('verifications.index');
        Route::get('/verifikasi-produk/{product}', [VerificationController::class, 'show'])->name('verifications.show');
        Route::post('/verifikasi-produk/{product}/setujui', [VerificationController::class, 'approve'])->name('verifications.approve');
        Route::post('/verifikasi-produk/{product}/tolak', [VerificationController::class, 'reject'])->name('verifications.reject');
        Route::post('/verifikasi-produk/{product}/revisi', [VerificationController::class, 'requestRevision'])->name('verifications.revision');

        Route::get('/produk', [ProductManagementController::class, 'index'])->name('products.index');
        Route::get('/produk/{product}', [ProductManagementController::class, 'show'])->name('products.show');
        Route::post('/produk/{product}/publikasi', [ProductManagementController::class, 'publish'])->name('products.publish');
        Route::post('/produk/{product}/tarik-publikasi', [ProductManagementController::class, 'unpublish'])->name('products.unpublish');
        Route::post('/produk/{product}/unggulan', [ProductManagementController::class, 'toggleFeatured'])->name('products.featured');

        Route::resource('kategori', CategoryController::class)
            ->names('categories')
            ->parameters(['kategori' => 'category'])
            ->except(['show']);
    });

Route::middleware(['auth', 'role:super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('pengguna', UserManagementController::class)
            ->names('users')
            ->parameters(['pengguna' => 'user'])
            ->except(['show']);
        Route::post('/pengguna/{user}/toggle-aktif', [UserManagementController::class, 'toggleActive'])->name('users.toggle-active');

        Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-logs.index');

        Route::get('/pengaturan', [SettingController::class, 'edit'])->name('settings.edit');
        Route::patch('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
    });

/*
|--------------------------------------------------------------------------
| Finance area
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:finance,super_admin'])
    ->prefix('keuangan')
    ->name('finance.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'finance'])->name('dashboard');

        Route::get('/pembayaran', [PaymentVerificationController::class, 'index'])->name('payments.index');
        Route::get('/pembayaran/{payment}', [PaymentVerificationController::class, 'show'])->name('payments.show');
        Route::post('/pembayaran/{payment}/verifikasi', [PaymentVerificationController::class, 'verify'])->name('payments.verify');
        Route::post('/pembayaran/{payment}/tolak', [PaymentVerificationController::class, 'reject'])->name('payments.reject');

        Route::get('/transaksi', [FinancialTransactionController::class, 'index'])->name('transactions.index');
        Route::get('/invoice', [InvoiceController::class, 'index'])->name('invoices.index');

        Route::get('/pendapatan-umkm', [RevenueController::class, 'index'])->name('revenues.index');
        Route::post('/pendapatan-umkm/{revenue}/cairkan', [RevenueController::class, 'settle'])->name('revenues.settle');
    });

/*
|--------------------------------------------------------------------------
| Distribution Center area
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:dc_officer,super_admin'])
    ->prefix('dc')
    ->name('dc.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'dc'])->name('dashboard');

        Route::get('/barang-masuk', [IncomingGoodController::class, 'index'])->name('incoming.index');
        Route::get('/barang-masuk/terima', [IncomingGoodController::class, 'create'])->name('incoming.create');
        Route::post('/barang-masuk', [IncomingGoodController::class, 'store'])->name('incoming.store');

        Route::get('/barang-keluar', [OutgoingGoodController::class, 'index'])->name('outgoing.index');
        Route::get('/barang-keluar/rilis', [OutgoingGoodController::class, 'create'])->name('outgoing.create');
        Route::post('/barang-keluar', [OutgoingGoodController::class, 'store'])->name('outgoing.store');

        Route::get('/inventori', [InventoryController::class, 'index'])->name('inventories.index');
        Route::get('/inventori/{inventory}/penyesuaian', [InventoryController::class, 'adjustForm'])->name('inventories.adjust');
        Route::post('/inventori/{inventory}/penyesuaian', [InventoryController::class, 'adjust'])->name('inventories.adjust.store');

        Route::get('/pergerakan-stok', [StockMovementController::class, 'index'])->name('stock-movements.index');

        Route::resource('jadwal-distribusi', ScheduleController::class)
            ->names('schedules')
            ->parameters(['jadwal-distribusi' => 'schedule']);
        Route::post('/jadwal-distribusi/{schedule}/status', [ScheduleController::class, 'updateStatus'])->name('schedules.status');

        Route::get('/pesanan', [DcOrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [DcOrderController::class, 'show'])->name('orders.show');
        Route::post('/pesanan/{order}/kirim', [DcOrderController::class, 'ship'])->name('orders.ship');
        Route::post('/pesanan/{order}/selesai', [DcOrderController::class, 'complete'])->name('orders.complete');

        Route::resource('gudang', WarehouseController::class)
            ->names('warehouses')
            ->parameters(['gudang' => 'warehouse'])
            ->except(['show', 'destroy']);
    });

/*
|--------------------------------------------------------------------------
| Chairman area
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:chairman'])
    ->prefix('ketua')
    ->name('chairman.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'chairman'])->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| Reports (back-office)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super_admin,chairman,finance,dc_officer,website_admin'])
    ->prefix('laporan')
    ->name('reports.')
    ->group(function (): void {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/penjualan', [ReportController::class, 'sales'])->name('sales');
        Route::get('/keuangan', [ReportController::class, 'financial'])->name('financial');
        Route::get('/gudang', [ReportController::class, 'warehouse'])->name('warehouse');
        Route::get('/distribusi', [ReportController::class, 'distribution'])->name('distribution');
        Route::get('/verifikasi', [ReportController::class, 'verification'])->name('verification');
        Route::get('/umkm', [ReportController::class, 'umkm'])->name('umkm');
    });
