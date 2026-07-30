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
    && docker-php-ext-install pdo pdo_sqlite mbstring exif pcntl bcmath gd

# Instal Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

# Copy hasil build dari stage frontend ke folder public
COPY --from=frontend /app/public/build ./public/build

# Instal dependensi PHP
RUN composer install --no-dev --optimize-autoloader

# Setup environment & SQLite
RUN cp .env.example .env
RUN touch database/database.sqlite
RUN php artisan key:generate
RUN php artisan migrate --force

EXPOSE 8000

CMD php artisan serve --host=0.0.0.0 --port=8000
