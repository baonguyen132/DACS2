#!/bin/sh
set -e

cd /var/www

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

if [ ! -f vendor/autoload.php ] && [ -f composer.json ]; then
    composer install --no-interaction --prefer-dist
fi

if [ -z "$APP_KEY" ] && [ -f .env ] && ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
fi

# Configure nginx listen port for Render (${PORT:-10000})
if [ -f /etc/nginx/conf.d/render.conf.template ]; then
    sed "s/__PORT__/${PORT:-10000}/g" /etc/nginx/conf.d/render.conf.template > /etc/nginx/conf.d/default.conf
fi

php artisan config:clear >/dev/null 2>&1 || true

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache 2>/dev/null || true
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true

# Tự động chạy migration & seed (idempotent) cho MySQL ngoài khi deploy lên Render
if [ -n "$DB_HOST" ] && [ "$AUTO_MIGRATE" != "false" ]; then
    echo "Running database migrations..."
    php artisan migrate --force || echo "Warning: php artisan migrate failed (check DB_* env vars)."

    if [ "$AUTO_SEED" != "false" ]; then
        echo "Ensuring Green Point 5-month semester data is seeded..."
        php artisan db:seed --force || echo "Warning: php artisan db:seed failed."
    fi
fi

exec "$@"
