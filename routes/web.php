<?php

use Illuminate\Support\Facades\Route;
use App\Models\Magang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\PendaftaranMagangMail;
use App\Mail\NotifikasiAdminMagangMail;

Route::get('/', function () {
    return view('landing');
});

Route::get('/debug-csrf', function () {
    return response()->json([
        'csrf_token' => csrf_token(),
        'session_id' => session()->getId(),
        'session_data' => session()->all(),
        'app_key' => config('app.key'),
    ]);
});

Route::post('/pendaftaran-magang', function (Request $request) {
    try {
        // Debug: Log request data
        \Log::info('Form submission received', [
            'data' => $request->all(),
            'has_csrf' => $request->has('_token'),
            'csrf_token' => $request->input('_token')
        ]);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:magangs,email|max:255',
            'telepon' => 'nullable|string|max:20',
            'kampus' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'surat' => 'nullable|file|mimes:pdf|max:2048',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi',
            'nama.max' => 'Nama lengkap maksimal 255 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email ini sudah terdaftar',
            'email.max' => 'Email maksimal 255 karakter',
            'telepon.max' => 'Nomor telepon maksimal 20 karakter',
            'kampus.required' => 'Nama kampus wajib diisi',
            'kampus.max' => 'Nama kampus maksimal 255 karakter',
            'jurusan.required' => 'Jurusan wajib diisi',
            'jurusan.max' => 'Jurusan maksimal 255 karakter',
            'surat.file' => 'File harus berupa file',
            'surat.mimes' => 'File harus berupa PDF',
            'surat.max' => 'Ukuran file maksimal 2MB',
        ]);
        
        $suratPath = $request->file('surat')?->store('surat', 'public');

        $magang = Magang::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'telepon' => $validated['telepon'],
            'kampus' => $validated['kampus'],
            'jurusan' => $validated['jurusan'],
            'surat_path' => $suratPath,
            'status' => 'pending',
        ]);
        
        // Debug: Log successful creation
        \Log::info('Magang record created successfully', ['id' => $magang->id]);
        
        // Kirim email secara otomatis menggunakan Jobs (dengan error handling)
        try {
            \App\Jobs\SendPendaftaranEmailJob::dispatch($magang);
            \App\Jobs\SendNotifikasiAdminEmailJob::dispatch($magang);
            
            \Log::info('Email jobs dispatched successfully', ['magang_id' => $magang->id]);
            
            return back()->with('success', 'Pendaftaran berhasil dikirim! Terima kasih telah mendaftar program magang kami. Pegawai Kominfo akan menghubungi Anda dalam 1-2 hari kerja.');
        } catch (\Exception $emailError) {
            // Log email error tapi tetap sukses pendaftaran
            \Log::error('Email dispatch failed, but registration successful', [
                'magang_id' => $magang->id,
                'email_error' => $emailError->getMessage()
            ]);
            
            return back()->with('success', 'Pendaftaran berhasil dikirim! Terima kasih telah mendaftar program magang kami. Pegawai Kominfo akan menghubungi Anda dalam 1-2 hari kerja. (Catatan: Email konfirmasi akan dikirim setelah sistem email diperbaiki)');
        }
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('Validation error', ['errors' => $e->errors()]);
        return back()->withErrors($e->validator)->withInput();
    } catch (\Exception $e) {
        // Log error untuk debugging
        \Log::error('Registration error: ' . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return back()->with('error', 'Terjadi kesalahan saat memproses pendaftaran. Silakan coba lagi.')->withInput();
    }
});
Route::get('/pendaftaran-magang', function () {
    return view('pendaftaran-magang'); // file resources/views/pendaftaran-magang.blade.php
});

Route::get('/refresh-csrf', function () {
    return response()->json(['token' => csrf_token()]);
});

Route::get('/test-csrf', function () {
    return view('test-csrf');
});

Route::post('/test-csrf', function (Request $request) {
    return response()->json([
        'message' => 'CSRF token valid!',
        'data' => $request->all()
    ]);
});

Route::post('/test-form', function (Request $request) {
    try {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);
        
        return back()->with('success', 'Test form berhasil! Data: ' . $validated['nama'] . ' - ' . $validated['email']);
    } catch (\Exception $e) {
        return back()->with('error', 'Error: ' . $e->getMessage());
    }
});

Route::get('/test-form', function () {
    return view('test-form');
});

// Route khusus untuk menangani CSRF error
Route::get('/csrf-error', function () {
    return view('csrf-error');
});

// Route test pendaftaran sederhana
Route::post('/test-pendaftaran', function (Request $request) {
    try {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'kampus' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ]);
        
        // Simpan ke database tanpa email
        $magang = Magang::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'kampus' => $validated['kampus'],
            'jurusan' => $validated['jurusan'],
            'status' => 'pending',
        ]);
        
        return back()->with('success', 'Pendaftaran berhasil! ID: ' . $magang->id);
    } catch (\Exception $e) {
        return back()->with('error', 'Error: ' . $e->getMessage());
    }
});

Route::get('/test-pendaftaran', function () {
    return view('test-pendaftaran');
});

// Route untuk test langsung tanpa form
Route::get('/test-success', function () {
    return view('test-success');
});

// Route untuk test database connection
Route::get('/test-db', function () {
    try {
        $count = \App\Models\Magang::count();
        return response()->json([
            'status' => 'success',
            'message' => 'Database connection OK',
            'total_records' => $count,
            'recent_records' => \App\Models\Magang::latest()->take(3)->get(['id', 'nama', 'email', 'created_at'])
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
});

// Route untuk test form submission sederhana
Route::post('/test-simple-form', function (Request $request) {
    try {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);
        
        $magang = \App\Models\Magang::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'kampus' => 'Test Kampus',
            'jurusan' => 'Test Jurusan',
            'status' => 'pending',
        ]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran berhasil!',
            'data' => [
                'id' => $magang->id,
                'nama' => $magang->nama,
                'email' => $magang->email
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
});

Route::get('/test-simple-form', function () {
    return view('test-simple-form');
});

