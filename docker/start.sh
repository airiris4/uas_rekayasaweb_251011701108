#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on Railway's dynamic PORT and serve /public
cat <<EOF > /etc/apache2/ports.conf
Listen ${PORT}
EOF

cat <<EOF > /etc/apache2/sites-available/000-default.conf
<VirtualHost *:${PORT}>
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/error.log
    CustomLog \${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

# Ensure required storage subdirectories exist and are writable
mkdir -p /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/logs \
         /var/www/html/storage/app/public/cv \
         /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Recreate public/storage symlink cleanly
rm -rf /var/www/html/public/storage
php artisan storage:link || true

# Cache configuration and views for production (skip route:cache due to closure routes)
php artisan config:clear || true
php artisan config:cache || true
php artisan view:cache || true

# Run pending migrations gracefully (safe even before or after importing SQL dump)
php artisan migrate --force || true

# Ensure www-data owns any cache/log files created during boot
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

exec apache2-foreground
