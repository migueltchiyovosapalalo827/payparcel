#!/bin/sh
set -eu

php artisan package:discover --ansi
php artisan config:cache
php artisan route:cache
php artisan event:cache
php artisan view:cache

role="${1:-${CONTAINER_ROLE:-app}}"

case "$role" in
  app)
    exec php-fpm -F
    ;;
  worker)
    exec php artisan queue:work rabbitmq --sleep=1 --tries=5 --backoff=30 --timeout=90
    ;;
  scheduler)
    exec php artisan schedule:work
    ;;
  migrate)
    exec php artisan migrate --force
    ;;
  *)
    exec "$@"
    ;;
esac
