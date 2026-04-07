@echo off
echo ============================================
echo  Slide Tackle - Laravel Setup Script
echo ============================================
echo.

echo [1/4] Copying .env file...
copy .env.example .env

echo [2/4] Installing Composer dependencies...
composer install --no-interaction --prefer-dist

echo [3/4] Generating application key...
php artisan key:generate

echo [4/4] Creating storage symlink...
php artisan storage:link

echo.
echo ============================================
echo  DONE! Setup complete.
echo  Visit: http://localhost/slide-tackle-laravel
echo  Admin: http://localhost/slide-tackle-laravel/admin
echo  Login: admin@slidetackle.com / Admin@1234
echo ============================================
pause
