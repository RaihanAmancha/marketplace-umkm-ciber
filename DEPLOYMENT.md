# Panduan Deployment — CIBER Distribution Center

Aplikasi ini **Laravel 12 (PHP 8.2+)** dengan **MySQL**, jadi memerlukan hosting yang menjalankan PHP dan database.
Aplikasi ini **tidak dapat** di-deploy ke GitHub Pages (hanya file statis) maupun Vercel (dirancang untuk JavaScript/Next.js, penyimpanan file bersifat sementara).

Repository: https://github.com/RaihanAmancha/web-UMKM-Depok-Ciber

---

## Kebutuhan minimum server

| Komponen | Kebutuhan |
|---|---|
| PHP | 8.2 atau lebih baru |
| Ekstensi PHP | `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `gd`, `zip`, `intl` |
| Database | MySQL 8 / MariaDB 10.4+ |
| Node.js | 20+ (hanya saat build aset) |
| Document root | folder **`public/`** — bukan root project |
| Penyimpanan | disk permanen untuk unggahan (foto produk, bukti bayar, dokumen UMKM) |

---

## Deployment ke Laravel Cloud

### 1. Buat aplikasi

1. Buka **https://cloud.laravel.com** lalu **Sign in with GitHub**.
2. Buat aplikasi baru dan pilih repository **`RaihanAmancha/web-UMKM-Depok-Ciber`**, branch **`main`**.
3. Pilih region terdekat (untuk Indonesia: **Singapore**).

### 2. Tambahkan database

Tambahkan **MySQL** pada aplikasi tersebut. Variabel `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` akan diisi otomatis oleh platform — jangan diisi manual.

### 3. Environment variables

Isi minimal berikut (sisanya lihat `.env.example`):

```env
APP_NAME="CIBER Distribution Center"
APP_ENV=production
APP_DEBUG=false
APP_KEY=            # generate; jangan dikosongkan
APP_URL=https://<domain-aplikasi-anda>

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public

PAYMENT_GATEWAY=qris_static
PAYMENT_INVOICE_TTL_HOURS=24
PAYMENT_PLATFORM_FEE_PERCENT=5
```

`APP_KEY` bisa dibuat lokal dengan `php artisan key:generate --show`, lalu salin nilainya (format `base64:...`).

### 4. Build commands

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

### 5. Deploy commands (dijalankan setiap rilis)

```bash
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 6. Seeder — WAJIB dijalankan sekali saat deploy pertama

Tanpa ini tabel `roles` kosong dan **tidak ada satu pun akun yang bisa login**:

```bash
php artisan db:seed --force
```

Seeder ini membuat: 7 peran, 5 akun back-office, 6 kategori, 1 gudang DC, dan pengaturan awal.
Data demo (UMKM & produk contoh) **tidak** ikut dibuat di `APP_ENV=production` — hanya berjalan di `local`/`development`.

### 7. Scheduler (opsional)

Agar pesanan yang melewati jatuh tempo otomatis dibatalkan dan stoknya dikembalikan, jadwalkan tiap menit:

```bash
php artisan schedule:run
```

---

## ⚠️ WAJIB dilakukan segera setelah deploy pertama

### 1. Ganti semua password bawaan

Seeder membuat akun dengan password **`password`**. Begitu aplikasi bisa diakses publik, ini **lubang keamanan serius**. Segera login sebagai Super Admin lalu ganti password seluruh akun berikut:

| Peran | Email |
|---|---|
| Super Admin | superadmin@ciberdepok.id |
| Ketua | ketua@ciberdepok.id |
| Keuangan | keuangan@ciberdepok.id |
| Petugas DC | dc@ciberdepok.id |
| Admin Website | admin@ciberdepok.id |

### 2. Pastikan `APP_DEBUG=false`

Jika `true`, pesan error akan membocorkan konfigurasi dan struktur internal aplikasi ke publik.

### 3. Unggah gambar QRIS

Masuk sebagai Super Admin → **Pengaturan** → unggah gambar QRIS resmi CIBER, agar halaman pembayaran menampilkan kode QR yang benar-benar bisa dipindai.

### 4. Penyimpanan file unggahan

Aplikasi menyimpan unggahan ke disk `public` (`storage/app/public`). Jika platform menggunakan filesystem sementara (*ephemeral*), file akan hilang setiap kali redeploy. Solusinya: sediakan object storage S3-compatible, lalu ubah `FILESYSTEM_DISK=s3` dan isi variabel `AWS_*`.

### 5. Email

Bawaan `MAIL_MAILER=log` — email tidak benar-benar terkirim, hanya dicatat ke log. Agar email lupa kata sandi dan verifikasi email terkirim, isi pengaturan SMTP (contoh Gmail ada di `DOCKER.md`, bagian "Mengaktifkan email lupa kata sandi (Gmail)"). `NOTIFICATION_MAIL_ENABLED=true` hanya diperlukan bila notifikasi pesanan juga ingin dikirim lewat email.

---

## Alternatif hosting lain

| Platform | Catatan |
|---|---|
| **Railway** | Laravel + MySQL sekali klik, deploy dari GitHub. Kredit trial gratis, lalu berbayar. |
| **Hosting cPanel** (Niagahoster, Rumahweb, dll.) | Umum dipakai untuk skripsi. Set document root ke `public/`, unggah `vendor/` atau jalankan Composer di server. |
| **InfinityFree / 000webhost** | Gratis + MySQL, unggah manual via FTP. Ada batasan sumber daya. |
| **ngrok** | Bukan hosting permanen — membuat URL publik sementara ke aplikasi di laptop. Praktis untuk demo saat sidang. |
