#!/bin/sh
set -e

cd /var/www/html

# A fresh container gets a working shop: key, schema and demo data.
if [ ! -f .env ]; then
    cp .env.example .env
fi

if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force --no-interaction
fi

if [ ! -f storage/.installed ]; then
    php artisan migrate --force --no-interaction
    if [ "$SEED_DEMO_DATA" = "true" ]; then
        php artisan db:seed --force --no-interaction
    fi
    touch storage/.installed
fi

php artisan config:cache >/dev/null 2>&1 || true
php artisan route:cache >/dev/null 2>&1 || true

exec php artisan serve --host=0.0.0.0 --port=8000
