#!/bin/bash
echo "============================================"
echo " Slide Tackle - Laravel Setup Script"
echo "============================================"

echo "[1/5] Copying .env file..."
cp .env.example .env

echo "[2/5] Installing Composer dependencies..."
composer install --no-interaction --prefer-dist

echo "[3/5] Generating application key..."
php artisan key:generate

echo "[4/5] Creating storage symlink..."
php artisan storage:link

echo "[5/5] Setting permissions..."
chmod -R 775 storage bootstrap/cache

echo ""
echo "============================================"
echo " DONE! Visit: http://localhost/slide-tackle-laravel"
echo " Admin:       http://localhost/slide-tackle-laravel/admin"
echo " Login:       admin@slidetackle.com / Admin@1234"
echo "============================================"
