@echo off
echo ========================================
echo    TESTING WHATSAPP INTEGRATION
echo ========================================
echo.

echo 1. Testing phone number formatting...
echo.
php artisan tinker --execute="echo 'Testing phone format: '; \$phone = '081133667788'; \$clean = preg_replace('/[^0-9]/', '', \$phone); if (strpos(\$clean, '0') === 0) { \$clean = '62' . substr(\$clean, 1); } echo 'Original: ' . \$phone . ' -> Formatted: ' . \$clean;"

echo.
echo 2. Testing WhatsApp URL generation...
echo.
php artisan tinker --execute="echo 'Testing WhatsApp URL: '; \$phone = '081133667788'; \$clean = preg_replace('/[^0-9]/', '', \$phone); if (strpos(\$clean, '0') === 0) { \$clean = '62' . substr(\$clean, 1); } \$message = 'Halo, terima kasih atas pendaftaran magang Anda.'; \$url = 'https://wa.me/' . \$clean . '?text=' . urlencode(\$message); echo \$url;"

echo.
echo 3. Checking database records with phone numbers...
echo.
php artisan tinker --execute="echo 'Records with phone numbers: '; \$count = \App\Models\Magang::whereNotNull('telepon')->where('telepon', '!=', '')->count(); echo 'Total: ' . \$count; if(\$count > 0) { \$sample = \App\Models\Magang::whereNotNull('telepon')->where('telepon', '!=', '')->first(); echo 'Sample: ' . \$sample->nama . ' - ' . \$sample->telepon; }"

echo.
echo ========================================
echo    MANUAL TESTING STEPS
echo ========================================
echo.
echo 1. Buka Panel Admin: http://localhost/admin
echo 2. Masuk ke "Pendaftaran Magang"
echo 3. Cek kolom Telepon - harus ada link hijau
echo 4. Klik pada nomor telepon
echo 5. WhatsApp harus terbuka dengan template
echo.
echo 6. Cek tombol "💬 WhatsApp" di aksi
echo 7. Klik tombol tersebut
echo 8. WhatsApp harus terbuka dengan template
echo.
echo ========================================
echo    EXPECTED RESULTS
echo ========================================
echo.
echo ✅ Nomor telepon berwarna hijau dan bisa diklik
echo ✅ Tombol "💬 WhatsApp" tersedia di aksi
echo ✅ Klik nomor/button membuka WhatsApp
echo ✅ Template pesan terisi otomatis dengan nama
echo ✅ Nomor terformat ke internasional (62xxx)
echo.
echo ========================================
echo    WHATSAPP URL FORMAT
echo ========================================
echo.
echo Format: https://wa.me/[NOMOR]?text=[PESAN]
echo Contoh: https://wa.me/6281133667788?text=Halo%20Admin
echo.
pause
