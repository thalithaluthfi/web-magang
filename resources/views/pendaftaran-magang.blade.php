@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');
    
    .hero-section {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #cbd5e1 100%);
        color: #1e293b;
        padding: 120px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        opacity: 0.6;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
    }
    
    .form-container {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(203, 213, 225, 0.5);
        border-radius: 12px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        padding: 40px;
        margin-top: -50px;
        position: relative;
        z-index: 3;
        backdrop-filter: blur(10px);
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-label {
        font-family: 'Inter', sans-serif;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
        display: block;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .form-control {
        border: 2px solid #cbd5e1;
        border-radius: 8px;
        padding: 15px 20px;
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #ffffff;
        color: #1e293b;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    
    .form-control:focus {
        border-color: #64748b;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.1);
        background: #ffffff;
        outline: none;
        color: #1e293b;
    }
    
    .form-control::placeholder {
        color: #94a3b8;
        font-family: 'Inter', sans-serif;
    }
    .is-invalid { 
        border-color: #e53e3e !important; 
        box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1) !important;
    }
    
    .file-upload {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    
    .file-upload input[type=file] {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }
    
    .file-upload-label {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        border: 2px dashed #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        color: #64748b;
        font-family: 'Inter', sans-serif;
    }
    
    .file-upload-label:hover {
        border-color: #64748b;
        background: #f1f5f9;
        color: #475569;
    }
    
    .file-upload-icon {
        font-size: 24px;
        margin-right: 10px;
    }
    
    .btn-submit {
        background: #475569;
        border: none;
        color: white;
        padding: 15px 40px;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(71, 85, 105, 0.3);
        width: 100%;
    }
    
    .btn-submit:hover {
        background: #334155;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(71, 85, 105, 0.4);
    }
    
    .btn-submit:active {
        transform: translateY(0);
    }
    
    .success-container {
        text-align: center;
        padding: 60px 40px;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        color: #1e293b;
        border-radius: 12px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        font-family: 'Inter', sans-serif;
        border: 1px solid rgba(203, 213, 225, 0.5);
    }
    
    .success-icon {
        font-size: 64px;
        margin-bottom: 20px;
        display: block;
    }
    
    .section-title {
        font-family: 'Inter', sans-serif;
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 25px;
        color: #1e293b;
        text-shadow: none;
        line-height: 1.2;
    }
    
    .section-subtitle {
        font-family: 'Inter', sans-serif;
        font-size: 1.4rem;
        color: #64748b;
        margin-bottom: 40px;
        text-shadow: none;
        line-height: 1.5;
        font-weight: 400;
    }
    
    .form-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 18px;
    }
    
    .form-group-icon {
        position: relative;
    }
    
    .form-group-icon .form-control {
        padding-left: 50px;
    }
    
    .row {
        margin: 0 -15px;
    }
    
    .col-md-6 {
        padding: 0 15px;
    }
    
    @media (max-width: 768px) {
        .form-container {
            margin: 20px;
            padding: 30px 20px;
        }
        
        .hero-section {
            padding: 80px 0;
        }
        
        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1.3;
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            line-height: 1.4;
        }
        
        .form-control {
            font-size: 14px;
            padding: 12px 15px;
        }
        
        .btn-submit {
            font-size: 14px;
            padding: 12px 30px;
        }
    }
</style>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 class="section-title">Program Magang Terbuka</h1>
            <p class="section-subtitle">Bergabunglah dengan kami untuk mendapatkan pengalaman kerja nyata dan mengembangkan keterampilan profesional Anda</p>
        </div>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-container">
                {{-- Jika pendaftaran berhasil, tampilkan ucapan terima kasih --}}
                @if(session('success'))
                    <div class="success-container">
                        <div class="text-center">
                            <span class="success-icon" style="font-size: 4rem; display: block; margin-bottom: 20px;">✓</span>
                            <h2 style="color: #1e293b; margin-bottom: 20px;">Pendaftaran Berhasil!</h2>
                            <div class="alert alert-success" style="border: 1px solid rgba(203, 213, 225, 0.5); background: linear-gradient(135deg, #f8fafc, #e2e8f0); color: #1e293b; border-radius: 15px; padding: 20px;">
                                <h4 style="margin-bottom: 15px;">{{ session('success') }}</h4>
                                <hr style="border-color: rgba(100, 116, 139, 0.3); margin: 20px 0;">
                                <div style="background: rgba(100, 116, 139, 0.1); padding: 15px; border-radius: 10px; margin: 15px 0;">
                                    <h5 style="margin-bottom: 10px;">Status Pendaftaran:</h5>
                                    <p style="margin-bottom: 5px;">• Data Anda sudah kami terima dan sedang diproses</p>
                                    <p style="margin-bottom: 5px;">• Pegawai Kominfo akan menghubungi Anda dalam 1-2 hari kerja</p>
                                    <p style="margin-bottom: 0;">• Silakan cek email Anda untuk konfirmasi</p>
                                </div>
                                <hr style="border-color: rgba(100, 116, 139, 0.3); margin: 20px 0;">
                                <p style="margin-bottom: 0; font-style: italic;">
                                    <strong>Salam hangat,</strong><br>
                                    Pegawai Kominfo
                                </p>
                            </div>
                            <div class="mt-4">
                                <a href="/" class="btn btn-primary me-2">Kembali ke Home</a>
                                <a href="/pendaftaran-magang" class="btn btn-outline-primary">Daftar Lagi</a>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Formulir pendaftaran --}}
                    <h3 class="text-center mb-4" style="color: #1e293b; font-family: 'Inter', sans-serif; font-weight: 800; font-size: 2rem; text-shadow: none;">Formulir Pendaftaran Magang</h3>
                    <p class="text-center mb-5" style="color: #64748b; font-family: 'Inter', sans-serif; font-weight: 600; font-size: 1.1rem; line-height: 1.6;">Lengkapi data diri Anda dengan benar untuk memulai perjalanan magang yang menginspirasi</p>
                    
                    {{-- Tampilkan error jika ada --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    <form action="/pendaftaran-magang" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group form-group-icon">
                                    <i class="form-icon">•</i>
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Masukkan nama lengkap Anda" value="{{ old('nama') }}" required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-group-icon">
                                    <i class="form-icon">•</i>
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="contoh@email.com" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group form-group-icon">
                                    <i class="form-icon">•</i>
                                    <label class="form-label">Nomor Telepon</label>
                                    <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" placeholder="08xxxxxxxxxx" value="{{ old('telepon') }}">
                                    @error('telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-group-icon">
                                    <i class="form-icon">•</i>
                                    <label class="form-label">Nama Kampus</label>
                                    <input type="text" name="kampus" class="form-control @error('kampus') is-invalid @enderror" placeholder="Nama universitas/institut" value="{{ old('kampus') }}" required>
                                    @error('kampus')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group form-group-icon">
                            <i class="form-icon">•</i>
                            <label class="form-label">Jurusan/Program Studi</label>
                            <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror" placeholder="Contoh: Teknik Informatika, Manajemen, dll" value="{{ old('jurusan') }}" required>
                            @error('jurusan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Upload Surat Pengantar (PDF)</label>
                            <div class="file-upload">
                                <input type="file" name="surat" accept=".pdf" id="surat-upload" class="@error('surat') is-invalid @enderror">
                                <label for="surat-upload" class="file-upload-label">
                                    <span class="file-upload-icon">📄</span>
                                    <span>Pilih surat pengantar atau drag & drop di sini</span>
                                </label>
                            </div>
                            @error('surat')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group mt-5">
                            <button type="submit" class="btn-submit">
                                Kirim Pendaftaran
                            </button>
                        </div>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                Data Anda akan kami jaga kerahasiaannya dan hanya digunakan untuk keperluan seleksi magang
                            </small>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
// File upload preview
document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function(e) {
        const label = this.nextElementSibling;
        const fileName = e.target.files[0]?.name;
        
        if (fileName) {
            label.innerHTML = `
                <span class="file-upload-icon">✓</span>
                <span>${fileName}</span>
            `;
            label.style.borderColor = '#64748b';
            label.style.backgroundColor = '#f1f5f9';
            label.style.color = '#475569';
        }
    });
});

// Form validation
document.querySelector('form')?.addEventListener('submit', function(e) {
    const requiredFields = this.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Mohon lengkapi semua field yang wajib diisi!');
    }
});
</script>
@endsection