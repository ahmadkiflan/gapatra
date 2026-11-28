#!/usr/bin/env bash
# Dijalankan di server production dari root aplikasi.
set -euo pipefail

BRANCH="${DEPLOY_BRANCH:-main}"

php artisan down --retry=60 || true
trap 'php artisan up' EXIT

git fetch --prune origin
git checkout "$BRANCH"
git reset --hard "origin/$BRANCH"

composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

php artisan migrate --force
php artisan storage:link || true

php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan filament:optimize || true

php artisan queue:restart || true

echo "Deploy selesai: $(git rev-parse --short HEAD)"
