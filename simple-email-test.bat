@echo off
echo ========================================
echo    SIMPLE EMAIL TEST
echo ========================================
echo.

echo 1. Testing basic email configuration...
echo.
php artisan tinker --execute="echo 'MAIL_MAILER: ' . config('mail.default'); echo PHP_EOL; echo 'MAIL_HOST: ' . config('mail.mailers.smtp.host'); echo PHP_EOL; echo 'MAIL_PORT: ' . config('mail.mailers.smtp.port'); echo PHP_EOL; echo 'MAIL_USERNAME: ' . config('mail.mailers.smtp.username');"

echo.
echo 2. Testing email with log driver...
echo.
echo Switching to log driver for testing...
powershell -Command "(Get-Content .env) -replace 'MAIL_MAILER=smtp', 'MAIL_MAILER=log' | Set-Content .env"

php artisan config:clear

echo.
echo 3. Sending test email...
echo.
php artisan tinker --execute="Mail::raw('Test email from system', function(\$message) { \$message->to('test@example.com')->subject('Test Email'); }); echo 'Email sent to log successfully';"

echo.
echo 4. Checking log file...
echo.
if exist "storage\logs\laravel.log" (
    echo Last 3 lines of log:
    echo.
    powershell -Command "Get-Content 'storage\logs\laravel.log' | Select-Object -Last 3"
) else (
    echo No log file found.
)

echo.
echo 5. Restoring SMTP configuration...
echo.
powershell -Command "(Get-Content .env) -replace 'MAIL_MAILER=log', 'MAIL_MAILER=smtp' | Set-Content .env"
php artisan config:clear

echo.
echo ========================================
echo    RESULT
echo ========================================
echo.
echo Jika email berhasil dengan log driver:
echo - Masalah ada di konfigurasi SMTP Gmail
echo - Periksa App Password Gmail
echo - Pastikan 2FA aktif
echo.
echo Jika email gagal dengan log driver:
echo - Ada masalah dengan Laravel Mail
echo - Periksa dependencies
echo.
pause
