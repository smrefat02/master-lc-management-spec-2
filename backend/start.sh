#!/bin/bash

# Fix ownership - www-data user needs to own storage
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Set proper permissions
chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Generate Swagger documentation
php artisan l5-swagger:generate

echo " Swagger documentation generated!"

# Start PHP-FPM in background
php-fpm -D

# Start Nginx in foreground
nginx -g 'daemon off;'
