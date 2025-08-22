<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>E-PTW (no seri)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            justify-content: center;
        }

        .content {
            display: flex;
            flex-direction: column;
        }

        table {
            border-collapse: separate;
            border-spacing: 0px;
            width: 100%;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
        }

        th {
            text-align: center;
        }

        .header-title {
            font-size: 24px;
            font-weight: 600;
            padding: 16px 384px;
            white-space: nowrap;
        }

        .logo-cell img {
            height: 96px;
            padding: 0 96px;
            display: inline-block;
        }

        .label-cell {
            font-weight: 600;
            padding: 4px 8px;
        }

        .value-cell {
            font-weight: 600;
            padding: 4px 8px;
            color: #2563eb;
        }

        .section-header {
            font-weight: 600;
        }

        .signature-cell {
            text-align: center;
            font-weight: 800;
            font-size: 36px;
            color: #991b1b;
        }

        .apd-table th,
        .apd-table td {
            border: 1px solid black;
            font-size: 14px;
            text-align: center;
            padding: 8px;
        }

        .apd-category {
            font-weight: 600;
            white-space: nowrap;
        }

        .apd-item {
            white-space: nowrap;
        }

        .apd-value {
            color: #1d4ed8;
        }

        .notes {
            padding: 16px 8px;
            border: 1px solid black;
        }

        .notes-row td {
            border: 1px solid #6b7280;
        }

        .attachment-section td {
            padding: 4px 8px;
        }

        .attachment-label {
            white-space: nowrap;
            padding-right: 96px;
        }

        .attachment-link {
            width: 100%;
        }

        .attachment-link a {
            color: #3b82f6;
            text-decoration: underline;
        }

        .approved-image-container {
            width: 100%;
            text-align: center;
            margin: 20px 0;
        }

        .approved-image {
            width: 300px;
            height: auto;
            margin: 0 auto;
        }

        .footer-container {
            width: 100%;
            margin: 20px 0;
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .footer-text {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
        }

        .footer-left {
            flex: 1;
            text-align: left;
        }

        .footer-center {
            flex: 1;
            text-align: center;
        }

        .footer-right {
            text-align: right;
            padding-right: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="content">
            <table>
                <tbody>
                    <tr>
                        <th colspan="3" class="header-title">WORK PERMIT / IJIN KERJA</th>
                        <th class="logo-cell"><img src="{{ public_path('assets/logo.png') }}" alt=""> </th>
                    </tr>
                    <tr>
                        <td class="label-cell">Aktivitas</td>
                        <td class="value-cell">{{ $permits->aktivitas }}</td>
                        <td class="label-cell">Tanggal Permohonan</td>
                        <td class="value-cell">{{ $permits->tanggal_permohonan }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">PTW No</td>
                        <td class="value-cell">{{ $permits->created_at }}</td>
                        <td class="label-cell">Nama Kontraktor</td>
                        <td class="value-cell">{{ $permits->nama_kontraktor }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">Lokasi</td>
                        <td class="value-cell">{{ $permits->lokasi_site }}</td>
                        <td class="label-cell">Nama Supervisor</td>
                        <td class="value-cell">{{ $permits->nama_supervisor }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">Tanggal Pekerjaan</td>
                        <td class="value-cell">{{ $permits->tanggal_pekerjaan_mulai }}</td>
                        <td class="label-cell">Nama Safety Officer</td>
                        <td class="value-cell">{{ $permits->nama_safetyOfficer }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">Durasi Pekerjaan</td>
                        <td class="value-cell">{{ $permits->tanggal_pekerjaan_mulai }} s/d
                            {{ $permits->tanggal_pekerjaan_selesai }}
                            ({{ $permits->durasi_pekerjaan }} hari)</td>
                        <td class="label-cell">Jumlah Pekerja</td>
                        <td class="value-cell">{{ $permits->jumlah_pekerja }}</td>
                    </tr>
                </tbody>
            </table>
            <table>
                <tbody>
                    <tr>
                        <th class="section-header" colspan="2">Weekly Work Permit</th>
                        <th class="section-header">Pemohon:</th>
                        <th class="section-header">Mengetahui:</th>
                        <th class="section-header">Menyetuji:</th>
                        <th class="section-header">Menyetujui:</th>
                    </tr>
                    <tr>
                        <th class="section-header" colspan="2" style="padding: 0 48px">
                            HSE Risk Analysis/Analisis Risiko HSE
                        </th>
                        <th class="section-header" style="padding: 0 48px">
                            Site Manager /HSE Kontraktor
                        </th>
                        <th class="section-header" style="padding: 0 48px">
                            User (Supervisor Area)
                        </th>
                        <th class="section-header" style="padding: 0 48px">
                            User (Manager Area)
                        </th>
                        <th class="section-header" style="padding: 0 48px">
                            HSE PT Bintang Toedjoe
                        </th>
                    </tr>
                    <tr>
                        <td class="label-cell" style="padding-left: 4px; padding-right: 8px">
                            JSA validated and suitable for work / JSA divalidasi dan cocok untuk pekerjaan
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->jsa_validate }}
                        </td>
                        <td class="signature-cell" rowspan="7">
                            {{ $permits->esign }}
                        </td>
                        <td class="signature-cell" rowspan="7">
                            {{ $permits->status_spv == 0 ? 'Pending' : ($permits->status_spv == 1 ? 'Approved' : 'Rejected') }}
                        </td>
                        <td class="signature-cell" rowspan="7">
                            {{ $permits->status_mnjr == 0 ? 'Pending' : ($permits->status_mnjr == 1 ? 'Approved' : 'Rejected') }}
                        </td>
                        <td class="signature-cell" rowspan="7">
                            {{ $permits->status_hse == 0 ? 'Pending' : ($permits->status_hse == 1 ? 'Approved' : 'Rejected') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell" style="padding-left: 4px; padding-right: 8px">
                            Work not creating safety hazards for its surroundings / Bekerja tidak menciptakan bahaya
                            keamanan untuk sekitarnya
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->work_safety_hazard }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell" style="padding-left: 4px; padding-right: 8px">
                            Ensure Work place is safe / Pastikan tempat kerja yang aman
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->ensure_safe }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell" style="padding-left: 4px; padding-right: 8px">
                            Ensure Work place is clean / Pastikan tempat kerja yang bersih
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->ensure_clean }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell" style="padding-left: 4px; padding-right: 8px">
                            MSDS available ( if applicable ) / MSDS Tersedia (jika terdapat bahan kimia)
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->msds_availibility }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell" style="padding-left: 4px; padding-right: 8px">
                            Tools and Equipment inspected / Peralatan danPerlengkapan diperiksa
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->tools_equipment }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell" style="padding-left: 4px; padding-right: 8px">
                            Operating licensed available / Operasi berlisensi yang tersedia
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->operating_lisence }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell" style="padding-left: 4px; padding-right: 8px">
                            Scaffolding Inspected / Perancah diinspeksi (jika menggunakan)
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->scaffholding_inspect }}
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->nama_supervisor }}
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->supervisor_area }}
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->manager_area }}
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->hse }}
                        </td>
                    </tr>
                    <tr>
                        <td class="section-header" style="text-align: center; padding: 48px" colspan="2">
                            Comment
                        </td>
                        <td class="value-cell" style="text-align: center; padding: 0 32px">
                            {{ $permits->created_at }}
                        </td>
                        <td class="value-cell" style="padding: 0 32px">
                            {{ $permits->comment_spv }}
                        </td>
                        <td class="value-cell" style="padding: 0 32px">
                            {{ $permits->comment_mnjr }}
                        </td>
                        <td class="value-cell" style="padding: 0 32px">
                            {{ $permits->comment_hse }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="apd-table">
                <tbody>
                    <tr>
                        <th>Kind of Work</th>
                        <th colspan="12">APD/Peralatan Yang Harus Digunakan</th>
                    </tr>
                    <tr>
                        <th class="apd-category" rowspan="2">Cold Work Permit / Ijin Kerja Dingin</th>
                        <th class="apd-item">Safety Shoes</th>
                        <th class="apd-item">Safety Helmet</th>
                        <th class="apd-item">Safety Vest (Rompi)</th>
                        <th class="apd-item">Sarung Tangan Rajut</th>
                        <th class="apd-item">Masker Kain</th>
                        <th class="apd-item">Earmuff/Earplug</th>
                        <th class="apd-item">First Aid Kit</th>
                        <th class="apd-item">&nbsp;</th>
                        <th class="apd-item">&nbsp;</th>
                        <th class="apd-item">&nbsp;</th>
                        <th class="apd-item">&nbsp;</th>
                    </tr>
                    <tr>
                        <th class="apd-value">{{ $permits->safety_shoes_cold }}</th>
                        <th class="apd-value">{{ $permits->safety_helmet_cold }}</th>
                        <th class="apd-value">{{ $permits->safety_vest_cold }}</th>
                        <th class="apd-value">{{ $permits->sarung_tangan_cold }}</th>
                        <th class="apd-value">{{ $permits->masker_kain_cold }}</th>
                        <th class="apd-value">{{ $permits->earmuff_earplug_cold }}</th>
                        <th class="apd-value">{{ $permits->first_aid_kit_cold }}</th>
                        <th class="apd-value">&nbsp;</th>
                        <th class="apd-value">&nbsp;</th>
                        <th class="apd-value">&nbsp;</th>
                        <th class="apd-value">&nbsp;</th>
                    </tr>
                    <tr>
                        <th class="apd-category" rowspan="2">Hot Work Permit / Ijin Kerja Panas</th>
                        <th class="apd-item">Safety Shoes</th>
                        <th class="apd-item">Safety Helmet</th>
                        <th class="apd-item">Safety Vest (Rompi)</th>
                        <th class="apd-item">Sarung Tangan Las/Kulit</th>
                        <th class="apd-item">Face Shield</th>
                        <th class="apd-item">Welding Sleeve</th>
                        <th class="apd-item">Apron/Wearpak</th>
                        <th class="apd-item">Mask/Cartridge respirator</th>
                        <th class="apd-item">Fire Extinguisher (APAR)</th>
                        <th class="apd-item">Earmuff/Earplug</th>
                        <th class="apd-item">First Aid Kit</th>
                    </tr>
                    <tr>
                        <th class="apd-value">{{ $permits->safety_shoes_hot }}</th>
                        <th class="apd-value">{{ $permits->safety_helmet_hot }}</th>
                        <th class="apd-value">{{ $permits->safety_vest_hot }}</th>
                        <th class="apd-value">{{ $permits->sarung_tangan_las_hot }}</th>
                        <th class="apd-value">{{ $permits->face_shield_hot }}</th>
                        <th class="apd-value">{{ $permits->welding_sleeve_hot }}</th>
                        <th class="apd-value">{{ $permits->apron_wearpak_hot }}</th>
                        <th class="apd-value">{{ $permits->mask_cartridge_respirator_hot }}</th>
                        <th class="apd-value">{{ $permits->apar_hot }}</th>
                        <th class="apd-value">{{ $permits->earmuff_earplug_hot }}</th>
                        <th class="apd-value">{{ $permits->first_aid_kit_hot }}</th>
                    </tr>
                    <tr>
                        <th class="apd-category" rowspan="2">Working at Height/ Ijin Bekerja Ketinggian</th>
                        <th class="apd-item">Safety Shoes</th>
                        <th class="apd-item">Safety Helmet - Chin Strap</th>
                        <th class="apd-item">Safety Vest (Rompi)</th>
                        <th class="apd-item">Sarung Tangan Rajut</th>
                        <th class="apd-item">Safety Glasses/Goggles</th>
                        <th class="apd-item">Masker Kain</th>
                        <th class="apd-item">Full Body Harness</th>
                        <th class="apd-item">Tangga</th>
                        <th class="apd-item">Scaffholding</th>
                        <th class="apd-item">Life Line</th>
                        <th class="apd-item">First Aid Kit</th>
                    </tr>
                    <tr>
                        <th class="apd-value">{{ $permits->safety_shoes_height }}</th>
                        <th class="apd-value">{{ $permits->safety_helmet_chin_strap_height }}</th>
                        <th class="apd-value">{{ $permits->safety_vest_height }}</th>
                        <th class="apd-value">{{ $permits->sarung_tangan_height }}</th>
                        <th class="apd-value">{{ $permits->safety_glasses_height }}</th>
                        <th class="apd-value">{{ $permits->masker_kain_height }}</th>
                        <th class="apd-value">{{ $permits->full_body_harness_height }}</th>
                        <th class="apd-value">{{ $permits->tangga_height }}</th>
                        <th class="apd-value">{{ $permits->scaffholding_height }}</th>
                        <th class="apd-value">{{ $permits->life_line_height }}</th>
                        <th class="apd-value">{{ $permits->first_aid_kit_height }}</th>
                    </tr>
                    <tr>
                        <th class="apd-category" rowspan="2">Lifting Work / Pekerjaan Pengangkatan</th>
                        <th class="apd-item">Safety Shoes</th>
                        <th class="apd-item">Safety Helmet</th>
                        <th class="apd-item">Safety Vest (Rompi)</th>
                        <th class="apd-item">Sarung Tangan Rajut</th>
                        <th class="apd-item">Masker Kain</th>
                        <th class="apd-item">Safety Line/ Garis Keselamatan</th>
                        <th class="apd-item">Signal Flag</th>
                        <th class="apd-item">First Aid Kit</th>
                        <th class="apd-item">&nbsp;</th>
                        <th class="apd-item">&nbsp;</th>
                        <th class="apd-item">&nbsp;</th>
                    </tr>
                    <tr>
                        <th class="apd-value">{{ $permits->safety_shoes_lifting }}</th>
                        <th class="apd-value">{{ $permits->safety_helmet_lifting }}</th>
                        <th class="apd-value">{{ $permits->safety_vest_lifting }}</th>
                        <th class="apd-value">{{ $permits->sarung_tangan_lifting }}</th>
                        <th class="apd-value">{{ $permits->masker_kain_lifting }}</th>
                        <th class="apd-value">{{ $permits->safety_line_lifting }}</th>
                        <th class="apd-value">{{ $permits->signal_flag_lifting }}</th>
                        <th class="apd-value">{{ $permits->first_aid_kit_lifting }}</th>
                        <th class="apd-value">&nbsp;</th>
                        <th class="apd-value">&nbsp;</th>
                        <th class="apd-value">&nbsp;</th>
                    </tr>
                    <tr>
                        <th class="apd-category" rowspan="2">Confine Space / Ijin kerja Ruang Terbatas</th>
                        <th class="apd-item">Safety Shoes</th>
                        <th class="apd-item">Safety Helmet - Chin Strap</th>
                        <th class="apd-item">Safety Vest (Rompi)</th>
                        <th class="apd-item">Sarung Tangan Karet</th>
                        <th class="apd-item">SCBA</th>
                        <th class="apd-item">Full Body Harness</th>
                        <th class="apd-item">Life Line</th>
                        <th class="apd-item">Wearpak</th>
                        <th class="apd-item">First Aid Kit</th>
                        <th class="apd-item">&nbsp;</th>
                        <th class="apd-item">&nbsp;</th>
                    </tr>
                    <tr>
                        <th class="apd-value">{{ $permits->safety_shoes_confine }}</th>
                        <th class="apd-value">{{ $permits->safety_helmet_chin_strap_confine }}</th>
                        <th class="apd-value">{{ $permits->safety_vest_confine }}</th>
                        <th class="apd-value">{{ $permits->sarung_tangan_karet_confine }}</th>
                        <th class="apd-value">{{ $permits->scba }}</th>
                        <th class="apd-value">{{ $permits->full_body_harness_confine }}</th>
                        <th class="apd-value">{{ $permits->life_line_confine }}</th>
                        <th class="apd-value">{{ $permits->wearpak_confine }}</th>
                        <th class="apd-value">{{ $permits->first_aid_kit_confine }}</th>
                        <th class="apd-value">&nbsp;</th>
                        <th class="apd-value">&nbsp;</th>
                    </tr>
                </tbody>
            </table>
            <table>
                <tbody>
                    <tr class="notes-row">
                        <td class="notes" colspan="2">
                            <p>1) Yang berwenang mengeluarkan ijin adalah HSE Bintang Toedjoe.;</p>
                            <p>2) Dengan menandatangani formulir ini Pemohon memahami dan setuju bahwa Pemohon
                                bertanggung jawab untuk memastikan pekerjaan akan dilakukan dalam kondisi yang aman dan
                                sesuai dengan file instruksi kerja, dan standar keselamatan yang telah disepakati.;</p>
                            <p>3) Alat Pemadam kebakaran harus tersedia, semua bahan yang mudah terbakar harus
                                dikendalikan dengan baik, kontraktor harus memeriksa area 2 jam setelah pekerjaan panas
                                selesai. ;</p>
                            <p>4) Hanya dapat ditandatangani oleh HSE Bintang Toedjoe.;</p>
                            <p>5) Risiko untuk dikelola sesuai dengan persyaratan dalam penilaian risiko.;</p>
                            <p>6)Bekerja pada hari Minggu dapat dilakukan setelah mendapat persetujuan dari HSE Bintang
                                Toedjoe.</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="section-header" style="text-align: center; padding: 4px" colspan="2">Lampiran
                        </td>
                    </tr>
                    <tr class="attachment-section">
                        <td class="attachment-label">Job Safety Analysis (JSA)</td>
                        <td class="attachment-link">
                            <a href="{{ asset('storage/' . $permits->lampiran_jsa) }}" target="_blank">
                                {{ $permits->lampiran_jsa }}
                            </a>
                        </td>
                    </tr>
                    <tr class="attachment-section">
                        <td class="attachment-label">MSDS</td>
                        <td class="attachment-link">
                            <a href="{{ asset('storage/' . $permits->lampiran_msds) }}" target="_blank">
                                {{ $permits->lampiran_msds }}
                            </a>
                        </td>
                    </tr>
                    <tr class="attachment-section">
                        <td class="attachment-label">Daftar Peralatan</td>
                        <td class="attachment-link">
                            <a href="{{ asset('storage/' . $permits->lampiran_tools) }}" target="_blank">
                                {{ $permits->lampiran_tools }}
                            </a>
                        </td>
                    </tr>
                    <tr class="attachment-section">
                        <td class="attachment-label">Bukti Pemeriksaan Peralatan</td>
                        <td class="attachment-link">
                            <a href="{{ asset('storage/' . $permits->lampiran_pemeriksaan_tools) }}" target="_blank">
                                {{ $permits->lampiran_pemeriksaan_tools }}
                            </a>
                        </td>
                    </tr>
                    <tr class="attachment-section">
                        <td class="attachment-label">Bukti Pemeriksaan Scaffholding</td>
                        <td class="attachment-link">
                            <a href="{{ asset('storage/' . $permits->lampiran_scaffholding) }}" target="_blank">
                                {{ $permits->lampiran_scaffholding }}
                            </a>
                        </td>
                    </tr>
                    <tr class="attachment-section">
                        <td class="attachment-label">Lisensi SIO/SILO/SUKET</td>
                        <td class="attachment-link">
                            <a href="{{ asset('storage/' . $permits->lampiran_lisence) }}" target="_blank">
                                {{ $permits->lampiran_lisence }}
                            </a>
                        </td>
                    </tr>
                    <tr class="attachment-section">
                        <td class="attachment-label">Lifting Plan</td>
                        <td class="attachment-link">
                            <a href="{{ asset('storage/' . $permits->lampiran_lifting_plan) }}" target="_blank">
                                {{ $permits->lampiran_lifting_plan }}
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="footer-container">
                <div class="footer-text">
                    <div class="footer-right">
                        Lampiran 3 - WI-QO-QS-1005.03<br>
                    </div>
                    <div class="footer-center">
                        Dokumen ini telah ditandatangani secara elektronik menggunakan aplikasi FUPD Online dengan
                        melampirkan lembar persetujuan elektronik milik PT. Bintang Toedjoe (A Kalbe Company)
                    </div>
                    <div class="footer-right">
                        Halaman : 1/1
                    </div>
                </div>
                @if ($permits->status_permit == 1)
                    <div class="approved-image-container">
                        <img src="{{ public_path('assets/label_approved.jpg') }}" alt="Approved"
                            class="approved-image">
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>

</html>
