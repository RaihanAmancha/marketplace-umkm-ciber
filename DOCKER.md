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
