@echo off
echo ========================================
echo    EMAIL CONFIGURATION TEST
echo ========================================
echo.

echo 1. Testing email configuration...
echo.
php artisan tinker --execute="echo 'MAIL_MAILER: ' . config('mail.default'); echo PHP_EOL; echo 'MAIL_HOST: ' . config('mail.mailers.smtp.host'); echo PHP_EOL; echo 'MAIL_PORT: ' . config('mail.mailers.smtp.port'); echo PHP_EOL; echo 'MAIL_USERNAME: ' . config('mail.mailers.smtp.username'); echo PHP_EOL; echo 'MAIL_FROM: ' . config('mail.from.address');"

echo.
echo 2. Testing email sending...
echo.
php artisan tinker --execute="try { \$mail = new \App\Mail\BalasanMagangMail(\App\Models\Magang::first(), 'diterima', 'Test email', 'Test Admin'); echo 'Email class loaded successfully'; } catch (Exception \$e) { echo 'Error loading email class: ' . \$e->getMessage(); }"

echo.
echo 3. Testing SMTP connection...
echo.
php artisan tinker --execute="try { \$transport = new \Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport(config('mail.mailers.smtp.host'), config('mail.mailers.smtp.port'), config('mail.mailers.smtp.encryption')); echo 'SMTP transport created successfully'; } catch (Exception \$e) { echo 'SMTP transport error: ' . \$e->getMessage(); }"

echo.
echo ========================================
echo    TROUBLESHOOTING GUIDE
echo ========================================
echo.
echo Jika email gagal, periksa:
echo 1. Koneksi internet
echo 2. Username dan password Gmail di .env
echo 3. App Password Gmail (bukan password biasa)
echo 4. 2FA diaktifkan di Gmail
echo 5. Less secure app access (jika diperlukan)
echo.
echo Untuk Gmail, gunakan App Password:
echo 1. Buka Google Account Settings
echo 2. Security - 2-Step Verification
echo 3. App passwords - Generate
echo 4. Copy password ke MAIL_PASSWORD di .env
echo.
pause
