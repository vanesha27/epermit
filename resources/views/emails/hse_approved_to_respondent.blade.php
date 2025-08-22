<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Permit to Work</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 8px;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .header {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .content {
            margin-bottom: 20px;
            font-size: 16px;
        }
        .link {
            display: inline-block;
            background-color: #007bff;
            color: #ffffff !important;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 15px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: #666;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">Dear ,<strong>{{ $data['nama_kontraktor'] }}</strong></div>
        
        <div class="content">
            E-Permit to Work PT Bintang Toedjoe sudah terbit, sosialisasikan kepada seluruh pekerja lalu dokumentasikan dan kirim bukti sosialisasi dengan membalas email ini.
        </div>
        
        <div class="content">
            <strong>Link Download Formulir Dokumentasi Sosialisasi, Induksi, Komunikasi K3LH Kontraktor B7:</strong><br>
            <a class="link" href="https://bit.ly/b7komunikasikontraktor" target="_blank">Download Formulir</a>
        </div>
        
        <div class="content">
            Form ini hanya berlaku selama seminggu, mohon untuk mengupdate setiap Senin jika pekerjaan masih berlangsung.<br>
            Jalankan Job Safety Analysis dan Method Statement yang sudah disepakati.
        </div>
        
        <div class="footer">
            Stay Safe & Healthy<br>
            <br>
            Terima kasih,<br>
            <strong>Warm Regards,</strong><br>
            Quality System
        </div>
    </div>
</body>
</html>