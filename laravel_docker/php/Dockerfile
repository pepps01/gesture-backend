FROM php:8.0-apache

RUN apt-get update \
        && apt-get install -y \
            g++ \
            libicu-dev \
            libzip-dev \
            zip \
            zlib1g-dev \
            default-mysql-client \
            default-libmysqlclient-dev \
        && docker-php-ext-install \
            intl \
            opcache \
            pdo \
            pdo_mysql \
        && pecl install xdebug \
        && docker-php-ext-enable xdebug

WORKDIR /var/www/laravel_docker

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
