FROM php:8.4-apache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/php/front-controller.conf /etc/apache2/conf-available/front-controller.conf

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

RUN sed -ri 's!/var/www/html!/var/www/project/public!g' /etc/apache2/sites-available/*.conf \
    && a2enconf front-controller

WORKDIR /var/www/project
