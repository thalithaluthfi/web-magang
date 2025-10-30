<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Konfirmasi Pendaftaran Magang</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2c3e50;
            margin: 0;
            padding: 30px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .container {
            max-width: 650px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }
        .header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f093fb 0%, #f5576c 50%, #4facfe 100%);
        }
        .company-name {
            font-size: 14px;
            font-weight: 300;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        h1 {
            font-size: 28px;
            font-weight: 300;
            margin: 0;
            letter-spacing: 1px;
        }
        .content {
            padding: 40px 30px;
        }
        h2 {
            color: #667eea;
            font-size: 18px;
            font-weight: 600;
            margin-top: 30px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
            padding-left: 15px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 25px;
            color: #34495e;
        }
        .intro-text {
            font-size: 15px;
            line-height: 1.7;
            color: #5a6c7d;
            margin-bottom: 30px;
        }
        .data-table {
            width: 100%;
            margin: 25px 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .data-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f3f4;
        }
        .data-table tr:last-child td {
            border-bottom: none;
        }
        .data-table td:first-child {
            background: linear-gradient(135deg, #f8f9ff 0%, #e8ecff 100%);
            font-weight: 600;
            color: #667eea;
            width: 35%;
            font-size: 14px;
        }
        .data-table td:last-child {
            background: white;
            color: #2c3e50;
            font-size: 15px;
        }
        .process-steps {
            background: linear-gradient(135deg, #f8f9ff 0%, #e8ecff 100%);
            padding: 25px;
            border-radius: 10px;
            margin: 25px 0;
            border-left: 4px solid #667eea;
        }
        .process-steps p {
            margin: 0;
            line-height: 1.8;
            color: #5a6c7d;
        }
        .note {
            background: #fff9e6;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
            color: #6c5ce7;
            font-style: italic;
        }
        .footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            margin: 8px 0;
            color: #6c757d;
        }
        .footer .signature {
            font-weight: 600;
            color: #495057;
            font-size: 16px;
        }
        .contact-info {
            margin-top: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-name">KANTOR KOMINFO</div>
            <h1>Konfirmasi Pendaftaran Magang</h1>
        </div>
        
        <div class="content">
            <div class="greeting">Kepada Yth. <strong>{{ $magang->nama }}</strong>,</div>
            
            <div class="intro-text">
                Dengan ini kami informasikan bahwa pendaftaran magang Anda telah kami terima dengan baik. 
                Pegawai Kominfo akan segera memproses aplikasi Anda sesuai dengan prosedur yang berlaku.
            </div>
            
            <h2>Detail Pendaftaran</h2>
            <table class="data-table">
                <tr>
                    <td>Nama Lengkap</td>
                    <td>{{ $magang->nama }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>{{ $magang->email }}</td>
                </tr>
                <tr>
                    <td>No. Telepon</td>
                    <td>{{ $magang->telepon ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Asal Kampus</td>
                    <td>{{ $magang->kampus }}</td>
                </tr>
                <tr>
                    <td>Jurusan</td>
                    <td>{{ $magang->jurusan }}</td>
                </tr>
                <tr>
                    <td>Status Pendaftaran</td>
                    <td>{{ ucfirst($magang->status) }}</td>
                </tr>
                <tr>
                    <td>Tanggal Daftar</td>
                    <td>{{ $magang->created_at->format('d F Y, H:i') }} WIB</td>
                </tr>
            </table>
            
            <h2>Tahapan Seleksi</h2>
            <div class="process-steps">
                <p><strong>1.</strong> Verifikasi dokumen dan kelengkapan data pendaftaran<br>
                <strong>2.</strong> Review akademik dan pengalaman yang relevan<br>
                <strong>3.</strong> Proses seleksi administratif (3-5 hari kerja)<br>
                <strong>4.</strong> Pemberitahuan hasil seleksi melalui email<br>
                <strong>5.</strong> Orientasi dan penempatan (jika diterima)</p>
            </div>
            
            <div class="note">
                <strong>Catatan Penting:</strong> Mohon simpan email ini sebagai bukti pendaftaran resmi. 
                Untuk pertanyaan lebih lanjut, silakan hubungi Pegawai Kominfo melalui kontak yang tersedia.
            </div>
        </div>
        
        <div class="footer">
            <p>Hormat kami,</p>
            <p class="signature">Pegawai Kominfo</p>
            
            <div class="contact-info">
                <p>Email: diskominfo@bukittinggikota.go.id</p>
                <p>Telepon: (021) 1234-5678</p>
            </div>
        </div>
    </div>
</body>
</html>
