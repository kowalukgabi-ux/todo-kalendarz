FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libicu-dev \
    postgresql-client \
    && docker-php-ext-install pdo pdo_pgsql intl opcache \
    && a2enmod rewrite

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

RUN echo "memory_limit=256M" > /usr/local/etc/php/conf.d/memory-limit.ini

COPY . .

RUN composer install --optimize-autoloader --no-interaction

RUN mkdir -p var/cache var/log && chown -R www-data:www-data var/

EXPOSE 80
