# Image aplikasi Sistem Informasi Marketplace Komunitas UMKM CIBER Depok
# PHP 8.4 + Apache, Laravel 12 (versi dikunci oleh composer.lock), aset dibangun dengan Node.js 24 LTS.
# REGISTRY boleh diisi mirror Docker Hub, misalnya: --build-arg REGISTRY=mirror.gcr.io/library/
ARG REGISTRY=

# ---------- 1. Bangun aset tampilan (Vite + Tailwind) ----------
FROM ${REGISTRY}node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY . .
RUN npm run build

# ---------- 2. Composer (hanya diambil berkas programnya) ----------
FROM ${REGISTRY}composer:2 AS composer

# ---------- 3. Aplikasi ----------
FROM ${REGISTRY}php:8.4-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libicu-dev unzip \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j"$(nproc)" pdo_mysql zip gd intl bcmath exif \
 && a2enmod rewrite \
 && rm -rf /var/lib/apt/lists/*

# Document root Apache diarahkan ke folder public Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
 && printf '<Directory ${APACHE_DOCUMENT_ROOT}>\n    AllowOverride All\n</Directory>\n' > /etc/apache2/conf-available/laravel.conf \
 && a2enconf laravel \
 && sed -i 's|^Alias /icons/|# Alias /icons/|' /etc/apache2/mods-available/alias.conf \
 && { echo 'upload_max_filesize=10M'; echo 'post_max_size=12M'; echo 'memory_limit=256M'; } > /usr/local/etc/php/conf.d/ciber.ini

COPY --from=composer /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

# Paket PHP sesuai composer.lock (tanpa paket pengembangan)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --no-autoloader --prefer-dist

# Sumber aplikasi + hasil build aset
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer dump-autoload --optimize --no-dev \
 && php artisan package:discover --ansi \
 && chmod -R u+rwX,go+rX /var/www/html \
 && mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
 && chown -R www-data:www-data storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/ciber-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/ciber-entrypoint && chmod +x /usr/local/bin/ciber-entrypoint

EXPOSE 80
ENTRYPOINT ["ciber-entrypoint"]
CMD ["apache2-foreground"]
