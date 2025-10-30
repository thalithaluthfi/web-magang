# 🚀 Panduan Menjalankan Queue Worker untuk Email Otomatis

## 🎯 **Apa itu Queue Worker?**

Queue Worker adalah proses yang berjalan di background untuk memproses email secara otomatis. Ketika Anda mengklik "Kirim Balasan", email akan masuk ke queue dan diproses oleh worker ini.

## ✅ **Cara Menjalankan Queue Worker**

### **Metode 1: Menggunakan Script Batch (Recommended)**

#### **A. Queue Worker Normal:**
```bash
.\start-queue-worker.bat
```

#### **B. Queue Worker Background:**
```bash
.\start-queue-worker-background.bat
```

#### **C. Email Queue Worker:**
```bash
.\start-email-queue.bat
```

### **Metode 2: Manual Command**

#### **A. Queue Worker Standard:**
```bash
php artisan queue:work
```

#### **B. Queue Worker dengan Verbose:**
```bash
php artisan queue:work --verbose
```

#### **C. Queue Worker Daemon:**
```bash
php artisan queue:work --daemon
```

## 🔧 **Konfigurasi Queue**

### **1. Cek Konfigurasi Queue:**
File: `config/queue.php`
```php
'default' => env('QUEUE_CONNECTION', 'database'),
```

### **2. Cek Environment (.env):**
```env
QUEUE_CONNECTION=database
DB_CONNECTION=sqlite
```

### **3. Cek Database Queue Table:**
```bash
php artisan queue:table
php artisan migrate
```

## 🚀 **Langkah-langkah Menjalankan**

### **Step 1: Pastikan Database Queue Table Ada**
```bash
php artisan queue:table
php artisan migrate
```

### **Step 2: Jalankan Queue Worker**
```bash
.\start-email-queue.bat
```

### **Step 3: Test Email Otomatis**
1. Buka admin panel
2. Klik "Kirim Balasan"
3. Pilih status dan tulis pesan
4. Klik Kirim
5. Cek queue worker untuk proses

## 📊 **Monitoring Queue Worker**

### **Cek Status Queue:**
```bash
php artisan queue:work --verbose
```

### **Cek Failed Jobs:**
```bash
php artisan queue:failed
```

### **Retry Failed Jobs:**
```bash
php artisan queue:retry all
```

### **Clear Failed Jobs:**
```bash
php artisan queue:flush
```

## 🔍 **Troubleshooting**

### **1. Queue Worker Tidak Berjalan:**
```bash
# Cek apakah ada error
php artisan queue:work --verbose

# Restart queue worker
php artisan queue:restart
```

### **2. Email Tidak Terkirim:**
```bash
# Cek failed jobs
php artisan queue:failed

# Cek log
tail -f storage/logs/laravel.log
```

### **3. Database Connection Error:**
```bash
# Cek database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

## 🎯 **Cara Kerja Email Otomatis**

### **1. User Klik "Kirim Balasan":**
- Email masuk ke queue database
- Status: "pending"

### **2. Queue Worker Memproses:**
- Worker membaca queue
- Mengirim email via Laravel Mail
- Status: "processing"

### **3. Email Terkirim:**
- Email berhasil dikirim
- Status: "completed"
- Job dihapus dari queue

## 🔧 **Script Batch yang Tersedia**

### **1. start-queue-worker.bat**
- Queue worker normal
- Menampilkan log verbose
- Mudah dihentikan dengan Ctrl+C

### **2. start-queue-worker-background.bat**
- Queue worker di background
- Berjalan tanpa window
- Sulit dihentikan (perlu task manager)

### **3. start-email-queue.bat**
- Khusus untuk email
- Cek status worker
- Log yang informatif

## 📋 **Best Practices**

### **1. Selalu Jalankan Queue Worker:**
- Queue worker harus berjalan terus
- Restart jika ada error
- Monitor log untuk masalah

### **2. Backup Database:**
- Backup database.sqlite secara berkala
- Queue data tersimpan di database

### **3. Monitor Failed Jobs:**
- Cek failed jobs secara berkala
- Retry jobs yang gagal
- Clear jobs yang tidak perlu

## 🎨 **Kustomisasi Queue Worker**

### **1. Timeout Settings:**
```bash
php artisan queue:work --timeout=60
```

### **2. Memory Limit:**
```bash
php artisan queue:work --memory=512
```

### **3. Sleep Time:**
```bash
php artisan queue:work --sleep=3
```

## 🔄 **Auto Restart Queue Worker**

### **1. Menggunakan Supervisor (Linux):**
```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=8
redirect_stderr=true
stdout_logfile=/path/to/worker.log
```

### **2. Menggunakan Windows Service:**
- Install NSSM (Non-Sucking Service Manager)
- Buat service untuk queue worker
- Auto start dengan Windows

## 📞 **Troubleshooting Lanjutan**

### **Jika Queue Worker Tidak Berfungsi:**

1. **Cek Database Connection:**
   ```bash
   php artisan tinker
   >>> DB::connection()->getPdo();
   ```

2. **Cek Queue Table:**
   ```bash
   php artisan tinker
   >>> DB::table('jobs')->count();
   ```

3. **Cek Failed Jobs:**
   ```bash
   php artisan queue:failed
   ```

4. **Restart Queue Worker:**
   ```bash
   php artisan queue:restart
   ```

### **Jika Email Tidak Terkirim:**

1. **Cek Email Configuration:**
   ```bash
   php artisan tinker
   >>> config('mail')
   ```

2. **Test Email Manual:**
   ```bash
   php artisan tinker
   >>> Mail::raw('Test', function($msg) { $msg->to('test@example.com')->subject('Test'); });
   ```

3. **Cek Log:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

## 🎯 **Rekomendasi**

### **Untuk Development:**
- Gunakan `.\start-email-queue.bat`
- Monitor log dengan verbose
- Restart jika ada error

### **Untuk Production:**
- Gunakan supervisor atau Windows service
- Monitor failed jobs
- Backup database secara berkala

---

**Status**: ✅ **SIAP DIGUNAKAN**

**Terakhir diupdate**: 2025-01-27

**Queue worker sudah siap untuk email otomatis!** 🎉
