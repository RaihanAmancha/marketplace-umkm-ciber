# Menjalankan CIBER Depok dengan Docker

Cara ini menjalankan aplikasi beserta basis datanya di dalam Docker. PHP, Composer, Node.js, dan MySQL tidak perlu dipasang terpisah. Cara instalasi biasa (XAMPP atau Laravel Herd) pada buku manual tetap berlaku dan tidak diubah oleh berkas-berkas ini.

## Isi konfigurasi

| Berkas | Fungsi |
|---|---|
| `Dockerfile` | Membangun image aplikasi: PHP 8.4 + Apache, paket dari `composer.lock` (Laravel 12.62.0), aset tampilan dibangun dengan Node.js 24 LTS. |
| `docker-compose.yml` | Menjalankan empat layanan: `app` (website), `db` (MariaDB 10.11), `scheduler` (pesanan kedaluwarsa tiap 15 menit), dan `queue` (antrean pekerjaan). |
| `docker/entrypoint.sh` | Menyiapkan folder unggahan dan tautan `public/storage` setiap kali container dinyalakan. |
| `.dockerignore` | Mencegah `.env`, `vendor`, `node_modules`, log, dan berkas unggahan lokal ikut masuk ke image. |

Data basis data dan berkas unggahan disimpan di volume Docker (`db_data` dan `storage_app`), sehingga tidak hilang ketika container dihentikan.

## Kebutuhan

- Docker Desktop untuk Windows (dengan WSL 2), atau Docker Engine di Linux.
- Port 8000 di komputer belum dipakai aplikasi lain.

## Instalasi pertama (basis data bersih)

Jalankan dari folder aplikasi (yang berisi `docker-compose.yml`).

1. Buat berkas `.env` dari contoh, lalu buka dengan editor teks.

   ```powershell
   Copy-Item .env.example .env
   ```

   Pastikan nilai berikut. Pengaturan basis data tidak perlu diisi karena sudah diatur oleh `docker-compose.yml`.

   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

   Opsional, tambahkan baris berikut di bagian akhir `.env` untuk mengganti sandi basis data bawaan Docker:

   ```env
   CIBER_DB_PASSWORD=sandi_basis_data_yang_kuat
   CIBER_DB_ROOT_PASSWORD=sandi_root_yang_kuat
   ```

2. Bangun image dan buat kunci aplikasi. Salin keluaran perintah kedua (diawali `base64:`) ke baris `APP_KEY=` di `.env`.

   ```powershell
   docker compose build
   docker compose run --rm --no-deps app php artisan key:generate --show
   ```

3. Nyalakan semua layanan.

   ```powershell
   docker compose up -d
   ```

   Layanan `queue` dan `scheduler` dapat berulang kali menyala ulang sampai langkah 4 selesai, karena tabelnya belum ada. Hal ini normal.

4. Buat tabel dan data awal, **satu kali saja** pada basis data yang masih kosong. Perintah ini tidak membuat data contoh.

   ```powershell
   docker compose exec app php artisan migrate --force
   docker compose exec app php artisan db:seed --class=RoleSeeder --force
   docker compose exec app php artisan db:seed --class=UserSeeder --force
   docker compose exec app php artisan db:seed --class=CategorySeeder --force
   docker compose exec app php artisan db:seed --class=WarehouseSeeder --force
   docker compose exec app php artisan db:seed --class=SettingSeeder --force
   ```

5. Buka **http://127.0.0.1:8000** di browser. Login memakai akun pengelola pada buku manual, lalu **segera ganti kata sandi kelima akun pengelola** (kata sandi awalnya `password`).

## Mengaktifkan email lupa kata sandi (Gmail)

Bawaannya `MAIL_MAILER=log`, sehingga email lupa kata sandi hanya dicatat di log dan tidak benar-benar terkirim. Untuk mengirim email sungguhan, gunakan akun Gmail khusus CIBER (bukan akun pribadi).

1. Masuk ke akun Google CIBER, buka **Kelola Akun Google → Keamanan**, lalu aktifkan **Verifikasi 2 Langkah**.
2. Masih di **Keamanan**, buka **Sandi aplikasi** (App passwords), buat sandi baru dengan nama `Website CIBER`, lalu salin 16 huruf yang muncul.
3. Isi baris berikut di `.env` (ganti alamat Gmail dan sandi aplikasinya; tulis sandi tanpa spasi):

   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=akun.ciber@gmail.com
   MAIL_PASSWORD=sandiaplikasi16huruf
   MAIL_FROM_ADDRESS="akun.ciber@gmail.com"
   ```

   `MAIL_FROM_ADDRESS` harus sama dengan akun Gmail yang dipakai, karena Gmail tidak mengizinkan pengirim lain.

4. Terapkan perubahan:

   ```powershell
   docker compose up -d --force-recreate app scheduler queue
   ```

5. Uji: buka halaman **Lupa kata sandi?** di halaman login, masukkan email akun yang terdaftar, lalu periksa kotak masuk (dan folder Spam).

Catatan:

- Isi email lupa kata sandi berbahasa Indonesia dan tautannya berlaku 60 menit.
- `APP_URL` (atau `CIBER_APP_URL`) harus berisi alamat website yang sebenarnya, karena tautan di email dibuat dari alamat itu.
- Akun Gmail biasa dibatasi sekitar 500 email per hari, cukup untuk keperluan lupa kata sandi.
- Jika kata sandi akun Google diganti, sandi aplikasi ikut tidak berlaku. Buat sandi aplikasi baru dan perbarui `.env`.
- `NOTIFICATION_MAIL_ENABLED=true` hanya diperlukan bila notifikasi pesanan juga ingin dikirim lewat email; email lupa kata sandi tidak memerlukannya.
- Jangan memasukkan sandi aplikasi ke GitHub. Simpan hanya di `.env` di server.

## Pemakaian sehari-hari

| Keperluan | Perintah |
|---|---|
| Menyalakan | `docker compose up -d` |
| Menghentikan | `docker compose down` |
| Melihat status | `docker compose ps` |
| Melihat log website | `docker compose logs -f app` |
| Menerapkan perubahan kode | `docker compose up -d --build` |

Jangan menambahkan `-v` pada `docker compose down`, karena opsi itu menghapus volume basis data dan berkas unggahan.

## Pencadangan basis data

```powershell
docker compose exec db sh -c 'mariadb-dump -u root -p"$MARIADB_ROOT_PASSWORD" --single-transaction "$MARIADB_DATABASE"' > cadangan_ciber.sql
```

## Catatan

- Port lain dapat dipakai dengan menambahkan `CIBER_PORT=8080` dan `CIBER_APP_URL=http://127.0.0.1:8080` ke `.env`. `CIBER_APP_URL` harus sama dengan alamat yang dibuka di browser agar foto produk tampil.
- Jangan menjalankan `migrate:fresh`, `db:wipe`, atau seeder data contoh (`DemoDataSeeder`, `DemoKampusSeeder`) pada basis data yang sudah dipakai.
- Konfigurasi ini untuk pemakaian lokal atau jaringan internal. Penggunaan sebagai website publik memerlukan HTTPS dan pengamanan server tersendiri.
- Bila Docker Hub menolak unduhan karena batas permintaan, image dasar dapat diambil dari mirror: `docker compose build --build-arg REGISTRY=mirror.gcr.io/library/`.
