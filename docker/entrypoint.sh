#!/bin/sh
set -e

cd /var/www/html

mkdir -p \
    storage/app/public \
    storage/app/private \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/testing \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

if [ -z "${APP_KEY:-}" ] && [ -f .env ]; then
    echo "APP_KEY belum diset. Menjalankan key:generate..."
    php artisan key:generate --force
    APP_KEY=$(grep -E '^APP_KEY=' .env | head -n 1 | cut -d '=' -f2- | tr -d '\r')
    export APP_KEY
fi

php artisan package:discover --ansi

if [ ! -f storage/oauth-private.key ] || [ ! -f storage/oauth-public.key ]; then
    echo "Membuat Passport RSA keypair..."
    php artisan passport:keys --force
fi

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
chmod 600 storage/oauth-private.key storage/oauth-public.key 2>/dev/null || true

if [ ! -L public/storage ]; then
    php artisan storage:link
fi

echo "Menjalankan migrasi database..."
php artisan migrate --force

echo "Menyinkronkan aplikasi & OAuth client SSO..."
php artisan sso:clients --no-interaction

php artisan optimize:clear
if [ "${APP_ENV:-production}" = "production" ]; then
    echo "Optimasi konfigurasi, route, dan view untuk produksi..."
    php artisan optimize
fi

exec "$@"
