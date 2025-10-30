@echo off
echo ========================================
echo    EMAIL SYSTEM STATUS CHECK
echo ========================================
echo.

echo 1. Checking email configuration...
echo.
php artisan tinker --execute="echo 'MAIL_MAILER: ' . config('mail.default'); echo 'MAIL_FROM: ' . config('mail.from.address'); echo 'MAIL_FROM_NAME: ' . config('mail.from.name');"

echo.
echo 2. Checking queue configuration...
echo.
php artisan tinker --execute="echo 'QUEUE_CONNECTION: ' . config('queue.default');"

echo.
echo 3. Checking failed jobs...
echo.
php artisan queue:failed

echo.
echo 4. Checking recent logs...
echo.
if exist "storage\logs\laravel.log" (
    echo Last 10 lines of laravel.log:
    echo.
    powershell -Command "Get-Content 'storage\logs\laravel.log' | Select-Object -Last 10"
) else (
    echo No log file found.
)

echo.
echo ========================================
echo    QUICK COMMANDS
echo ========================================
echo.
echo To start queue worker: start-email-queue.bat
echo To retry failed jobs: php artisan queue:retry all
echo To clear failed jobs: php artisan queue:flush
echo.
pause
