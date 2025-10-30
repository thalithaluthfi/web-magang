@echo off
echo ========================================
echo    EMAIL TROUBLESHOOTING FIX
echo ========================================
echo.

echo Mengubah konfigurasi email untuk troubleshooting...
echo.

REM Backup .env file
copy .env .env.backup-troubleshoot

echo 1. Switching to log driver for testing...
echo.
powershell -Command "(Get-Content .env) -replace 'MAIL_MAILER=smtp', 'MAIL_MAILER=log' | Set-Content .env"

echo 2. Clearing config cache...
echo.
php artisan config:clear
php artisan config:cache

echo 3. Testing email with log driver...
echo.
php artisan tinker --execute="try { Mail::raw('Test email', function(\$message) { \$message->to('test@example.com')->subject('Test Email'); }); echo 'Email sent to log successfully'; } catch (Exception \$e) { echo 'Error: ' . \$e->getMessage(); }"

echo.
echo 4. Checking log file...
echo.
if exist "storage\logs\laravel.log" (
    echo Last 5 lines of email log:
    echo.
    powershell -Command "Get-Content 'storage\logs\laravel.log' | Select-Object -Last 5"
) else (
    echo No log file found.
)

echo.
echo ========================================
echo    NEXT STEPS
echo ========================================
echo.
echo 1. Jika email berhasil dengan log driver:
echo    - Masalah ada di konfigurasi SMTP
echo    - Periksa username/password Gmail
echo    - Pastikan menggunakan App Password
echo.
echo 2. Jika email masih gagal:
echo    - Ada masalah dengan Laravel Mail
echo    - Periksa dependencies
echo.
echo 3. Untuk kembali ke SMTP:
echo    - copy .env.backup-troubleshoot .env
echo    - php artisan config:clear
echo.
pause
