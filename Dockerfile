# Base image with PHP 7.4 and Apache
FROM php:7.4-apache

# Install necessary extensions
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev \
    && docker-php-ext-install pdo pdo_mysql mysqli zip \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy application source code
COPY ./ /var/www/html/

# Configure Apache DocumentRoot to /web
WORKDIR /var/www/html/web
RUN sed -i 's|/var/www/html|/var/www/html/web|g' /etc/apache2/sites-available/000-default.conf

# Back to project root for composer
WORKDIR /var/www/html

# Install dependencies with Composer
RUN composer install --no-dev --optimize-autoloader || true

# Ensure bootstrap.php loads Composer autoload
RUN sed -i '1s|^<?php|<?php\nrequire __DIR__ . "/vendor/autoload.php";|' /var/www/html/bootstrap.php

# Copy Bootstrap from vendor to public web folders
RUN mkdir -p /var/www/html/web/css /var/www/html/web/js \
    && cp vendor/twbs/bootstrap/dist/css/bootstrap.min.css web/css/bootstrap.min.css \
    && cp vendor/twbs/bootstrap/dist/js/bootstrap.min.js web/js/bootstrap.min.js \
    && cp vendor/twbs/bootstrap/dist/js/bootstrap.js web/js/bootstrap.js

# Permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
CMD ["apache2-foreground"]
 