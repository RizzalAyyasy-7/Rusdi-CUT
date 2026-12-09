# build aset vite
FROM node:22-alpine AS assets
WORKDIR /app

# menyalin file package dan package-lock.json ke dalam container
COPY package*.json ./
RUN npm ci
# menyalin semua file ke dalam container
COPY . .
RUN npm run build

FROM php:8.5-fpm

RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev \
    && docker-php-ext-install pdo_pgsql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .
COPY --from=assets /app/public/build ./public/build
