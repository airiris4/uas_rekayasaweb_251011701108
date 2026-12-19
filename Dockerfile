FROM php:8.3-apache

# Install system dependencies and PHP extensions required by Laravel & MySQL
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libonig-dev \
    && docker-php-ext-install pdo_mysql mbstring bcmath zip exif pcntl \
    && a2enmod rewrite \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf \
    && printf "upload_max_filesize=10M\npost_max_size=12M\nmemory_limit=256M\noutput_buffering=4096\n" > /usr/local/etc/php/conf.d/uploads.ini \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files first for better Docker layer caching
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-scripts --optimize-autoloader

# Copy application source
COPY . .

# Ensure Laravel writable directories exist before package discovery
RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs storage/app/public/cv bootstrap/cache

# Run composer post-autoload scripts (package discovery)
RUN composer dump-autoload --optimize --no-dev

# Configure startup script (normalize line endings in case built from Windows git)
COPY docker/start.sh /usr/local/bin/start.sh
RUN sed -i 's/\r$//' /usr/local/bin/start.sh && chmod +x /usr/local/bin/start.sh

# Set proper ownership and permissions
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080

CMD ["/usr/local/bin/start.sh"]
