#!/bin/sh

echo "📦 Running Laravel Entrypoint..."

# Set permission
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Composer install jika vendor belum ada
if [ ! -d "vendor" ]; then
  echo "📦 Running composer install..."
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# ❌ HAPUS bagian migrate ini:
# echo "🛠  Running artisan migrate..."
# php artisan migrate --force || {
#   echo "❌ Migration failed, exiting..."
#   exit 1
# }

# 🚀 Start PHP-FPM
echo "🚀 Starting php-fpm..."
exec php-fpm
