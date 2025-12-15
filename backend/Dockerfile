FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    nginx

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy application files
COPY . .

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Create necessary directories and set permissions
RUN mkdir -p storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/logs \
    storage/api-docs \
    bootstrap/cache && \
    chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache && \
    chmod -R 775 /var/www/storage /var/www/bootstrap/cache
    
# Copy nginx configuration
COPY nginx.conf /etc/nginx/sites-available/default

# Generate Swagger docs AFTER setting permissions
RUN php artisan l5-swagger:generate && \
    chown -R www-data:www-data /var/www/storage/api-docs && \
    chmod -R 775 /var/www/storage/api-docs

# Expose port
EXPOSE 8080

# Start script
CMD php-fpm -D && nginx -g 'daemon off;'
