FROM php:8.2-fpm

# Install system dependencies, Nginx, and SQLite
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libsqlite3-dev \
    zip \
    unzip \
    nginx \
    sqlite3 \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions including pdo_sqlite
RUN docker-php-ext-install pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy application files
COPY . /var/www

# Install dependencies
RUN composer install --optimize-autoloader --no-dev

# Create required Laravel storage directories and database folder
RUN mkdir -p storage/framework/{sessions,views,cache} \
    && mkdir -p storage/logs \
    && mkdir -p storage/api-docs \
    && mkdir -p bootstrap/cache \
    && mkdir -p database

# Create SQLite database file
RUN touch database/database.sqlite

# Set permissions FIRST - BEFORE running artisan commands
RUN chown -R www-data:www-data /var/www \
    && chmod -R 775 storage bootstrap/cache database

# NOW run migrations and generate Swagger (with proper permissions)
RUN php artisan migrate --force || echo "Migration skipped" \
    && php artisan l5-swagger:generate || echo "Swagger will generate at runtime"

# Configure Nginx with increased body size limit
RUN echo 'server { \n\
    listen 8000; \n\
    root /var/www/public; \n\
    index index.php index.html; \n\
    client_max_body_size 20M; \n\
    location / { \n\
        try_files $uri $uri/ /index.php?$query_string; \n\
    } \n\
    location ~ \.php$ { \n\
        fastcgi_pass 127.0.0.1:9000; \n\
        fastcgi_index index.php; \n\
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; \n\
        include fastcgi_params; \n\
    } \n\
}' > /etc/nginx/sites-available/default

# Expose port 8000
EXPOSE 8000

# Start PHP-FPM and Nginx
CMD php-fpm -D && nginx -g 'daemon off;'
