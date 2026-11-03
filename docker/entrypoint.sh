#!/bin/sh
# Disiapkan setiap kali container dijalankan. Tidak menjalankan migrasi atau seeder secara otomatis.
set -e
cd /var/www/html

# Folder unggahan berada di volume; pastikan strukturnya ada dan dapat ditulis Apache
mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data storage bootstrap/cache

# Tautan public/storage -> storage/app/public
if [ ! -e public/storage ]; then
    php artisan storage:link >/dev/null 2>&1 || true
fi

# Pastikan konfigurasi dibaca dari variabel lingkungan container
php artisan config:clear >/dev/null 2>&1 || true

exec "$@"
