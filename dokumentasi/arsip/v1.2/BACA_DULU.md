# Dokumentasi Sistem Informasi Marketplace Komunitas UMKM CIBER Depok

Penyusun: Muhammad Raihan Amancha Pratama, NPM 4522210065. Versi 1.2, 2 November 2026.

## Berkas dalam folder ini

- **Buku Manual Instalasi dan Pengoperasian CIBER Depok.pdf**: panduan lengkap untuk dibaca dan dicetak.
- **Buku Manual Instalasi dan Pengoperasian CIBER Depok.docx**: salinan buku yang dapat diedit.
- **BACA_DULU.md**: petunjuk singkat ini.
- **gambar/**: gambar yang digunakan pada buku manual. Berkas 01 sampai 06 merupakan tangkapan layar situs resmi, berkas 07 merupakan diagram alur pemasangan, sedangkan berkas 08 sampai 10 merupakan ilustrasi PowerShell, bukan hasil tangkapan dari komputer pelaksana.

## Kalau website sudah pernah dipasang

Tidak perlu memasang PHP atau mengisi data awal lagi.

Petunjuk lengkap untuk instalasi yang sudah tersedia berada pada **halaman 20** buku manual.

1. Aktifkan layanan MySQL yang digunakan aplikasi. Jika memakai XAMPP, tekan **Start** pada **MySQL**.
2. Buka PowerShell dan jalankan:

```powershell
Set-Location 'C:\Users\raiha\ciber-dc'
php artisan serve --host=127.0.0.1 --port=8000
```

3. Biarkan terminal terbuka. Buka **http://127.0.0.1:8000** di browser. Halaman login: **http://127.0.0.1:8000/login**.
4. Hentikan server dengan **Ctrl+C** setelah selesai.

Pada komputer lain, sesuaikan lokasi folder. Jika situs sudah berjalan melalui Laravel Herd, gunakan alamat Herd dan konfigurasi yang ada; tidak perlu menjalankan server Artisan bersamaan. Jangan mengganti konfigurasi `.env` yang berfungsi hanya untuk mengikuti contoh instalasi baru.

Jika fitur antrean digunakan, jalankan `php artisan queue:work --tries=1 --timeout=60` di terminal terpisah pada folder aplikasi. Tugas terjadwal dijalankan melalui `php artisan schedule:work` di terminal terpisah. Scheduler dapat mengubah status pesanan kedaluwarsa dan stok; jalankan hanya pada basis data yang memang hendak dioperasikan.

## Kalau dipasang pada komputer baru

Ikuti manual lengkap mulai halaman 4. Urutannya: pengenalan lingkungan Laravel, PHP, Composer, Node.js, MySQL/MariaDB, Laravel Installer, folder sumber, basis data latihan baru, `.env`, paket Laravel dan PHP, kunci aplikasi, migrasi dan data awal, tautan penyimpanan, build tampilan, lalu server lokal.

### Laravel Installer dan proyek baru

- **Halaman 11** menjelaskan pemasangan Laravel Installer dengan `composer global require laravel/installer`, pengaturan Path, dan pemeriksaan `laravel --version`.
- **Halaman 13** merupakan latihan opsional membuat **proyek Laravel 12 baru** pada folder terpisah bernama `ciber-latihan`, menggunakan `composer create-project "laravel/laravel:^12.0" ciber-latihan` dari folder induk. Ikuti prasyarat SQLite dan langkah lengkap di buku.
- **Untuk website CIBER yang sudah ada**, lanjutkan ke **halaman 14**. `composer install` memasang Laravel dan paket CIBER dari berkas kunci. Tidak perlu membuat proyek kosong terlebih dahulu.
- **Jangan menjalankan `laravel new ciber-dc` atau menimpa sumber CIBER dengan kerangka Laravel baru.** Proyek kosong belum memiliki fitur marketplace CIBER.

Laravel Installer adalah alat pembuat proyek, sedangkan Laravel Framework merupakan paket di dalam proyek. Nomor versi keduanya tidak sama. Periksa versi kerangka aplikasi dengan `php artisan --version` setelah paketnya terpasang.

- Panduan menggunakan **PHP 8.4**. Berkas kunci saat ini membatasi PHP pada rentang **8.2 sampai sebelum 8.5**.
- Gunakan **Node.js 24 LTS** dan Composer 2. `.nvmrc` proyek berisi 26; jangan menjalankan pengalih versi secara otomatis jika mengikuti pilihan Node 24 dalam buku.
- Gunakan `composer install` dan `npm.cmd ci` agar mengikuti versi pada berkas kunci.
- Contoh instalasi pertama memakai basis data terpisah bernama `ciber_dc_manual`.
- `.env.example` proyek berawal dari konfigurasi production; sesuaikan menjadi local untuk data latihan.

## Pengamanan data

**Jangan menjalankan `migrate:fresh`, `migrate:refresh`, `db:wipe`, atau mengulang seeder pada basis data lama untuk sekadar membuka website.** Seeder dapat mengganti kembali kata sandi akun bawaan dan memperbarui atau menambah data contoh. Jangan membuat ulang `APP_KEY` pada instalasi lama.

Kata sandi bawaan pada manual hanya untuk demonstrasi lokal setelah seeding baru. Ganti semua kata sandi bawaan sebelum aplikasi digunakan di luar demonstrasi pribadi. Jangan membagikan `.env`, log, dump basis data nyata, dokumen anggota, atau kunci API bersama dokumentasi umum.

Panduan ini merupakan petunjuk pelaksanaan, bukan pernyataan bahwa seluruh fitur dan perangkat telah diuji. Kolom pemeriksaan pada buku diisi sesuai hasil nyata oleh pelaksana.

Versi sebelumnya disimpan di subfolder `arsip/v1.0` dan `arsip/v1.1`. Gunakan berkas Word dan PDF pada folder dokumentasi utama sebagai versi terbaru.
