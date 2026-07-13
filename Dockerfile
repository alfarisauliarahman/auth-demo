# syntax=docker/dockerfile:1

# ---- Stage 1: build front-end assets with Vite ----
FROM node:20-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# ---- Stage 2: PHP runtime ----
FROM php:8.3-cli

# System deps + PHP extensions (sqlite for the database)
RUN apt-get update \
    && apt-get install -y --no-install-recommends libsqlite3-dev unzip git \
    && docker-php-ext-install pdo pdo_sqlite \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies first (better layer caching)
COPY composer.json composer.lock ./
RUN composer install --optimize-autoloader --no-dev --no-interaction --no-scripts

# App source + built assets
COPY . .
COPY --from=assets /app/public/build ./public/build

# Finalize autoloader and package discovery now that all source is present
RUN composer dump-autoload --optimize --no-interaction \
    && php artisan package:discover --ansi || true

RUN chmod +x ./render-start.sh

EXPOSE 10000
CMD ["./render-start.sh"]
