@echo off
title Queue Monitor - Email System
color 0B

:menu
cls
echo ========================================
echo    QUEUE MONITOR - EMAIL SYSTEM
echo ========================================
echo.

echo 1. Check Queue Status
echo 2. Check Failed Jobs
echo 3. Retry Failed Jobs
echo 4. Clear Failed Jobs
echo 5. Start Queue Worker
echo 6. Stop Queue Worker
echo 7. View Logs
echo 8. Exit
echo.

set /p choice="Choose option (1-8): "

if "%choice%"=="1" goto check_status
if "%choice%"=="2" goto check_failed
if "%choice%"=="3" goto retry_failed
if "%choice%"=="4" goto clear_failed
if "%choice%"=="5" goto start_worker
if "%choice%"=="6" goto stop_worker
if "%choice%"=="7" goto view_logs
if "%choice%"=="8" goto exit
goto menu

:check_status
cls
echo ========================================
echo    QUEUE STATUS
echo ========================================
echo.

echo 📊 Checking queue status...
echo.

php artisan tinker --execute="
echo 'Jobs in queue: ' . DB::table('jobs')->count();
echo 'Failed jobs: ' . DB::table('failed_jobs')->count();
echo 'Recent jobs:';
DB::table('jobs')->orderBy('created_at', 'desc')->limit(5)->get()->each(function(\$job) {
    echo '- ' . \$job->queue . ' (created: ' . \$job->created_at . ')';
});
"

echo.
pause
goto menu

:check_failed
cls
echo ========================================
echo    FAILED JOBS
echo ========================================
echo.

echo ❌ Checking failed jobs...
echo.

php artisan queue:failed

echo.
pause
goto menu

:retry_failed
cls
echo ========================================
echo    RETRY FAILED JOBS
echo ========================================
echo.

echo 🔄 Retrying failed jobs...
echo.

php artisan queue:retry all

echo.
echo ✅ Failed jobs retried!
pause
goto menu

:clear_failed
cls
echo ========================================
echo    CLEAR FAILED JOBS
echo ========================================
echo.

echo 🗑️ Clearing failed jobs...
echo.

php artisan queue:flush

echo.
echo ✅ Failed jobs cleared!
pause
goto menu

:start_worker
cls
echo ========================================
echo    STARTING QUEUE WORKER
echo ========================================
echo.

echo 🚀 Starting queue worker...
echo.

start "Queue Worker" php artisan queue:work --verbose

echo.
echo ✅ Queue worker started in new window!
pause
goto menu

:stop_worker
cls
echo ========================================
echo    STOPPING QUEUE WORKER
echo ========================================
echo.

echo 🛑 Stopping queue worker...
echo.

php artisan queue:restart

echo.
echo ✅ Queue worker restart signal sent!
pause
goto menu

:view_logs
cls
echo ========================================
echo    VIEWING LOGS
echo ========================================
echo.

echo 📋 Recent log entries...
echo.

if exist "storage\logs\laravel.log" (
    echo Last 20 lines of laravel.log:
    echo.
    powershell "Get-Content 'storage\logs\laravel.log' | Select-Object -Last 20"
) else (
    echo No log file found.
)

echo.
pause
goto menu

:exit
cls
echo ========================================
echo    EXITING QUEUE MONITOR
echo ========================================
echo.

echo 👋 Thank you for using Queue Monitor!
echo.
echo Remember to keep your queue worker running
echo for email automation to work properly.
echo.

pause
exit
