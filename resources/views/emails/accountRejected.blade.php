<!DOCTYPE html>
<html>
<head>
    <title>Permintaan Akun Ditolak</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f8f9fa; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="color: #333;">Halo, {{ $emailData['nama'] }}</h2>
        <p>Mohon maaf, permintaan pembuatan akun Anda dengan rincian berikut <strong>tidak dapat kami setujui</strong>:</p>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">Email</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $emailData['email'] }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">Username</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $emailData['username'] }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">Role</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $emailData['role'] }}</td>
            </tr>
        </table>

        <p>Jika Anda merasa ini adalah kesalahan, silakan hubungi HSE / Quality System Department untuk informasi lebih lanjut.</p>

        <p style="margin-top: 20px;">Terima kasih,<br><strong>Quality System Department Bintang Toedjoe</strong></p>
    </div>
</body>
</html>
