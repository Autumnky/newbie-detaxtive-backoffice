# syntax=docker/dockerfile:1

# --- Stage 1: ฐาน PHP 8.4 + Apache + Extensions ---
FROM php:8.4-apache AS php-base
WORKDIR /var/www/html

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libzip-dev libicu-dev libpq-dev \
    && docker-php-ext-configure zip \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql pdo_mysql bcmath zip intl opcache \
    && a2enmod rewrite \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# ชี้โฟลเดอร์หน้าเว็บ Apache ไปที่ /public ของ Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# ดึง Composer 2 มาติดไว้ใน Container
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# --- Stage 2: โหมดพัฒนาในเครื่อง (Local Dev) ---
FROM php-base AS dev
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
EXPOSE 80
CMD ["apache2-foreground"]

# --- Stage 3: Build หน้าเว็บ Vue (ใช้ตอนขึ้น Render) ---
FROM node:22-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY public ./public
COPY vite.config.* ./
RUN npm run build

# --- Stage 4: โหมดใช้งานจริง (Render Production) ---
FROM php-base AS production
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

COPY . .
COPY --from=frontend /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev \
    && sed -i 's/\r$//' docker/start.sh \
    && chmod +x docker/start.sh \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80
CMD ["docker/start.sh"]