#!/bin/bash

# Ensure script stops if any single command fails
set -e

echo "🚀 Starting Laravel cache clearing process..."

docker compose exec laravel.test php artisan optimize:clear
docker compose exec laravel.test php artisan view:clear
docker compose exec laravel.test php artisan route:clear
docker compose exec laravel.test php artisan config:clear
docker compose exec laravel.test php artisan cache:clear

echo "✅ All Laravel caches have been cleared successfully!"
