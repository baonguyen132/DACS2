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
    php artisan key:generate --force || true
fi

# Configure nginx listen port for Render (${PORT:-10000})
mkdir -p /run/nginx /var/log/nginx
if [ -f /etc/nginx/conf.d/render.conf.template ]; then
    sed "s/__PORT__/${PORT:-10000}/g" /etc/nginx/conf.d/render.conf.template > /etc/nginx/conf.d/default.conf
fi

# Ensure PHP-FPM listens on 127.0.0.1:9000 and inherits Render env vars
cat > /usr/local/etc/php-fpm.d/zz-render.conf <<'EOF'
[www]
listen = 127.0.0.1:9000
clear_env = no
catch_workers_output = yes
EOF

php artisan config:clear >/dev/null 2>&1 || true

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache 2>/dev/null || true
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true

# Chạy migration & seed ở nền để KHÔNG chặn Nginx bind PORT trên Render (tránh lỗi 502)
if [ -n "$DB_HOST" ] && [ "$AUTO_MIGRATE" != "false" ]; then
    (
        sleep 2
        echo "[startup] Running database migrations..."
        php artisan migrate --force || echo "[startup] Warning: php artisan migrate failed (check DB_* env vars)."

        if [ "$AUTO_SEED" != "false" ]; then
            echo "[startup] Ensuring Green Point 5-month semester data is seeded..."
            php artisan db:seed --force || echo "[startup] Warning: php artisan db:seed failed."
        fi
        echo "[startup] Database setup finished."
    ) &
fi

echo "[startup] Starting PHP-FPM and Nginx on port ${PORT:-10000}..."
exec "$@"
