#!/bin/sh
set -e
cd /var/www/html
if [ ! -f .env ]; then
  cp .env.example .env
fi
if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist --no-progress
fi
if ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
  php artisan key:generate --force --no-interaction
fi
exec docker-php-entrypoint "$@"
