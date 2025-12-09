@echo off
echo ========================================
echo Creating .env file...
echo ========================================
type .env.example > .env

echo.
echo ========================================
echo Generating Application Key...
echo ========================================
php artisan key:generate

echo.
echo ========================================
echo Clearing caches...
echo ========================================
php artisan config:clear
php artisan cache:clear

echo.
echo ========================================
echo DONE! Now run: php artisan serve
echo ========================================
pause
