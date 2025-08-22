<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Notifikasi Pengajuan Permit</title>
</head>

<body style="font-family: Arial, sans-serif; color: #333; background-color: #f9f9f9; padding: 20px;">
    <h2 style="color: #111;">E-Permit to Work PT Bintang Toedjoe</h2>
    <hr style="border: 1px solid #ddd;">

    <p style="font-size: 16px;">Halo, <strong>{{ $data['supervisor_area'] }}</strong>!</p>
    <p style="font-size: 16px;">
        Sebuah permit baru telah diajukan oleh <strong>{{ $data['nama_kontraktor'] }}</strong>.
    </p>
    <p style="font-size: 16px; font-weight: bold;">Detail Permit:</p>

    <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; background-color: white;">
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd;"><strong>Nama Pemohon:</strong></td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $data['nama_pemohon'] }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd;"><strong>Alamat Email:</strong></td>
            <td style="padding: 8px; border: 1px solid #ddd;">
                <a href="mailto:{{ $data['email_kontraktor'] }}" style="color: #007bff; text-decoration: none;">
                    {{ $data['email_kontraktor'] }}
                </a>
            </td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd;"><strong>Aktivitas:</strong></td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $data['aktivitas'] }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd;"><strong>Lokasi:</strong></td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $data['lokasi_site'] }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd;"><strong>Jumlah Pekerja:</strong></td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $data['jumlah_pekerja'] }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd;"><strong>Durasi Pekerjaan:</strong></td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $data['durasi_pekerjaan'] }} Hari</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd;"><strong>Tanggal Mulai:</strong></td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $data['tanggal_pekerjaan_mulai'] }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #ddd;"><strong>Tanggal Selesai:</strong></td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $data['tanggal_pekerjaan_selesai'] }}</td>
        </tr>
    </table>
    <div>
        <p><strong>Approval Status:</strong>
            <span
                style="padding: 5px 10px; border-radius: 5px; background-color: 
            @if ($data['status_permit'] == 0) #facc15 @elseif($data['status_permit'] == 1) #22c55e @else #ef4444 @endif;
            color: 
            @if ($data['status_permit'] == 0) black @else white @endif; 
            font-weight: bold;">
                @if ($data['status_permit'] == 0)
                    Pending
                @elseif($data['status_permit'] == 1)
                    Approved
                @else
                    Rejected
                @endif
            </span>
        </p>

        <hr style="border: 1px solid #ddd;">
        <p style="font-size: 16px; font-weight: bold;">Detail Approval:</p>

        <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; background-color: white;">
            <tr>
                <th style="padding: 8px; background-color: #f3f4f6; text-align: left;">Email</th>
                <th style="padding: 8px; background-color: #f3f4f6; text-align: left;">Status</th>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $data['email_supervisor_area'] }}</td>
                <td
                    style="padding: 8px; border: 1px solid #ddd; background-color: 
                @if ($data['status_spv'] == 0) #facc15 @elseif($data['status_spv'] == 1) #22c55e @else #ef4444 @endif;
                color: 
                @if ($data['status_spv'] == 0) black @else white @endif; 
                text-align: center; font-weight: bold;">
                    @if ($data['status_spv'] == 0)
                        Pending
                    @elseif($data['status_spv'] == 1)
                        Approved
                    @else
                        Rejected
                    @endif
                </td>
            </tr>
        </table>

        <br>

        <div
            style="margin-top: 20px; padding: 15px; background-color: #f3f4f6; text-align: center; border-radius: 5px;">
            <p style="font-size: 16px; color: #000; font-weight: bold; margin: 0;">
                Permit ini membutuhkan persetujuan anda, Mohon segera cek sistem untuk detail lebih lanjut.
            </p>
        </div>
    </div>
</body>

</html>
