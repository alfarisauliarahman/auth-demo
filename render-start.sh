#!/usr/bin/env bash
set -e

# Ensure an .env file exists (Render provides config via env vars too)
if [ ! -f .env ]; then
  cp .env.example .env
fi

# Generate an app key if none is set
if [ -z "${APP_KEY}" ]; then
  php artisan key:generate --force
fi

# Prepare the SQLite database file
mkdir -p database
touch database/database.sqlite

# Run migrations and seed the default admin/user accounts
php artisan migrate --force
php artisan db:seed --class=AdminUserSeeder --force || true

# Cache config and routes for performance
php artisan config:cache
php artisan route:cache

# Start the server on the port Render provides
php artisan serve --host 0.0.0.0 --port "${PORT:-10000}"
