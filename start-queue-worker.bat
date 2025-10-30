@echo off
echo ========================================
echo    QUEUE WORKER - EMAIL AUTOMATION
echo ========================================
echo.
echo Starting queue worker untuk memproses email...
echo Tekan Ctrl+C untuk menghentikan worker
echo.
php artisan queue:start-worker
pause
