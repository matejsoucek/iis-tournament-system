FROM php:8.4-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libzip-dev libpng-dev unzip mariadb-client \
 && docker-php-ext-install pdo_mysql mysqli zip gd opcache \
 && a2enmod rewrite \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY php.ini /usr/local/etc/php/conf.d/zz-eva.ini
COPY apache.conf /etc/apache2/conf-enabled/iis.conf

WORKDIR /var/www/app
