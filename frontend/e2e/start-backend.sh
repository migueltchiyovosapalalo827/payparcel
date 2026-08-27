#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/../../backend" && pwd)"
cd "$ROOT"

if [[ ! -f .env ]]; then
  cp .env.example .env
  php artisan key:generate --force
fi

mkdir -p database
DB_FILE="$ROOT/database/e2e.sqlite"
rm -f "$DB_FILE"
touch "$DB_FILE"

export APP_ENV=local
export APP_DEBUG=true
export DB_CONNECTION=sqlite
export DB_DATABASE="$DB_FILE"
export DB_URL=
export CACHE_STORE=array
export SESSION_DRIVER=array
export QUEUE_CONNECTION=sync
export MAIL_MAILER=log
export PAYPARCEL_AUTO_APPROVE_ORDERS=true
export PAYPARCEL_PAYMENT_PROVIDER=fake
export BROADCAST_CONNECTION=log

php artisan migrate:fresh --seed --force
exec php artisan serve --host=127.0.0.1 --port=8000
