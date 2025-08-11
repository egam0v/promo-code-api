# PHP 8.2 + Apache
FROM php:8.2-apache

# Kerakli paketlar o'rnatiladi
RUN apt-get update && apt-get install -y \
    libzip-dev zip unzip git curl libonig-dev libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql zip mbstring xml bcmath

# Composer o'rnatish
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Laravel fayllarini konteynerga nusxalash
COPY . /var/www/html

WORKDIR /var/www/html

# Laravel uchun permissions (agar kerak bo‘lsa)
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Composer dependency o‘rnatish
RUN composer install --no-dev --optimize-autoloader

# Apache rewrite moduli yoqish
RUN a2enmod rewrite

EXPOSE 80

CMD ["apache2-foreground"]
