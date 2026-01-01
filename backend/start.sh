#!/bin/bash

# Generate Swagger documentation
php artisan l5-swagger:generate

# Start PHP-FPM in background
php-fpm -D

# Start Nginx in foreground
nginx -g 'daemon off;'
