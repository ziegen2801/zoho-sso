FROM php:8.4-apache

# System dependencies
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    curl \
    libzip-dev \
    zip \
    && docker-php-ext-install pdo pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache rewrite
RUN a2enmod rewrite

# Install Composer (OFFICIAL & SAFE METHOD)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Apache config
COPY docker/apache/dev-site.conf /etc/apache2/sites-available/000-default.conf

# Laravel working directory
WORKDIR /var/www/html
