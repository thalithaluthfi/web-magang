@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-container">
                <div class="success-container">
                    <div class="text-center">
                        <span class="success-icon" style="font-size: 4rem; display: block; margin-bottom: 20px;">✓</span>
                        <h2 style="color: #1e293b; margin-bottom: 20px;">Pendaftaran Berhasil!</h2>
                        <div class="alert alert-success" style="border: 1px solid rgba(203, 213, 225, 0.5); background: linear-gradient(135deg, #f8fafc, #e2e8f0); color: #1e293b; border-radius: 15px; padding: 20px;">
                            <h4 style="margin-bottom: 15px;">Pendaftaran berhasil dikirim! Terima kasih telah mendaftar program magang kami. Pegawai Kominfo akan menghubungi Anda dalam 1-2 hari kerja.</h4>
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
            </div>
        </div>
    </div>
</div>
@endsection
