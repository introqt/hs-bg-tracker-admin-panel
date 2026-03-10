#!/usr/bin/env sh
set -eu

php artisan storage:link --force
php artisan optimize:clear
php artisan optimize
php artisan filament:optimize

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
