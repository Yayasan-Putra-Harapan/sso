#!/bin/sh
set -e

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY belum diset. Menjalankan key:generate..."
    php artisan key:generate --force
fi

php artisan package:discover --ansi

if [ ! -f storage/oauth-private.key ]; then
    echo "Membuat Passport key..."
    php artisan passport:keys --force
fi

echo "Menjalankan migrasi..."
php artisan migrate --force

mkdir -p storage/app/public
php artisan storage:link >/dev/null 2>&1 || true

php artisan sso:clients --no-interaction

exec "$@"
