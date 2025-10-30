# 📧 Panduan Email Otomatis - Sistem Magang

## 🎯 Overview
Sistem ini telah dikonfigurasi untuk mengirim email secara otomatis menggunakan Laravel Queue. Email akan dikirim secara asynchronous untuk performa yang lebih baik.

## 🚀 Cara Menjalankan Email Otomatis

### 1. **Jalankan Queue Worker (WAJIB)**
```bash
# Opsi 1: Menggunakan script batch (Windows)
start-queue-worker.bat

# Opsi 2: Menggunakan command Laravel
php artisan queue:start-worker

# Opsi 3: Background mode
start-queue-worker-background.bat
```

### 2. **Verifikasi Konfigurasi Email**
Pastikan file `.env` memiliki konfigurasi email yang benar:

```env
# Untuk Development (Email disimpan di log)
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@kantorxyz.com"
MAIL_FROM_NAME="Kantor XYZ"

# Untuk Production dengan Gmail SMTP
# MAIL_MAILER=smtp
# MAIL_HOST=smtp.gmail.com
# MAIL_PORT=587
# MAIL_USERNAME=your-email@gmail.com
# MAIL_PASSWORD=your-app-password
# MAIL_ENCRYPTION=tls
```

## 📋 Email yang Dikirim Otomatis

### 1. **Email Konfirmasi Pendaftar**
- **Trigger**: Setelah pendaftaran berhasil
- **Penerima**: Email pendaftar
- **Job**: `SendPendaftaranEmailJob`
- **Template**: `emails.pendaftaran-magang`

### 2. **Email Notifikasi Admin**
- **Trigger**: Setelah pendaftaran berhasil
- **Penerima**: Admin (email dari config)
- **Job**: `SendNotifikasiAdminEmailJob`
- **Template**: HTML inline

### 3. **Email Update Status**
- **Trigger**: Saat admin mengubah status pendaftaran
- **Penerima**: Email pendaftar
- **Job**: Otomatis via Filament
- **Template**: `emails.status-magang`

## 🔧 Troubleshooting

### Queue Worker Tidak Berjalan
```bash
# Cek status queue
php artisan queue:work --once

# Cek failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all
```

### Email Tidak Terkirim
1. **Cek log file**: `storage/logs/laravel.log`
2. **Cek queue jobs**: `php artisan queue:work --once`
3. **Cek konfigurasi email** di `.env`

### Database Queue
```bash
# Migrate queue tables (jika belum)
php artisan migrate

# Cek jobs table
php artisan tinker
>>> DB::table('jobs')->count()
```

## 📊 Monitoring

### Cek Status Queue
```bash
# Lihat jobs yang pending
php artisan queue:monitor

# Lihat failed jobs
php artisan queue:failed
```

### Log Monitoring
```bash
# Lihat log real-time
tail -f storage/logs/laravel.log

# Filter email logs
grep "email" storage/logs/laravel.log
```

## 🎛️ Konfigurasi Lanjutan

### Queue Configuration
File: `config/queue.php`
- **Driver**: `database` (default)
- **Retry**: 3 kali
- **Timeout**: 60 detik
- **Memory**: 128MB

### Email Configuration
File: `config/mail.php`
- **Default Mailer**: `log` (development)
- **From Address**: `noreply@kantorxyz.com`
- **From Name**: `Kantor XYZ`

## 🚨 Important Notes

1. **Queue Worker HARUS berjalan** agar email terkirim
2. **Jangan tutup terminal** yang menjalankan queue worker
3. **Untuk production**, gunakan supervisor atau systemd
4. **Backup database** secara berkala
5. **Monitor log files** untuk error

## 🔄 Restart Queue Worker
Jika ada perubahan kode, restart queue worker:
```bash
# Stop worker (Ctrl+C)
# Kemudian jalankan lagi
php artisan queue:start-worker
```

## 📈 Performance Tips

1. **Gunakan Redis** untuk queue yang lebih cepat
2. **Tune timeout** sesuai kebutuhan
3. **Monitor memory usage**
4. **Setup monitoring** untuk production

---
**Status**: ✅ Email automation siap digunakan!
**Last Updated**: $(date)
