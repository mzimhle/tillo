#!/bin/bash

# Ensure script stops if any single command fails
set -e

echo "🚀 Starting Laravel caching process..."

# Combine all config files into one fast-loading file
docker compose exec laravel.test php artisan config:cache

# Compile all application routes into a fast cache map
docker compose exec laravel.test php artisan route:cache

# Pre-compile blade views
docker compose exec laravel.test php artisan view:cache

# Optimize composer autoloading Maps
# composer dump-autoload --optimize --classmap-authoritative

echo "✅ All Laravel relevent configs have been cached successfully!"

