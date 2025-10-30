@echo off
echo ========================================
echo    FIXING REGISTRATION EMAIL ISSUE
echo ========================================
echo.

echo Masalah: Form pendaftaran gagal karena email SMTP tidak bisa konek
echo Solusi: Menggunakan log driver sementara untuk testing
echo.

echo 1. Backup konfigurasi email saat ini...
copy .env .env.backup-email

echo 2. Mengubah ke log driver untuk testing...
powershell -Command "(Get-Content .env) -replace 'MAIL_MAILER=smtp', 'MAIL_MAILER=log' | Set-Content .env"

echo 3. Clear config cache...
php artisan config:clear
php artisan config:cache

echo 4. Test form pendaftaran...
echo.
echo Sekarang coba submit form pendaftaran lagi.
echo Email akan disimpan di storage/logs/laravel.log
echo.

echo 5. Untuk kembali ke SMTP (setelah email diperbaiki):
echo copy .env.backup-email .env
echo php artisan config:clear
echo.

pause
