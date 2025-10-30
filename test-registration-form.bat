@echo off
echo ========================================
echo    TESTING REGISTRATION FORM
echo ========================================
echo.

echo 1. Testing database connection...
php artisan tinker --execute="echo 'Database test: '; try { \$count = \App\Models\Magang::count(); echo 'Total records: ' . \$count; } catch (Exception \$e) { echo 'Error: ' . \$e->getMessage(); }"

echo.
echo 2. Testing form submission...
echo.
echo Buka browser dan akses: http://localhost/pendaftaran-magang
echo.
echo Isi form dengan data:
echo - Nama: Test User
echo - Email: test@example.com
echo - Telepon: 08123456789
echo - Kampus: Test University
echo - Jurusan: Test Major
echo.
echo 3. Cek hasil di database...
php artisan tinker --execute="echo 'Latest records: '; \$latest = \App\Models\Magang::latest()->take(3)->get(['id', 'nama', 'email', 'created_at']); foreach(\$latest as \$record) { echo \$record->id . ' - ' . \$record->nama . ' - ' . \$record->email . ' - ' . \$record->created_at; }"

echo.
echo 4. Cek log file...
if exist "storage\logs\laravel.log" (
    echo Last 5 lines of log:
    echo.
    powershell -Command "Get-Content 'storage\logs\laravel.log' | Select-Object -Last 5"
) else (
    echo No log file found.
)

echo.
pause
