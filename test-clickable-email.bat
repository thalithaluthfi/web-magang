@echo off
echo ========================================
echo    TESTING CLICKABLE EMAIL FEATURE
echo ========================================
echo.

echo 1. Checking Filament resources...
echo.
php artisan route:list | findstr admin

echo.
echo 2. Testing email link generation...
echo.
php artisan tinker --execute="echo 'Testing email link: '; \$email = 'test@example.com'; \$subject = 'Balasan Pendaftaran Magang'; \$body = 'Halo, Terima kasih atas pendaftaran magang Anda.'; echo 'mailto:' . \$email . '?subject=' . urlencode(\$subject) . '&body=' . urlencode(\$body);"

echo.
echo 3. Checking database records...
echo.
php artisan tinker --execute="echo 'Total pendaftar: '; echo \App\Models\Magang::count(); echo 'Latest email: '; \$latest = \App\Models\Magang::latest()->first(); if(\$latest) echo \$latest->email; else echo 'No records found';"

echo.
echo ========================================
echo    MANUAL TESTING STEPS
echo ========================================
echo.
echo 1. Buka Panel Admin: http://localhost/admin
echo 2. Masuk ke "Pendaftaran Magang"
echo 3. Cek kolom Email - harus ada link biru
echo 4. Klik pada alamat email
echo 5. Aplikasi email harus terbuka dengan template
echo.
echo 6. Cek tombol "Email" (ikon amplop) di aksi
echo 7. Klik tombol tersebut
echo 8. Aplikasi email harus terbuka dengan template lengkap
echo.
echo ========================================
echo    EXPECTED RESULTS
echo ========================================
echo.
echo ✅ Email address berwarna biru dan bisa diklik
echo ✅ Tombol Email tersedia di aksi
echo ✅ Klik email membuka aplikasi email default
echo ✅ Subject: "Balasan Pendaftaran Magang"
echo ✅ Body: Template profesional dengan nama pendaftar
echo.
pause
