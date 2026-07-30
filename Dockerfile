# 1. Stage untuk Build Assets Frontend (Vite/NPM)
FROM node:20 AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# 2. Stage untuk PHP 8.4 & Laravel
FROM php:8.4-cli

# Instal dependensi sistem & SQLite
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev zip unzip sqlite3 libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite mbstring exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Instal Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy seluruh source code
COPY . .

# Copy hasil build dari stage frontend ke folder public
COPY --from=frontend /app/public/build ./public/build

# Instal dependensi PHP (Vendor)
RUN composer install --no-dev --optimize-autoloader

# Atur permission folder storage & cache agar Laravel tidak Error 500
RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8000

# Buat file database SQLite jika belum ada, jalankan migrasi, lalu nyalakan server
CMD touch database/database.sqlite && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000
