@extends('layouts.app')

@section('content')
<style>
    
    .hero-modern {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #cbd5e1 100%);
        color: #1e293b;
        padding: 96px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
        font-family: Arial, sans-serif;
    }
    
    .hero-modern::before {
        content: none;
    }
    .hero-modern::after {
        content: '';
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(1200px 500px at 50% 0%, rgba(255, 200, 150, 0.12), rgba(0,0,0,0) 60%);
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
    }
    
    .hero-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
        font-family: Arial, sans-serif;
        letter-spacing: 0.5px;
        text-transform: none;
        text-shadow: none;
        transform: none;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
        margin-bottom: 36px;
        opacity: 1;
        font-weight: 400;
        line-height: 1.7;
        max-width: 720px;
        margin-left: auto;
        margin-right: auto;
        font-family: Arial, sans-serif;
        color: #64748b;
    }
    
    .btn-hero {
        background: #475569;
        border: 1px solid #334155;
        color: #ffffff;
        padding: 14px 28px;
        border-radius: 999px;
        font-size: 1rem;
        font-weight: 600;
        font-family: Arial, sans-serif;
        transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease, border-color 0.15s ease;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 6px 20px rgba(71, 85, 105, 0.25);
        letter-spacing: 0.3px;
        text-transform: none;
        transform: none;
    }
    
    .btn-hero:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 28px rgba(71, 85, 105, 0.38);
        color: #ffffff;
        background: #334155;
        border-color: #1e293b;
    }
    .btn-hero:focus-visible {
        outline: none;
        box-shadow: 0 0 0 4px rgba(71, 85, 105, 0.25);
    }
    
    .section-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: #1e293b;
        text-align: center;
        font-family: Arial, sans-serif;
        letter-spacing: 0.3px;
        text-transform: none;
        transform: none;
        text-shadow: none;
    }
    .section-title::after {
        content: '';
        display: block;
        width: 72px;
        height: 3px;
        margin: 12px auto 0;
        border-radius: 2px;
        background: linear-gradient(90deg, #64748b, #475569);
        opacity: 0.9;
    }
    
    .benefit-card {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 16px;
        padding: 32px 26px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        border: 1px solid rgba(203, 213, 225, 0.5);
        height: 100%;
        position: relative;
        font-family: Arial, sans-serif;
        transform: none;
    }
    
    .benefit-card:nth-child(even) {
    }
    
    .benefit-card:hover {
        transform: translateY(-2px) scale(1.01);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        border-color: rgba(148, 163, 184, 0.7);
    }
    
    .benefit-icon {
        width: 56px;
        height: 56px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 14px;
        color: #64748b;
        background: rgba(100, 116, 139, 0.1);
        border: 1px solid rgba(100, 116, 139, 0.2);
        border-radius: 50%;
        box-shadow: 0 6px 18px rgba(100, 116, 139, 0.1);
    }
    
    .benefit-title {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: #1e293b;
        font-family: Arial, sans-serif;
        letter-spacing: 0.2px;
        text-transform: none;
    }
    
    .benefit-desc {
        color: #64748b;
        line-height: 1.75;
        font-size: 1rem;
        font-family: Arial, sans-serif;
    }
    
    .requirement-item {
        background: rgba(255, 255, 255, 0.8);
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 16px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(203, 213, 225, 0.5);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        font-family: Arial, sans-serif;
        transform: none;
    }
    
    .requirement-item:nth-child(even) {
    }
    
    .requirement-item:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        border-color: rgba(148, 163, 184, 0.7);
    }
    
    .requirement-icon {
        font-size: 1.6rem;
        margin-right: 12px;
        color: #64748b;
        filter: none;
        opacity: 1;
    }
    
    .timeline {
        position: relative;
        padding: 40px 0;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(to bottom, rgba(100,116,139,0.6), rgba(148,163,184,0.2));
        transform: translateX(-50%);
        border-radius: 2px;
        box-shadow: none;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 50px;
        width: 50%;
    }
    
    .timeline-item:nth-child(odd) {
        left: 0;
        padding-right: 50px;
        text-align: right;
    }
    
    .timeline-item:nth-child(even) {
        left: 50%;
        padding-left: 50px;
        text-align: left;
    }
    
    .timeline-content {
        background: rgba(255, 255, 255, 0.9);
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: relative;
        border: 1px solid rgba(203, 213, 225, 0.5);
        font-family: Arial, sans-serif;
        transform: none;
        color: #1e293b;
    }
    .timeline-content h4 { color: #1e293b; margin-bottom: 8px; }
    .timeline-content p { color: #64748b; margin-bottom: 8px; }
    .timeline-content small { color: #64748b !important; }
    
    .timeline-item:nth-child(even) .timeline-content {
    }
    
    .timeline-content::before {
        content: '';
        position: absolute;
        top: 50%;
        width: 0;
        height: 0;
        border: 12px solid transparent;
    }
    
    .timeline-item:nth-child(odd) .timeline-content::before {
        right: -24px;
        border-left-color: rgba(255, 255, 255, 0.9);
    }
    
    .timeline-item:nth-child(even) .timeline-content::before {
        left: -24px;
        border-right-color: rgba(255, 255, 255, 0.9);
    }
    
    .timeline-dot {
        position: absolute;
        top: 50%;
        width: 14px;
        height: 14px;
        background: #64748b;
        border-radius: 50%;
        transform: translateY(-50%);
        z-index: 2;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.35);
    }
    
    .timeline-item:nth-child(odd) .timeline-dot {
        right: -9px;
    }
    
    .timeline-item:nth-child(even) .timeline-dot {
        left: -9px;
    }
    
    .contact-card {
        background: rgba(255, 255, 255, 0.9);
        color: #1e293b;
        border-radius: 12px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(203, 213, 225, 0.5);
        font-family: Arial, sans-serif;
        transform: none;
    }
    .contact-card a {
        color: #475569;
        text-decoration: none;
        border-bottom: 1px solid rgba(100, 116, 139, 0.35);
        transition: border-color 0.15s ease, color 0.15s ease;
    }
    .contact-card a:hover {
        color: #1e293b;
        border-bottom-color: rgba(100, 116, 139, 0.65);
    }
    
    .contact-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 16px;
        font-size: 1rem;
        font-weight: 500;
        font-family: Arial, sans-serif;
        color: #94a3b8;
    }
    
    .contact-icon {
        font-size: 1.2rem;
        margin-right: 10px;
        filter: none;
        opacity: 0.95;
        color: #38bdf8;
    }
    
    .stats-section {
        padding: 80px 0;
        position: relative;
    }
    
    .stats-section::before { content: none; }
    
    .stat-item {
        text-align: center;
        padding: 16px;
        position: relative;
        z-index: 2;
    }
    
    .stat-number {
        font-size: 2.75rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
        font-family: Arial, sans-serif;
        letter-spacing: 0.3px;
        text-shadow: none;
        transform: none;
    }
    
    .stat-label {
        font-size: 0.95rem;
        color: #64748b;
        font-weight: 500;
        font-family: Arial, sans-serif;
        text-transform: none;
        letter-spacing: 0.3px;
    }
    
    .floating-elements { display: none; }
    
    .hand-drawn-border {
        position: relative;
    }
    
    .hand-drawn-border::before { content: none; }
    
    .handwritten-note {
        background: rgba(248, 250, 252, 0.8);
        border: 1px solid rgba(203, 213, 225, 0.5);
        border-radius: 12px;
        padding: 16px;
        margin: 16px 0;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
        transform: none;
        font-family: Arial, sans-serif;
        font-size: 0.95rem;
        color: #475569;
        position: relative;
    }
    
    .handwritten-note::before { content: none; }
    
    .benefits-section {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding-top: 64px;
        padding-bottom: 64px;
        border-top: 1px solid rgba(203, 213, 225, 0.3);
        border-bottom: 1px solid rgba(203, 213, 225, 0.3);
    }
    
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .timeline::before {
            left: 30px;
        }
        
        .timeline-item {
            width: 100%;
            left: 0 !important;
            padding-left: 70px !important;
            padding-right: 0 !important;
            text-align: left !important;
        }
        
        .timeline-dot {
            left: 20px !important;
            right: auto !important;
        }
        
        .timeline-content::before {
            left: -30px !important;
            right: auto !important;
            border-right-color: white !important;
            border-left-color: transparent !important;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-modern">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Program Penerimaan Mahasiswa Magang</h1>
            <p class="hero-subtitle">Dapatkan pengalaman kerja nyata dan kembangkan karier Anda bersama Kantor Kominfo.</p>
            <a href="/pendaftaran-magang" class="btn-hero">Daftar Sekarang</a>
            
            <div class="handwritten-note" style="max-width: 500px; margin: 40px auto 0;">
                <strong>💡 Catatan Penting:</strong> Program ini untuk mahasiswa yang ingin belajar sambil berkontribusi di proyek nyata. Kami yakin setiap mahasiswa punya potensi besar.
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section" style="background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Mahasiswa Magang</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">95%</div>
                    <div class="stat-label">Tingkat Kepuasan</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">80%</div>
                    <div class="stat-label">Diterima Kerja</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">5+</div>
                    <div class="stat-label">Tahun Pengalaman</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Program -->
<section class="benefits-section">
    <div class="container">
    <h2 class="section-title">Mengapa Memilih Program Magang Kami?</h2>
    
    <div class="handwritten-note" style="max-width: 800px; margin: 0 auto 40px;">
        <strong>✍️ Dari Pegawai Kominfo:</strong> "Kami mencari mahasiswa dengan semangat belajar dan kemauan berkontribusi. Anda akan didampingi mentor berpengalaman."
    </div>
    
    <div class="row mt-5 justify-content-center">
        <!-- Row 1: 2 cards -->
        <div class="col-lg-5 col-md-6 mb-4">
            <div class="benefit-card hand-drawn-border">
                <span class="benefit-icon">🎯</span>
                <h3 class="benefit-title">Pengalaman Nyata</h3>
                <p class="benefit-desc">Terlibat dalam proyek nyata yang berdampak pada bisnis dan masyarakat.</p>
            </div>
        </div>
        <div class="col-lg-5 col-md-6 mb-4">
            <div class="benefit-card hand-drawn-border">
                <span class="benefit-icon">👥</span>
                <h3 class="benefit-title">Mentorship Profesional</h3>
                <p class="benefit-desc">Bimbingan langsung dari mentor berpengalaman untuk perkembangan karier Anda.</p>
            </div>
        </div>
        
        <!-- Row 2: 2 cards -->
        <div class="col-lg-5 col-md-6 mb-4">
            <div class="benefit-card hand-drawn-border">
                <span class="benefit-icon">🚀</span>
                <h3 class="benefit-title">Skill Development</h3>
                <p class="benefit-desc">Kembangkan keterampilan teknis dan soft skills yang dibutuhkan industri.</p>
            </div>
        </div>
        <div class="col-lg-5 col-md-6 mb-4">
            <div class="benefit-card hand-drawn-border">
                <span class="benefit-icon">💼</span>
                <h3 class="benefit-title">Networking</h3>
                <p class="benefit-desc">Bangun jaringan profesional dengan rekan kerja dan praktisi industri.</p>
            </div>
        </div>
        
        <!-- Row 3: 1 centered card -->
        <div class="col-lg-5 col-md-6 mb-4">
            <div class="benefit-card hand-drawn-border">
                <span class="benefit-icon">📜</span>
                <h3 class="benefit-title">Sertifikat</h3>
                <p class="benefit-desc">Dapatkan sertifikat magang yang diakui industri.</p>
            </div>
        </div>
    </div>
    </div>
</section>

<!-- Persyaratan -->
<section class="py-5" style="background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);">
    <div class="container">
        <h2 class="section-title">Persyaratan Pendaftaran</h2>
        
        <div class="handwritten-note" style="max-width: 600px; margin: 0 auto 40px;">
            <strong>⚡ Catatan:</strong> Jika ada berkas yang belum lengkap, hubungi tim kami. Kami akan membantu proses kelengkapannya.
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="requirement-item">
                    <div class="d-flex align-items-center">
                        <span class="requirement-icon">🎓</span>
                        <div>
                            <h5 class="mb-1" style="color:#1e293b">Mahasiswa Aktif</h5>
                            <p class="mb-0" style="color:#64748b">Terdaftar sebagai mahasiswa aktif minimal semester 5 di perguruan tinggi terakreditasi (lampirkan KRS/KTM).</p>
                        </div>
                    </div>
                </div>
                <div class="requirement-item">
                    <div class="d-flex align-items-center">
                        <span class="requirement-icon">📋</span>
                        <div>
                            <h5 class="mb-1" style="color:#1e293b">Surat Pengantar</h5>
                            <p class="mb-0" style="color:#64748b">Surat pengantar/permohonan magang resmi dari kampus, ditandatangani pihak berwenang.</p>
                        </div>
                    </div>
                </div>
                <div class="requirement-item">
                    <div class="d-flex align-items-center">
                        <span class="requirement-icon">⏰</span>
                        <div>
                            <h5 class="mb-1" style="color:#1e293b">Komitmen Waktu</h5>
                            <p class="mb-0" style="color:#64748b">Full-time minimal 3 bulan (Senin–Jumat). Jam kerja mengikuti kebijakan kantor.</p>
                        </div>
                    </div>
                </div>
                <div class="requirement-item">
                    <div class="d-flex align-items-center">
                        <span class="requirement-icon">📝</span>
                        <div>
                            <h5 class="mb-1" style="color:#1e293b">Formulir Online</h5>
                            <p class="mb-0" style="color:#64748b">Isi formulir online dengan data akurat dan unggah dokumen wajib (CV, KRS/KTM, surat pengantar).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Timeline Proses -->
<section class="py-5" style="background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);">
    <div class="container">
        <h2 class="section-title">Proses Seleksi</h2>
        
        <div class="handwritten-note" style="max-width: 700px; margin: 0 auto 50px;">
            <strong>⚡ Timeline:</strong> Proses seleksi berlangsung 2–3 minggu. Status pendaftaran dikirim via email dan WhatsApp. Silakan hubungi kami jika ada pertanyaan.
        </div>
        
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>1. Pendaftaran Online</h4>
                    <p>Isi formulir pendaftaran dan upload dokumen yang diperlukan</p>
                    <small style="color: #64748b; font-style: italic;">⏰ Waktu: 1-2 hari</small>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>2. Seleksi Administrasi</h4>
                    <p>Pegawai Kominfo akan mengecek kelengkapan dokumen dan persyaratan</p>
                    <small style="color: #64748b; font-style: italic;">⏰ Waktu: 3-5 hari kerja</small>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>3. Wawancara Online</h4>
                    <p>Wawancara dengan Pegawai Kominfo dan divisi terkait</p>
                    <small style="color: #64748b; font-style: italic;">⏰ Waktu: 30-45 menit</small>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>4. Pengumuman Hasil</h4>
                    <p>Hasil seleksi akan diumumkan via email dalam 1-2 minggu</p>
                    <small style="color: #64748b; font-style: italic;">⏰ Waktu: 1-2 minggu</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kontak -->
<section class="py-5" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="contact-card">
                    <h2 class="mb-4">Hubungi Kami</h2>
                    <p class="mb-4">Ada pertanyaan tentang program magang? Tim kami siap membantu.</p>
                    
                    <div class="handwritten-note" style="background: rgba(248, 250, 252, 0.8); margin: 20px 0; transform: rotate(0.3deg);">
                        <strong>⚡ Pesan dari Tim:</strong> "Jangan ragu menghubungi kami kapan saja. Kami senang menjawab pertanyaan Anda."
                    </div>
                    
                    <div class="contact-item">
                        <span class="contact-icon">📧</span>
                        <span>Email: <a href="mailto:diskominfo@bukittinggikota.go.id" style="color: #475569; text-decoration: underline;">diskominfo@bukittinggikota.go.id</a></span>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📱</span>
                        <span>WhatsApp: <a href="https://wa.me/6281234567890" style="color: #475569; text-decoration: underline;">+62 812-3456-7890</a></span>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">🏢</span>
                        <span>Alamat: Jl. Kusuma Bhakti, Kubu Gulai Bancah, Kec. Mandiangin Koto Selayan, Kota Bukittinggi, Sumatera Barat 26113</span>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// Animate elements on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all benefit cards
document.querySelectorAll('.benefit-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = 'all 0.6s ease';
    observer.observe(card);
});

// Observe requirement items
document.querySelectorAll('.requirement-item').forEach(item => {
    item.style.opacity = '0';
    item.style.transform = 'translateX(-30px)';
    item.style.transition = 'all 0.6s ease';
    observer.observe(item);
});
</script>
@endsection
