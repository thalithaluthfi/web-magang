# 📧 Panduan Admin - Sistem Balasan Email Otomatis

## 🎯 Overview
Sistem ini memungkinkan admin untuk membalas email pendaftar magang secara otomatis dengan fitur yang lebih user-friendly dan robust.

## 🚀 Fitur Baru yang Tersedia

### 1. **Kirim Balasan Individual**
- **Lokasi**: Panel Admin → Pendaftaran Magang → Klik tombol "Kirim Balasan"
- **Fitur**:
  - Pilih status (Diterima/Ditolak)
  - Tulis nama admin yang akan muncul di email
  - Tambahkan pesan khusus untuk pendaftar
  - Pilih mode pengiriman (Queue/Synchronous)

### 2. **Kirim Balasan Massal**
- **Lokasi**: Panel Admin → Pendaftaran Magang → Pilih beberapa pendaftar → "Kirim Balasan Massal"
- **Fitur**:
  - Kirim balasan ke multiple pendaftar sekaligus
  - Pesan yang sama untuk semua pendaftar
  - Mode queue untuk performa yang lebih baik

### 3. **Template Email yang Dikustomisasi**
- Email dengan desain yang lebih menarik
- Nama admin yang bisa dikustomisasi
- Pesan khusus yang bisa ditambahkan
- Status yang jelas (Diterima/Ditolak)

## 📋 Cara Menggunakan Sistem

### **Langkah 1: Pastikan Queue Worker Berjalan**
```bash
# Jalankan salah satu command berikut:
php artisan queue:work

# Atau gunakan script batch (Windows):
start-queue-worker.bat
```

### **Langkah 2: Kirim Balasan Individual**

1. **Buka Panel Admin** → Pendaftaran Magang
2. **Cari pendaftar** yang ingin dibalas
3. **Klik tombol "Kirim Balasan"** (hanya muncul untuk status pending)
4. **Isi form**:
   - **Status Balasan**: Pilih "Diterima" atau "Ditolak"
   - **Nama Admin**: Tulis nama admin (contoh: "Pegawai Kominfo", "Budi Santoso")
   - **Pesan Tambahan**: Tulis pesan khusus (opsional)
   - **Kirim via Queue**: Centang untuk performa lebih baik
5. **Klik "Kirim"**

### **Langkah 3: Kirim Balasan Massal**

1. **Pilih beberapa pendaftar** dengan checkbox
2. **Klik "Kirim Balasan Massal"**
3. **Isi form**:
   - **Status Balasan**: Pilih "Diterima" atau "Ditolak"
   - **Nama Admin**: Tulis nama admin
   - **Pesan Tambahan**: Pesan yang sama untuk semua pendaftar
   - **Kirim via Queue**: Centang untuk performa lebih baik
4. **Klik "Kirim"**

## 🔧 Konfigurasi Email

### **Mode Development (Testing)**
```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@kantorxyz.com"
MAIL_FROM_NAME="Kantor XYZ"
```

### **Mode Production (Gmail SMTP)**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="Kantor XYZ"
```

## 📊 Monitoring & Troubleshooting

### **Cek Status Queue**
```bash
# Cek queue jobs
php artisan queue:work --once

# Cek failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all
```

### **Cek Log Email**
- **Development**: `storage/logs/laravel.log`
- **Production**: Cek log aplikasi server

### **Troubleshooting Umum**

1. **Email tidak terkirim**:
   - Pastikan queue worker berjalan
   - Cek konfigurasi email di `.env`
   - Cek log untuk error details

2. **Queue tidak berjalan**:
   - Jalankan `php artisan queue:work`
   - Atau gunakan `start-queue-worker.bat`

3. **Email masuk spam**:
   - Pastikan konfigurasi SPF/DKIM
   - Gunakan email domain yang valid

## 🎨 Template Email

### **Struktur Email Balasan**
- **Header**: Logo perusahaan dengan gradient sesuai status
- **Greeting**: Nama pendaftar
- **Status Box**: Status dengan warna yang sesuai
- **Pesan Khusus**: Pesan dari admin (jika ada)
- **Footer**: Nama admin dan kontak perusahaan

### **Warna Status**
- **Diterima**: Hijau (success)
- **Ditolak**: Merah (danger)
- **Pending**: Biru (info)

## 📈 Best Practices

### **Untuk Admin**
1. **Selalu gunakan Queue** untuk performa yang lebih baik
2. **Tulis nama admin yang jelas** untuk profesionalitas
3. **Tambahkan pesan khusus** untuk personal touch
4. **Test email** di mode development terlebih dahulu

### **Untuk Sistem**
1. **Monitor queue worker** secara berkala
2. **Backup konfigurasi email** sebelum perubahan
3. **Log semua aktivitas email** untuk audit
4. **Test email** sebelum production

## 🚨 Notifikasi Sistem

### **Notifikasi Sukses**
- ✅ "Email balasan berhasil dikirim!"
- ✅ "Email balasan sedang diproses!"

### **Notifikasi Warning**
- ⚠️ "Status berhasil diupdate, namun email tidak dapat dikirim"
- ⚠️ "Beberapa email gagal dikirim"

### **Notifikasi Error**
- ❌ "Email tidak valid"
- ❌ "Queue worker tidak berjalan"

## 📞 Support

Jika mengalami masalah:
1. Cek log di `storage/logs/laravel.log`
2. Pastikan queue worker berjalan
3. Verifikasi konfigurasi email
4. Hubungi developer untuk bantuan teknis

---

**Terakhir diupdate**: {{ date('Y-m-d H:i:s') }}
**Versi**: 2.0
**Status**: Production Ready ✅
