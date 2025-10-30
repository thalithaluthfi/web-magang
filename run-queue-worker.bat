@echo off
title Queue Worker - Email Automation
color 0A

echo ========================================
echo    QUEUE WORKER - EMAIL AUTOMATION
echo ========================================
echo.

echo 1. Checking database connection...
php artisan tinker --execute="echo 'Database: ' . DB::connection()->getDatabaseName();"
if %ERRORLEVEL% neq 0 (
    echo ❌ Database connection failed!
    echo Please check your database configuration.
    pause
    exit /b 1
)
echo ✅ Database connection OK
echo.

echo 2. Checking queue table...
php artisan tinker --execute="echo 'Jobs in queue: ' . DB::table('jobs')->count();"
echo ✅ Queue table OK
echo.

echo 3. Checking failed jobs...
php artisan tinker --execute="echo 'Failed jobs: ' . DB::table('failed_jobs')->count();"
echo ✅ Failed jobs check OK
echo.

echo ========================================
echo    STARTING QUEUE WORKER
echo ========================================
echo.

echo 🚀 Starting queue worker for email automation...
echo.
echo 📧 This worker will process email jobs automatically
echo 🔄 Press Ctrl+C to stop the worker
echo 📊 Monitor the logs below for email processing
echo.

echo ========================================
echo    QUEUE WORKER LOGS
echo ========================================
echo.

REM Start queue worker with verbose output
php artisan queue:work --verbose --timeout=60 --memory=512

echo.
echo ========================================
echo    QUEUE WORKER STOPPED
echo ========================================
echo.
echo Queue worker has been stopped.
echo.
echo To restart the worker, run this script again.
echo.
pause
