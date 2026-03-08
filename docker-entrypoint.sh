#!/bin/sh
set -e

cd /var/www

# Install dependencies if vendor is missing
if [ ! -d "vendor" ]; then
    composer install --no-dev --optimize-autoloader
fi

# Ensure storage directories exist and are writable
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
