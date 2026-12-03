#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL}"
fi

sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:[0-9]+/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache storage/app/public/uploads/posts/content storage/app/public/uploads/avatars
chown -R www-data:www-data storage bootstrap/cache

rm -f public/storage
php artisan storage:link || true

php artisan optimize:clear
if [ -n "${APP_KEY:-}" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

exec apache2-foreground
