@echo off
echo ========================================
echo    TESTING MAILTO LINKS
echo ========================================
echo.

echo 1. Testing mailto link generation...
echo.
php artisan tinker --execute="echo 'Testing mailto link: '; \$email = 'test@example.com'; \$subject = 'Test Subject'; \$body = 'Test Body'; \$mailto = 'mailto:' . \$email . '?subject=' . urlencode(\$subject) . '&body=' . urlencode(\$body); echo \$mailto;"

echo.
echo 2. Checking browser default email app...
echo.
echo Buka browser dan test link ini:
echo mailto:test@example.com?subject=Test&body=Hello
echo.

echo 3. Testing with different browsers...
echo.
echo Chrome: Buka chrome://settings/handlers
echo Firefox: Buka about:preferences#general
echo Edge: Buka edge://settings/system
echo.

echo ========================================
echo    TROUBLESHOOTING STEPS
echo ========================================
echo.
echo 1. Cek aplikasi email default di browser
echo 2. Test dengan link mailto langsung
echo 3. Cek popup blocker
echo 4. Test di browser lain
echo.
pause
