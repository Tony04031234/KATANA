#!/bin/bash

# Heroku release phase script
# Runs automatically before each deployment goes live

set -e

echo "Running migrations..."
php artisan migrate --force

echo "Clearing and rebuilding caches..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Publishing Filament assets..."
php artisan filament:assets

echo "Release phase complete."
