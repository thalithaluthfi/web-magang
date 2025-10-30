@echo off
echo ========================================
echo    FIXING EMAIL APP NOT OPENING
echo ========================================
echo.

echo 1. Clearing caches...
php artisan config:clear
php artisan cache:clear

echo.
echo 2. Testing mailto link generation...
echo.
php artisan tinker --execute="echo 'Testing mailto: '; \$email = 'test@example.com'; \$subject = 'Test Subject'; \$body = 'Test Body'; \$mailto = 'mailto:' . \$email . '?subject=' . urlencode(\$subject) . '&body=' . urlencode(\$body); echo \$mailto;"

echo.
echo ========================================
echo    MANUAL TESTING STEPS
echo ========================================
echo.
echo 1. Buka browser dan test link ini:
echo    mailto:test@example.com?subject=Test&body=Hello
echo.
echo 2. Jika tidak berfungsi, cek browser settings:
echo    Chrome: chrome://settings/handlers
echo    Firefox: about:preferences#general
echo    Edge: edge://settings/system
echo.
echo 3. Install aplikasi email:
echo    - Outlook (Microsoft Office)
echo    - Mail (Windows 10/11)
echo    - Thunderbird (Mozilla)
echo.
echo ========================================
echo    ALTERNATIVE SOLUTIONS
echo ========================================
echo.
echo 1. Gunakan tombol "Kirim Balasan" (email otomatis)
echo 2. Copy email address manual
echo 3. Gunakan web-based email (Gmail, Yahoo)
echo.
echo ========================================
echo    EXPECTED RESULTS
echo ========================================
echo.
echo ✅ Klik tombol "📧 Email" membuka aplikasi email
echo ✅ Subject dan body template terisi otomatis
echo ✅ Email address ter-copy ke clipboard (fallback)
echo.
pause
