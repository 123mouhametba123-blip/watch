#!/bin/sh
set -e

cd /var/www/html

mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    public/uploads/produits

chown -R www-data:www-data storage bootstrap/cache public/uploads
chmod -R 775 storage bootstrap/cache public/uploads

PREMIERE_INSTALLATION=0

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/var/www/html/storage/database.sqlite}"
    export DB_DATABASE="$DB_FILE"

    if [ ! -f "$DB_FILE" ]; then
        PREMIERE_INSTALLATION=1
        mkdir -p "$(dirname "$DB_FILE")"
        touch "$DB_FILE"
        chown www-data:www-data "$DB_FILE"
    fi
fi

php artisan migrate --force

if [ "$PREMIERE_INSTALLATION" = "1" ]; then
    php artisan db:seed --force
fi

chown -R www-data:www-data storage bootstrap/cache public/uploads

exec "$@"
