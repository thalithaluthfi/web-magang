@echo off
echo ========================================
echo    STARTING EMAIL QUEUE WORKER
echo ========================================
echo.
echo Memulai queue worker untuk email otomatis...
echo.

REM Cek apakah queue worker sudah berjalan
tasklist /FI "IMAGENAME eq php.exe" 2>NUL | find /I "php.exe" >NUL
if "%ERRORLEVEL%"=="0" (
    echo Queue worker sudah berjalan!
    echo.
    echo Untuk menghentikan queue worker:
    echo 1. Tekan Ctrl+C di window ini
    echo 2. Atau tutup window ini
    echo.
    pause
    exit /b
)

echo Memulai queue worker...
echo.
echo ========================================
echo    QUEUE WORKER STATUS
echo ========================================
echo.
echo Queue worker akan memproses email secara otomatis.
echo Pastikan konfigurasi email sudah benar di .env
echo.
echo Untuk menghentikan: Tekan Ctrl+C
echo.

REM Jalankan queue worker
php artisan queue:work --verbose

echo.
echo Queue worker dihentikan.
pause
