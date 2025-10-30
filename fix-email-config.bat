@echo off
echo ========================================
echo    FIXING EMAIL CONFIGURATION
echo ========================================
echo.
echo Mengubah konfigurasi email ke mode development...
echo.

REM Backup .env file
copy .env .env.backup

REM Update email configuration for development
powershell -Command "(Get-Content .env) -replace 'MAIL_MAILER=smtp', 'MAIL_MAILER=log' -replace 'MAIL_HOST=smtp.gmail.com', '# MAIL_HOST=smtp.gmail.com' -replace 'MAIL_PORT=587', '# MAIL_PORT=587' -replace 'MAIL_USERNAME=.*', '# MAIL_USERNAME=your-email@gmail.com' -replace 'MAIL_PASSWORD=.*', '# MAIL_PASSWORD=your-app-password' -replace 'MAIL_ENCRYPTION=tls', '# MAIL_ENCRYPTION=tls' -replace 'MAIL_FROM_ADDRESS=.*', 'MAIL_FROM_ADDRESS=\"noreply@kantorxyz.com\"' -replace 'MAIL_FROM_NAME=.*', 'MAIL_FROM_NAME=\"Kantor XYZ\"' | Set-Content .env"

echo Konfigurasi email telah diubah ke mode development!
echo Email akan disimpan di storage/logs/laravel.log
echo.
echo Untuk mengembalikan ke konfigurasi asli:
echo copy .env.backup .env
echo.
pause
