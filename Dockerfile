FROM php:8.2-apache

# Install system dependencies
RUN apt-get update \
    && apt-get install -y git unzip libicu-dev libonig-dev libzip-dev libpng-dev libxml2-dev zlib1g-dev libjpeg-dev libfreetype6-dev

# PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql intl pcntl zip opcache gd

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy php.ini
COPY conf.d/php.ini /usr/local/etc/php/

# Copy Apache VirtualHost config for Symfony
COPY conf.d/000-default.conf /etc/apache2/sites-available/000-default.conf

# Set proper permissions for Symfony
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Expose port 80 (container)
EXPOSE 80

# Default command
CMD ["apache2-foreground"]
