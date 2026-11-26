#!/usr/bin/env sh
set -e

PORT="${PORT:-8080}"

# Update Apache listening port to match platform $PORT (Render/Koyeb)
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/*.conf

# Cache Laravel config, routes, and views for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run database migrations automatically
php artisan migrate --force

# Optionally seed demo data once if the database is empty
if [ "${SEED_IF_EMPTY:-false}" = "true" ]; then
    USER_COUNT=$(php artisan tinker --execute='echo \App\Models\User::count();' | tail -n 1 | tr -d '[:space:]')
    if [ "$USER_COUNT" = "0" ]; then
        php artisan db:seed --force
    fi
fi

exec apache2-foreground
