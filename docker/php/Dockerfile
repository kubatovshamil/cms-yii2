# PHP 7.4 is the last version that satisfies every locked dependency:
# doctrine/lexer ^7.2, codeception <8.0 and Yii 2.0.35.
FROM php:7.4-fpm-bullseye

# Debian 11 (bullseye) is archived, so the regular mirrors return 404s.
# Use the archive mirror and don't fail on expired Release files.
RUN sed -i 's|http://deb.debian.org|http://archive.debian.org|g; /bullseye-updates/d' /etc/apt/sources.list \
    && echo 'Acquire::Check-Valid-Until "false";' > /etc/apt/apt.conf.d/99no-check-valid-until \
    && apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libxml2-dev \
        libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        curl \
        gd \
        intl \
        mbstring \
        opcache \
        pdo_mysql \
        soap \
        zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Composer 2.7 still supports PHP 7.4.
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
