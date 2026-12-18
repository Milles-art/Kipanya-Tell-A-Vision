#!/usr/bin/env bash
# Prepare the Kipanya app for hosting (public site + admin + API in one
# Laravel app). Run after copying .env.example to .env and filling in the
# production values (including the MySQL password).
set -euo pipefail

cd "$(dirname "$0")/backend"

echo "Installing PHP dependencies..."
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

echo "Preparing writable directories..."
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

echo "Migrating database..."
php artisan migrate --force
php artisan db:seed --class=AdminUserSeeder --force

echo "Caching configuration, routes and views..."
php artisan optimize

echo "Backend ready. Start PHP-FPM, the scheduler (php artisan schedule:work) and a queue worker under a process supervisor."
