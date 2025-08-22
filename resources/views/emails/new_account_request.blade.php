<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Permintaan Pembuatan Akun Baru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            background-color: #ffffff;
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333333;
            text-align: center;
        }
        p {
            color: #555555;
            font-size: 14px;
            line-height: 1.6;
        }
        .label {
            font-weight: bold;
            color: #333333;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            color: #ffffff;
            background-color: #007bff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #999999;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Permintaan Pembuatan Akun Baru E-Permit PT.Bintang Toedjoe</h2>
        <p><span class="label">Email:</span> {{ $requestData['email'] }}</p>
        <p><span class="label">Username:</span> {{ $requestData['username'] }}</p>
        <p><span class="label">Nama Lengkap:</span> {{ $requestData['nama_depan'] }} {{ $requestData['nama_belakang'] }}</p>
        <p><span class="label">Role yang diminta:</span> {{ $requestData['role'] }}</p>
        <br>
        <p>Silakan cek sistem untuk melakukan verifikasi akun ini.</p>

        <div class="footer">
            Email ini dikirim otomatis oleh sistem. Mohon tidak membalas email ini.
        </div>
    </div>
</body>
</html>
