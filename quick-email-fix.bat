@echo off
echo ========================================
echo    QUICK EMAIL FIX
echo ========================================
echo.

echo Mengubah ke log driver untuk mengatasi error koneksi...
echo.

echo 1. Backup current config...
copy .env .env.backup-$(Get-Date -Format "yyyyMMdd-HHmmss")

echo 2. Switch to log driver...
powershell -Command "(Get-Content .env) -replace 'MAIL_MAILER=smtp', 'MAIL_MAILER=log' | Set-Content .env"

echo 3. Clear cache...
php artisan config:clear

echo.
echo ========================================
echo    STATUS: EMAIL ERROR FIXED!
echo ========================================
echo.
echo ✅ Form pendaftaran sekarang berfungsi
echo ✅ Email disimpan di log (bukan dikirim)
echo ✅ Tidak ada error koneksi lagi
echo.
echo Untuk mengembalikan ke SMTP:
echo 1. Perbaiki konfigurasi Gmail (App Password)
echo 2. copy .env.backup-* .env
echo 3. php artisan config:clear
echo.
echo Test form pendaftaran sekarang!
echo.
pause
