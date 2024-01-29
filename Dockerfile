# Use the official PHP 8.3 image as the base image
FROM php:8.3-fpm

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

# Install Composer globally
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER 1

# Set the working directory inside the container
WORKDIR /var/www/html

# Copy the application files to the container
COPY . /var/www/html

# Install Laravel dependencies
RUN composer install --no-progress --no-interaction --ignore-platform-reqs --no-autoloader --no-scripts

# Set PHP configuration options
RUN echo "upload_max_filesize = 30M" >> /usr/local/etc/php/php.ini \
    && echo "post_max_size = 30M" >> /usr/local/etc/php/php.ini

# Set the proper permissions
RUN chown -R www-data:www-data /var/www/html/ \
    && chmod -R ugo+rwx /var/www/html/storage /var/www/html/bootstrap \
    && chmod -R 777 /var/www/html/storage \
    && chmod -R 777 /var/www/html/bootstrap/cache || echo ""

# Expose port 9000 for PHP-FPM
EXPOSE 9000

# Run necessary Laravel commands
RUN php artisan migrate --force
# RUN php artisan passport:install
RUN php artisan config:clear
RUN php artisan cache:clear
RUN php artisan route:clear
# RUN php artisan db:seed

# Start PHP-FPM
CMD ["php-fpm"]

