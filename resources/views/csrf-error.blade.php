@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning">
                    <h3>⚠️ CSRF Token Error</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <h5>Error 419: PAGE EXPIRED</h5>
                        <p>Session Anda telah kedaluwarsa atau token CSRF tidak valid. Silakan refresh halaman dan coba lagi.</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Solusi:</h6>
                            <ol>
                                <li>Refresh halaman (F5 atau Ctrl+R)</li>
                                <li>Clear cache browser</li>
                                <li>Coba lagi mengisi form</li>
                            </ol>
                        </div>
                        <div class="col-md-6">
                            <h6>Informasi Debug:</h6>
                            <ul>
                                <li>CSRF Token: <code>{{ csrf_token() }}</code></li>
                                <li>Session ID: <code>{{ session()->getId() }}</code></li>
                                <li>Timestamp: {{ now() }}</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="/pendaftaran-magang" class="btn btn-primary">Kembali ke Form Pendaftaran</a>
                        <a href="/" class="btn btn-secondary">Kembali ke Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
