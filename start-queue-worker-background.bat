@echo off
echo ========================================
echo    QUEUE WORKER - BACKGROUND MODE
echo ========================================
echo.
echo Starting queue worker in background...
echo Worker akan berjalan di background
echo.
start "Queue Worker" php artisan queue:work --daemon
echo Queue worker started in background!
echo.
pause
