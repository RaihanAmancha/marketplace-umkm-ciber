# CIBER Distribution Center Marketplace

Progressive Web Application (PWA) untuk UMKM CIBER Kota Depok — menggabungkan **marketplace**, **distribution center / manajemen gudang**, **verifikasi produk**, **manajemen keuangan otomatis**, **pembayaran QRIS**, dan **sistem pelaporan** dalam satu aplikasi.

Dibangun dengan **Laravel 12**, **Inertia.js (`@inertiajs/react`) + React 19**, **Tailwind CSS v4**, **shadcn/ui (Base UI)**, dan **Motion (`motion/react`)**, dengan arsitektur **Repository Pattern + Service Layer**.

---

## Fitur Utama

| Modul | Deskripsi |
|---|---|
| Autentikasi | Manual auth (tanpa starter kit), remember me, lupa password, verifikasi email siap pakai, RBAC 7 peran |
| UMKM | Registrasi usaha, profil bisnis, unggah dokumen legalitas, alur persetujuan admin |
| Produk | CRUD produk oleh UMKM, galeri gambar, dokumen sertifikasi, alur verifikasi: draf → verifikasi → disetujui → kirim ke DC → diterima DC → publikasi |
| Distribution Center | Barang masuk/keluar, inventori multi-gudang, penyesuaian stok, buku besar pergerakan stok, jadwal distribusi |
| Marketplace | Katalog, pencarian & filter, wishlist, keranjang, checkout, riwayat pesanan |
| Pembayaran | QRIS statis (unggah bukti → verifikasi keuangan), arsitektur gateway siap Midtrans/Tripay/Xendit |
| Keuangan | Transaksi, kwitansi, dan pendapatan UMKM dibuat **otomatis** oleh sistem — tim keuangan hanya memverifikasi |
| Laporan | 6 laporan (penjualan, keuangan, gudang, distribusi, verifikasi, UMKM) dengan ekspor PDF & Excel |
| Notifikasi | Database notification + siap email & push |
| Audit Log | Login/logout, perubahan produk, verifikasi pembayaran, perubahan stok, ekspor laporan, dll. |
| PWA | Manifest, service worker (offline cache, background sync scaffold), installable, responsif, dark mode |
| REST API | `/api/v1` dengan token Sanctum (siap aplikasi mobile) |

## Peran Pengguna

1. **Super Admin** — akses penuh seluruh sistem
2. **Ketua (Chairman)** — dashboard statistik & laporan
3. **Keuangan (Finance)** — verifikasi pembayaran, transaksi, pencairan pendapatan UMKM
4. **Petugas DC** — gudang, barang masuk/keluar, jadwal distribusi, pemrosesan pesanan
5. **Admin Website** — persetujuan UMKM, verifikasi & publikasi produk, kategori
6. **Anggota UMKM** — kelola profil usaha, produk, pantau penjualan & pendapatan
7. **Pelanggan** — belanja di marketplace

## Kebutuhan Sistem

- PHP ≥ 8.2 (ekstensi: pdo_mysql, mbstring, openssl, fileinfo, curl, gd, zip, intl)
- MySQL 8 / MariaDB 10.4+
- Composer 2, Node.js 20+

## Instalasi

```bash
composer install
cp .env.example .env          # lalu sesuaikan kredensial database
php artisan key:generate
php artisan migrate --seed    # seeder membuat akun per peran + data demo
php artisan storage:link
npm install
npm run build                 # atau: npm run dev
php artisan serve
```

### Menjalankan dengan Laravel Herd (Windows/Mac)

```bash
cd marketplace-umkm-ciber
herd link ciber-dc
```

Aplikasi tersedia di `http://ciber-dc.test`. Database tetap menggunakan MySQL/MariaDB pada `127.0.0.1:3306` sesuai `.env` (Herd Pro menyediakan layanan MySQL bawaan; alternatifnya jalankan MariaDB XAMPP).

### Scheduler (kedaluwarsa pesanan otomatis)

```bash
php artisan schedule:work
```

Perintah `orders:expire-overdue` berjalan tiap 15 menit untuk membatalkan pesanan yang melewati jatuh tempo invoice dan mengembalikan stok.

## Akun Bawaan (Seeder)

| Peran | Email | Kata Sandi |
|---|---|---|
| Super Admin | superadmin@ciberdepok.id | password |
| Ketua | ketua@ciberdepok.id | password |
| Keuangan | keuangan@ciberdepok.id | password |
| Petugas DC | dc@ciberdepok.id | password |
| Admin Website | admin@ciberdepok.id | password |
| UMKM (demo) | umkm.dapur@demo.ciberdepok.id | password |
| Pelanggan (demo) | pelanggan@demo.ciberdepok.id | password |

> Ganti seluruh kata sandi sebelum deployment produksi.

## Pengujian

```bash
php artisan test
```

45 pengujian (186 assertions, unit + feature) mencakup autentikasi, RBAC, alur verifikasi produk, checkout, dan rantai otomasi verifikasi pembayaran.

## Arsitektur

```
app/
├── Enums/            # Status workflow (produk, pesanan, pembayaran, dll.)
├── Events/           # OrderPlaced, PaymentVerified, ProductStatusChanged, ...
├── Listeners/        # Otomasi: catatan keuangan, rilis stok, notifikasi, audit
├── Payments/         # PaymentGatewayManager + driver QRIS/Midtrans/Tripay/Xendit
├── Policies/         # Otorisasi granular per model
├── Repositories/     # Contracts + implementasi Eloquent (Repository Pattern)
├── Services/         # Logika bisnis (Checkout, Inventory, FinanceAutomation, ...)
└── Http/             # Controllers per area, FormRequest, Middleware RBAC
```

**Alur otomasi pembayaran:** verifikasi oleh keuangan → event `PaymentVerified` → listener membuat transaksi keuangan + kwitansi + pendapatan UMKM (potong biaya platform), merilis stok gudang (barang keluar + buku besar), mengirim notifikasi, dan menulis audit log — semuanya dalam satu transaksi database.

## Konfigurasi Pembayaran

QRIS statis dikonfigurasi dari **Admin → Pengaturan** (unggah gambar QRIS). Untuk gateway API, isi kredensial pada `.env` lalu ubah `PAYMENT_GATEWAY`:

```env
PAYMENT_GATEWAY=midtrans   # qris_static | midtrans | tripay | xendit
MIDTRANS_SERVER_KEY=...
```

## Lisensi

Dikembangkan untuk CIBER Kota Depok. Kerangka kerja Laravel berlisensi [MIT](https://opensource.org/licenses/MIT).
