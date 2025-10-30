@echo off
title Setup Queue Worker - Email System
color 0E

echo ========================================
echo    SETUP QUEUE WORKER - EMAIL SYSTEM
echo ========================================
echo.

echo 🔧 Setting up queue worker for email automation...
echo.

echo 1. Creating queue table...
php artisan queue:table
if %ERRORLEVEL% neq 0 (
    echo ❌ Failed to create queue table!
    pause
    exit /b 1
)
echo ✅ Queue table created

echo.
echo 2. Running migrations...
php artisan migrate
if %ERRORLEVEL% neq 0 (
    echo ❌ Failed to run migrations!
    pause
    exit /b 1
)
echo ✅ Migrations completed

echo.
echo 3. Creating failed jobs table...
php artisan queue:failed-table
if %ERRORLEVEL% neq 0 (
    echo ❌ Failed to create failed jobs table!
    pause
    exit /b 1
)
echo ✅ Failed jobs table created

echo.
echo 4. Running failed jobs migration...
php artisan migrate
if %ERRORLEVEL% neq 0 (
    echo ❌ Failed to run failed jobs migration!
    pause
    exit /b 1
)
echo ✅ Failed jobs migration completed

echo.
echo 5. Clearing caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear
echo ✅ Caches cleared

echo.
echo 6. Testing database connection...
php artisan tinker --execute="echo 'Database: ' . DB::connection()->getDatabaseName();"
if %ERRORLEVEL% neq 0 (
    echo ❌ Database connection test failed!
    pause
    exit /b 1
)
echo ✅ Database connection test passed

echo.
echo 7. Testing queue table...
php artisan tinker --execute="echo 'Jobs in queue: ' . DB::table('jobs')->count();"
if %ERRORLEVEL% neq 0 (
    echo ❌ Queue table test failed!
    pause
    exit /b 1
)
echo ✅ Queue table test passed

echo.
echo ========================================
echo    SETUP COMPLETED SUCCESSFULLY!
echo ========================================
echo.

echo ✅ Queue worker setup completed!
echo.
echo 📋 Next steps:
echo.
echo 1. Run queue worker:
echo    .\run-queue-worker.bat
echo.
echo 2. Or use queue monitor:
echo    .\monitor-queue.bat
echo.
echo 3. Test email automation:
echo    - Go to admin panel
echo    - Click "Kirim Balasan"
echo    - Check queue worker logs
echo.

echo ========================================
echo    QUEUE WORKER COMMANDS
echo ========================================
echo.

echo 📊 Monitor queue status:
echo    .\monitor-queue.bat
echo.
echo 🚀 Start queue worker:
echo    .\run-queue-worker.bat
echo.
echo 🔄 Restart queue worker:
echo    php artisan queue:restart
echo.
echo ❌ Check failed jobs:
echo    php artisan queue:failed
echo.
echo 🔄 Retry failed jobs:
echo    php artisan queue:retry all
echo.

echo ========================================
echo    IMPORTANT NOTES
echo ========================================
echo.

echo ⚠️  Keep queue worker running for email automation
echo ⚠️  Monitor failed jobs regularly
echo ⚠️  Backup database.sqlite periodically
echo ⚠️  Check logs if emails are not sending
echo.

pause
