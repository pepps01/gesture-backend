# Use the official PHP 8.3 image as the base image
FROM php:8.3-fpm

# Set the working directory inside the container
WORKDIR /var/www/html

# Install dependencies
RUN apt-get update && \
    apt-get install -y \
    git \
    unzip \
    libzip4 \
    libzip-dev \
    && docker-php-ext-install zip pdo pdo_mysql

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# # Install Composer globally
# RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER 1

# Copy the application files to the container
COPY . /var/www/html

# Install Laravel dependencies
RUN composer install --no-progress --no-interaction --prefer-dist

# Set the proper permissions
RUN chown -R www-data:www-data /var/www/html/ \
    && chmod -R ugo+rwx /var/www/html/storage /var/www/html/bootstrap \
    && chmod -R 777 /var/www/html/storage \
    && chmod -R 777 /var/www/html/bootstrap/cache || echo ""

# Expose port 9000 for PHP-FPM
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]
