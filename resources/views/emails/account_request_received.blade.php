<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Permintaan Akun Diterima</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #333;
        }
        p {
            font-size: 14px;
            color: #555;
            line-height: 1.6;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Permintaan Akun Anda Telah Diterima</h2>
        <p>Halo <strong>{{ $requestData['nama_depan'] }} {{ $requestData['nama_belakang'] }}</strong>,</p>
        <p>Terima kasih telah melakukan permintaan pembuatan akun pada sistem kami.</p>
        <p>Permintaan Anda saat ini sedang dalam proses verifikasi oleh tim terkait. Anda akan menerima email notifikasi setelah akun Anda disetujui atau ditolak.</p>
        <p>Berikut informasi permintaan Anda:</p>
        <p><strong>Email:</strong> {{ $requestData['email'] }}<br>
           <strong>Username:</strong> {{ $requestData['username'] }}<br>
           <strong>Role yang diminta:</strong> {{ $requestData['role'] }}</p>
        <p>Mohon bersabar dan pantau inbox email Anda.</p>

        <div class="footer">
            Email ini dikirim otomatis oleh sistem. Mohon tidak membalas email ini.
        </div>
    </div>
</body>
</html>
