ARG PHP_VERSION=8.2
FROM php:${PHP_VERSION}-fpm

RUN apt-get update && apt-get install -y \
    git unzip pkg-config \
    libfreetype6-dev libjpeg62-turbo-dev libpng-dev \
    libicu-dev \
    libxml2-dev \
    libonig-dev \
    libzip-dev \
  && docker-php-ext-configure gd --with-freetype --with-jpeg \
  && docker-php-ext-install -j$(nproc) \
      gd intl mbstring mysqli pdo_mysql soap xml zip opcache bcmath exif \
  && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

