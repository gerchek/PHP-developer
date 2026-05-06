#!/bin/sh
set -e

cd /app

if [ ! -f /app/artisan ]; then
  composer create-project --prefer-dist laravel/laravel /tmp/laravel-new --no-interaction
  cp -a /tmp/laravel-new/. /app/
  rm -rf /tmp/laravel-new
fi

if [ -d /overlay ]; then
  cp -af /overlay/. /app/
fi

if [ ! -f /app/.env ]; then
  cp /app/.env.example /app/.env
fi

sed -i 's|^DB_CONNECTION=.*|DB_CONNECTION=sqlite|' /app/.env
sed -i '/^DB_HOST=/d;/^DB_PORT=/d;/^DB_DATABASE=/d;/^DB_USERNAME=/d;/^DB_PASSWORD=/d' /app/.env

if ! grep -q '^APP_KEY=base64:' /app/.env; then
  php artisan key:generate --force
fi

mkdir -p /app/database
touch /app/database/database.sqlite

php artisan migrate --force
php artisan db:seed --force

exec "$@"
