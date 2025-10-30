@echo off
echo ========================================
echo    FIXING GMAIL CONNECTION ERROR
echo ========================================
echo.

echo Masalah: Menggunakan password biasa Gmail
echo Solusi: Gunakan App Password Gmail
echo.

echo 1. Backup konfigurasi saat ini...
copy .env .env.backup-gmail

echo 2. Mengubah ke log driver sementara...
powershell -Command "(Get-Content .env) -replace 'MAIL_MAILER=smtp', 'MAIL_MAILER=log' | Set-Content .env"

echo 3. Clear config cache...
php artisan config:clear

echo.
echo ========================================
echo    CARA MEMPERBAIKI GMAIL SMTP
echo ========================================
echo.
echo 1. Buka Google Account Settings:
echo    https://myaccount.google.com/security
echo.
echo 2. Aktifkan 2-Step Verification:
echo    - Security - 2-Step Verification
echo    - Follow the steps to enable
echo.
echo 3. Generate App Password:
echo    - Security - 2-Step Verification
echo    - App passwords - Generate
echo    - Select "Mail" and "Other"
echo    - Copy the 16-character password
echo.
echo 4. Update .env file:
echo    MAIL_PASSWORD=your-16-char-app-password
echo.
echo 5. Restore SMTP:
echo    copy .env.backup-gmail .env
echo    # Edit MAIL_PASSWORD dengan App Password
echo    php artisan config:clear
echo.
echo ========================================
echo    ALTERNATIF: GUNAKAN LOG DRIVER
echo ========================================
echo.
echo Untuk testing sementara, email akan disimpan di log:
echo storage/logs/laravel.log
echo.
echo Form pendaftaran akan tetap berfungsi!
echo.
pause
