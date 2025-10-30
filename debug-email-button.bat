@echo off
echo ========================================
echo    DEBUGGING EMAIL BUTTON ISSUE
echo ========================================
echo.

echo 1. Clearing all caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

echo.
echo 2. Checking Filament installation...
php artisan filament:install --panels

echo.
echo 3. Checking admin routes...
php artisan route:list | findstr admin

echo.
echo 4. Testing database connection...
php artisan tinker --execute="echo 'Database test: '; try { \$count = \App\Models\Magang::count(); echo 'Total records: ' . \$count; } catch (Exception \$e) { echo 'Error: ' . \$e->getMessage(); }"

echo.
echo 5. Checking Filament resources...
php artisan tinker --execute="echo 'Filament resources: '; \$resources = \App\Filament\Resources\MagangResource::class; echo 'MagangResource loaded successfully';"

echo.
echo ========================================
echo    MANUAL TESTING STEPS
echo ========================================
echo.
echo 1. Buka browser dan akses: http://localhost/admin
echo 2. Login ke admin panel
echo 3. Masuk ke "Pendaftaran Magang"
echo 4. Cek apakah ada tombol "📧 Email" atau "✉️ Kirim Email"
echo 5. Jika tidak ada, cek browser console untuk error
echo.
echo ========================================
echo    TROUBLESHOOTING
echo ========================================
echo.
echo Jika tombol tidak muncul:
echo 1. Hard refresh browser (Ctrl+F5)
echo 2. Clear browser cache
echo 3. Cek browser console untuk JavaScript errors
echo 4. Pastikan Filament assets ter-load dengan benar
echo.
echo Jika masih tidak muncul:
echo 1. Cek file app/Filament/Resources/MagangResource.php
echo 2. Pastikan syntax benar
echo 3. Restart web server
echo.
pause
