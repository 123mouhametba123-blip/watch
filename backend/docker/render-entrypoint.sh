#!/bin/sh
set -e

cd /var/www/html

PORT="${PORT:-10000}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    storage/app/public/uploads/produits \
    bootstrap/cache

if [ -d public/uploads ] && [ ! -L public/uploads ]; then
    rm -rf public/uploads
fi
ln -sfn ../storage/app/public/uploads public/uploads

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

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

chown -R www-data:www-data storage bootstrap/cache

exec "$@"
