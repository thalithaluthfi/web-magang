# 🔧 Panduan Troubleshooting Email - Sistem Magang

## 🚨 Masalah: "Silakan hubungi secara manual"

Notifikasi ini muncul ketika email gagal dikirim. Berikut adalah langkah-langkah untuk mengatasinya:

## 🔍 **Diagnosis Masalah**

### **Langkah 1: Test Konfigurasi Email**
```bash
# Jalankan script test
test-email.bat

# Atau manual:
php artisan tinker --execute="echo 'MAIL_MAILER: ' . config('mail.default');"
```

### **Langkah 2: Cek Log Error**
```bash
# Cek log terbaru
type storage\logs\laravel.log | findstr "Email"

# Atau gunakan PowerShell
Get-Content storage\logs\laravel.log | Select-Object -Last 20
```

### **Langkah 3: Test Email dengan Log Driver**
```bash
# Jalankan script troubleshooting
fix-email-troubleshooting.bat
```

## 🛠️ **Solusi Berdasarkan Error**

### **1. Error Authentication (Gagal Login)**
```
Error: Authentication failed
```
**Solusi:**
1. **Gunakan App Password Gmail** (bukan password biasa)
2. **Aktifkan 2FA** di Gmail
3. **Generate App Password**:
   - Buka Google Account → Security
   - 2-Step Verification → App passwords
   - Generate password baru
   - Copy ke `MAIL_PASSWORD` di `.env`

### **2. Error Connection (Tidak bisa konek)**
```
Error: Connection refused / Timeout
```
**Solusi:**
1. **Cek koneksi internet**
2. **Cek firewall** (port 587)
3. **Cek proxy settings**
4. **Gunakan port alternatif** (465 dengan SSL)

### **3. Error SMTP Server**
```
Error: SMTP server rejected connection
```
**Solusi:**
1. **Cek host dan port**:
   ```env
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_ENCRYPTION=tls
   ```
2. **Cek username** (harus sama dengan FROM_ADDRESS)
3. **Cek App Password** (16 karakter)

## 🔧 **Konfigurasi Email yang Benar**

### **File .env yang Benar:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-16-char-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Admin Magang"
```

### **Alternatif untuk Gmail:**
```env
# Port 465 dengan SSL
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
```

## 🚀 **Langkah-langkah Perbaikan**

### **Step 1: Backup Konfigurasi**
```bash
copy .env .env.backup
```

### **Step 2: Test dengan Log Driver**
```bash
# Ubah ke log driver
# Edit .env: MAIL_MAILER=log
php artisan config:clear
```

### **Step 3: Test Email**
```bash
# Test kirim email
# Cek di storage/logs/laravel.log
```

### **Step 4: Kembali ke SMTP**
```bash
# Restore backup
copy .env.backup .env
php artisan config:clear
```

## 📊 **Monitoring Email**

### **Cek Status Queue:**
```bash
php artisan queue:work --once
php artisan queue:failed
```

### **Cek Log Email:**
```bash
# Windows
type storage\logs\laravel.log | findstr "Mail"

# PowerShell
Get-Content storage\logs\laravel.log | Select-String "Mail"
```

## 🎯 **Notifikasi Error yang Lebih Spesifik**

Sistem sekarang memberikan notifikasi yang lebih informatif:

- ❌ **Error Konfigurasi Email**: Gagal autentikasi
- ❌ **Error Koneksi Email**: Tidak bisa terhubung ke server
- ❌ **Error Server Email**: Server menolak koneksi
- ⚠️ **Status berhasil diupdate**: Error lainnya

## 🔄 **Alternatif Solusi**

### **1. Gunakan Queue Database**
```env
QUEUE_CONNECTION=database
```
```bash
php artisan queue:table
php artisan migrate
php artisan queue:work
```

### **2. Gunakan Mailtrap (Development)**
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
```

### **3. Gunakan SendGrid/Mailgun**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your-sendgrid-api-key
```

## 📞 **Support**

Jika masih bermasalah:

1. **Cek log error** di `storage/logs/laravel.log`
2. **Test dengan log driver** terlebih dahulu
3. **Pastikan App Password Gmail** benar
4. **Cek koneksi internet** dan firewall
5. **Hubungi developer** dengan log error

---

**Terakhir diupdate**: {{ date('Y-m-d H:i:s') }}
**Status**: Production Ready ✅
