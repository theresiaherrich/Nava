
# ===================================
# STAGE 1: BUILD FRONTEND
# ===================================
FROM node:22-bookworm-slim AS frontend

WORKDIR /app

COPY package*.json ./

RUN npm ci

COPY . .

RUN npm run build


# ===================================
# STAGE 2: BUILD LARAVEL BACKEND
# ===================================
FROM dunglas/frankenphp:php8.3

RUN install-php-extensions \
    gd \
    pdo_mysql \
    mbstring \
    xml \
    curl \
    zip \
    bcmath \
    intl

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN composer install \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# Copy hasil build frontend
COPY --from=frontend /app/public/build ./public/build

RUN mkdir -p storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache \
    storage/logs \
    bootstrap/cache

RUN chmod -R 775 storage bootstrap/cache

# Gunakan Caddyfile khusus Railway
COPY Caddyfile /etc/caddy/Caddyfile

EXPOSE 80
