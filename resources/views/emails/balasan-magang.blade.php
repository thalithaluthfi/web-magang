<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Balasan Pendaftaran Magang</title>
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
            @if($status == 'diterima')
                background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
            @elseif($status == 'ditolak')
                background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
            @else
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            @endif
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
        .greeting {
            font-size: 16px;
            margin-bottom: 25px;
            color: #34495e;
        }
        .status-box {
            @if($status == 'diterima')
                background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                border: 1px solid #c3e6cb;
                color: #155724;
            @elseif($status == 'ditolak')
                background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
                border: 1px solid #f5c6cb;
                color: #721c24;
            @else
                background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
                border: 1px solid #bee5eb;
                color: #0c5460;
            @endif
            padding: 25px;
            border-radius: 10px;
            margin: 25px 0;
            text-align: center;
        }
        .status-box h2 {
            margin: 0 0 15px 0;
            font-size: 24px;
            font-weight: 600;
        }
        .status-box p {
            margin: 0;
            font-size: 16px;
            line-height: 1.6;
        }
        .message-box {
            background: linear-gradient(135deg, #fff9e6 0%, #ffeaa7 100%);
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 25px;
            margin: 25px 0;
        }
        .message-box h3 {
            color: #6c5ce7;
            margin: 0 0 15px 0;
            font-size: 18px;
        }
        .message-box p {
            color: #5a6c7d;
            margin: 0;
            line-height: 1.7;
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
            <h1>Balasan Pendaftaran Magang</h1>
        </div>
        
        <div class="content">
            <div class="greeting">Kepada Yth. <strong>{{ $magang->nama }}</strong>,</div>
            
            <div class="status-box">
                @if($status == 'diterima')
                    <h2>🎉 SELAMAT!</h2>
                    <p><strong>Anda DITERIMA</strong> dalam program magang di Kantor Kominfo.</p>
                    <p>Pegawai Kominfo kami akan segera menghubungi Anda untuk informasi selanjutnya mengenai jadwal orientasi dan penempatan.</p>
                @elseif($status == 'ditolak')
                    <h2>Pemberitahuan Status</h2>
                    <p>Mohon maaf, setelah melalui proses seleksi yang ketat, pendaftaran magang Anda <strong>belum dapat kami terima</strong> pada periode ini.</p>
                    <p>Terima kasih atas ketertarikan Anda pada program magang kami. Kami mengharapkan Anda dapat mencoba kembali di kesempatan yang akan datang.</p>
                @else
                    <h2>Status Terkini</h2>
                    <p>Status pendaftaran magang Anda saat ini: <strong>{{ ucfirst($status) }}</strong></p>
                    <p>Kami akan terus memperbarui status Anda seiring berjalannya proses seleksi.</p>
                @endif
            </div>
            
            @if(!empty($pesan))
                <div class="message-box">
                    <h3>💬 Pesan Khusus dari Pegawai Kominfo</h3>
                    <p>{{ $pesan }}</p>
                </div>
            @endif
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