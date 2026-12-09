# Tahap 1: build aset frontend (Vite)
FROM node:22-alpine AS assets
WORKDIR /app
COPY package*.json ./
RUN npm ci --no-audit --no-fund --prefer-offline
COPY . .
RUN npm run build

# Tahap 2: pasang dependensi PHP tanpa paket dev
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader --ignore-platform-req=ext-gd
COPY . .
RUN composer dump-autoload --no-dev --optimize

# Tahap 3: image final yang dijalankan di Railway
FROM php:8.3-cli
RUN apt-get update && apt-get install -y --no-install-recommends \
      libzip-dev libpng-dev libonig-dev libxml2-dev libjpeg-dev libfreetype6-dev unzip \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install pdo_mysql mbstring bcmath gd zip exif \
 && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && chmod -R 777 storage bootstrap/cache

EXPOSE 8080

# Jalankan migrasi database, lalu server PHP di port yang diberikan Railway
CMD sh -c "php artisan migrate --force && php -S 0.0.0.0:${PORT:-8080} -t public public/router.php"
