<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permit Telah Ditolak</title>
</head>

<body style="font-family: Arial, sans-serif; color: #333; background-color: #f9f9f9; margin: 0;">

    <!-- Header -->
    <table width="100%" cellspacing="0" cellpadding="0"
        style="max-width: 600px; margin: auto; background: #ffffff; padding: 20px; border: 1px solid #ddd;">
        <tr>
            <td align="center">
                <h2 style="color: #111;">E-Permit to Work PT Bintang Toedjoe</h2>
                <hr style="border: 1px solid #ddd; width: 100%;">
            </td>
        </tr>

        <!-- Body: Message -->
        <tr>
            <td>
                <p style="font-size: 16px;">
                    Halo, <strong>
                        @if ($data['recipient'] === 'respondent')
                            {{ $data['nama_pemohon'] }}
                        @elseif ($data['recipient'] === 'supervisor')
                            {{ $data['supervisor_area'] }}
                        @elseif ($data['recipient'] === 'manager')
                            {{ $data['manager_area'] }}
                        @else
                            {{ $data['hse'] }}
                        @endif
                    </strong>!
                </p>

                <p style="font-size: 16px;">
                    Permit dari <strong>{{ $data['nama_kontraktor'] }}</strong> telah ditolak oleh
                    <strong>{{ $data['hse'] }}</strong> selaku <strong>HSE.</strong>
                </p>
                <p>Dengan Komentar:</p>
                <strong>
                    <p>"{{ $data['comment_hse'] }}"</p>
                </strong>
            </td>
        </tr>

        <!-- Permit Details Table -->
        <tr>
            <td>
                <p style="font-size: 16px; font-weight: bold;">Detail Permit:</p>
                <table width="100%" cellspacing="0" cellpadding="5"
                    style="border-collapse: collapse; border: 1px solid #ddd;">
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>Nama Pemohon:</strong></td>
                        <td style="border: 1px solid #ddd;">{{ $data['nama_pemohon'] }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>Alamat Email:</strong></td>
                        <td style="border: 1px solid #ddd;">
                            <a href="mailto:{{ $data['email_kontraktor'] }}"
                                style="color: #007bff; text-decoration: none;">
                                {{ $data['email_kontraktor'] }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>Aktivitas:</strong></td>
                        <td style="border: 1px solid #ddd;">{{ $data['aktivitas'] }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>Lokasi:</strong></td>
                        <td style="border: 1px solid #ddd;">{{ $data['lokasi_site'] }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>Jumlah Pekerja:</strong></td>
                        <td style="border: 1px solid #ddd;">{{ $data['jumlah_pekerja'] }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>Durasi Pekerjaan:</strong></td>
                        <td style="border: 1px solid #ddd;">{{ $data['durasi_pekerjaan'] }} Hari</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>Tanggal Mulai:</strong></td>
                        <td style="border: 1px solid #ddd;">{{ $data['tanggal_pekerjaan_mulai'] }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>Tanggal Selesai:</strong></td>
                        <td style="border: 1px solid #ddd;">{{ $data['tanggal_pekerjaan_selesai'] }}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Permit Status -->
        <tr>
            <td>
                <p>
                    <strong>Permit Status:</strong>
                    <span
                        style="padding: 8px 12px; display: inline-block; background-color: 
                        #ef4444;
                        color: white; 
                        font-weight: bold; border-radius: 5px;">
                        Rejected
                    </span>
                </p>
            </td>
        </tr>

        <!-- Approval Details Table -->
        <tr>
            <td>
                <p style="font-size: 16px; font-weight: bold;">Detail Approval:</p>
                <table width="100%" cellspacing="0" cellpadding="5"
                    style="border-collapse: collapse; border: 1px solid #ddd;">
                    <tr style="background-color: #f3f4f6;">
                        <th style="border: 1px solid #ddd; text-align: left; padding: 8px;">Email</th>
                        <th style="border: 1px solid #ddd; text-align: left; padding: 8px;">Status</th>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $data['email_supervisor_area'] }}</td>
                        <td
                            style="border: 1px solid #ddd; padding: 8px; background-color: 
            {{ $data['status_spv'] == 0 ? '#facc15' : ($data['status_spv'] == 1 ? '#22c55e' : '#ef4444') }};
            color: {{ $data['status_spv'] == 0 ? 'black' : 'white' }};
            text-align: center; font-weight: bold;">
                            {{ $data['status_spv'] == 0 ? 'Pending' : ($data['status_spv'] == 1 ? 'Approved' : 'Rejected') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $data['email_manager_area'] }}</td>
                        <td
                            style="border: 1px solid #ddd; padding: 8px; background-color: 
            {{ $data['status_mnjr'] == 0 ? '#facc15' : ($data['status_mnjr'] == 1 ? '#22c55e' : '#ef4444') }};
            color: {{ $data['status_mnjr'] == 0 ? 'black' : 'white' }};
            text-align: center; font-weight: bold;">
                            {{ $data['status_mnjr'] == 0 ? 'Pending' : ($data['status_mnjr'] == 1 ? 'Approved' : 'Rejected') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $data['email_hse'] }}</td>
                        <td
                            style="border: 1px solid #ddd; padding: 8px; background-color: 
            {{ $data['status_mnjr'] == 0 ? '#facc15' : ($data['status_hse'] == 1 ? '#22c55e' : '#ef4444') }};
            color: {{ $data['status_hse'] == 0 ? 'black' : 'white' }};
            text-align: center; font-weight: bold;">
                            {{ $data['status_hse'] == 0 ? 'Pending' : ($data['status_hse'] == 1 ? 'Approved' : 'Rejected') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td align="center" style="padding: 20px;">
                @if ($data['recipient'] === 'respondent')
                    <p style="font-size: 16px; color: #000; font-weight: bold; margin: 0;">
                        Permit ini ditolak, mohon segera periksa dan lakukan perubahan yang diperlukan.
                    </p>
                @else
                    <p style="font-size: 16px; color: #000; font-weight: bold; margin: 0;">
                        Permit ini telah ditolak.
                    </p>
                @endif
            </td>
        </tr>
        <tr>
            <td align="center" style="padding: 20px;">
                <p style="font-size: 14px; color: #777; margin: 0;">
                    Email sent on: {{ date('l, F j, Y h:i A') }}
                </p>
            </td>
        </tr>
    </table>

</body>

</html>
