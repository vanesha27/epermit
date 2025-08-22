<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Permit Detail {{ $permits->nama_kontraktor }} {{ $permits->aktivitas }}
        {{ $permits->tanggal_pekerjaan_mulai }}</title>
    <!-- Flowbite -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/js/commentApproveReject.js')

</head>

<body class=" bg-gray-300">

    <x-header />

    <x-sidebar />

    {{-- DETAIL PERMIT --}}
    <section id="usersSection"
        class="relative overflow-x-auto shadow-md sm:rounded-lg xl:mt-24 mt-24 xl:ms-72 ms-2 xl:me-8 me-2 md:ms-72 md:me-8 mb-12 xl:mb-12 md:mb-12 rounded-lg">
        <div class="flex flex-col items-center justify-center p-4 bg-white rounded-lg shadow">
            <div class=" bg-blue-900 rounded-lg p-4 w-full">
                <h2 class="text-2xl font-bold text-white text-center">WORK PERMIT</h>
            </div>
            <hr class="border-t  border-gray-400 border-2 my-2 w-full">

            <div class="bg-gray-200 shadow w-full mb-8">
                <div class="bg-blue-600 p-2 w-full">
                    <h3 class="text-center font-semibold text-white">Data Umum Pekerjaan</h3>
                </div>
                <div class=" overflow-x-auto">
                    <table class="w-full border  border-black border-collapse">
                        <tbody>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">ID Permit</td>
                                <td class="text-right p-2 text-blue-700 font-semibold"> {{ $permits->id }}</td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Nama Pemohon</td>
                                <td class="text-right p-2 text-blue-700 font-semibold"> {{ $permits->nama_pemohon }}</td>
                            </tr>
                            <!-- Aktivitas -->
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Aktivitas</td>
                                <td class="text-right p-2 text-blue-700 font-semibold"> {{ $permits->aktivitas }}</td>
                            </tr>
                            <!-- PTW No -->
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">PTW No</td>
                                <td class="text-right p-2 text-blue-700 font-semibold"> {{ $permits->created_at }}</td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Nomor Purchase Order (PO)</td>
                                <td class="text-right p-2 text-blue-700 font-semibold"> {{ $permits->no_po }}</td>
                            </tr>
                            <!-- Lokasi -->
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Lokasi</td>
                                <td class="text-right p-2 text-blue-700 font-semibold"> {{ $permits->lokasi_site }}
                                </td>
                            </tr>
                            <tr class="border-b border-black">
                                <td class="font-semibold p-2 border-r  border-black">Area</td>
                                <td class="text-right p-2 text-blue-700 font-semibold"> {{ $permits->area }}
                            </tr>
                            <!-- Tanggal Pekerjaan -->
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Tanggal Pekerjaan</td>
                                <td class="text-right p-2 text-blue-700 font-semibold">
                                    {{ $permits->tanggal_pekerjaan_mulai }}</td>
                            </tr>
                            <!-- Durasi Pekerjaan -->
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Durasi Pekerjaan</td>
                                <td class="text-right p-2 text-blue-700 font-semibold">
                                    {{ $permits->tanggal_pekerjaan_mulai }} s/d
                                    {{ $permits->tanggal_pekerjaan_selesai }} ({{ $permits->durasi_pekerjaan }} Hari)
                                </td>
                            </tr>
                            <!-- Tanggal Permohonan -->
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Tanggal Permohonan</td>
                                <td class="text-right p-2 text-blue-700 font-semibold">
                                    {{ $permits->tanggal_permohonan }}</td>
                            </tr>
                            <!-- Nama Kontraktor -->
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Nama Kontraktor</td>
                                <td class="text-right p-2 text-blue-700 font-semibold">
                                    {{ $permits->nama_kontraktor }}</td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Email Kontraktor</td>
                                <td class="text-right p-2 text-blue-700 font-semibold">
                                    {{ $permits->email_kontraktor }}</td>
                            </tr>
                            <!-- Nama Supervisor -->
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Nama Supervisor</td>
                                <td class="text-right p-2 text-blue-700 font-semibold">
                                    {{ $permits->nama_supervisor }}</td>
                            </tr>
                            <!-- Nama Safety Officer -->
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Nama Safety Officer</td>
                                <td class="text-right p-2 text-blue-700 font-semibold">
                                    {{ $permits->nama_safetyOfficer }}</td>
                            </tr>
                            <!-- Jumlah Pekerja -->
                            <tr>
                                <td class="font-semibold p-2 border-r  border-black">Jumlah Pekerja</td>
                                <td class="text-right p-2 text-blue-700 font-semibold"> {{ $permits->jumlah_pekerja }}
                                    Orang</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-gray-200 shadow w-full mb-8">
                <div class="bg-green-600 p-2 w-full">
                    <h3 class="text-center font-semibold text-white">HSE Risk Analysis/Analisis Risiko HSE</h3>
                </div>
                <div class=" overflow-x-auto">
                    <table class="w-full border  border-black border-collapse">
                        <tbody>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">JSA validated and suitable for
                                    work/JSA divalidasi dan cocok untuk pekerjaan</td>
                                <td class="text-center p-2 text-blue-700 font-semibold"> {{ $permits->jsa_validate }}
                                </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Work not creating safety hazards
                                    for its surroundings/Bekerja tidak menciptakan bahaya keamanan untuk sekitarnya</td>
                                <td class="text-center p-2 text-blue-700 font-semibold">
                                    {{ $permits->work_safety_hazard }}</td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Ensure Work place is safe/Pastikan
                                    tempat kerja yang aman</td>
                                <td class="text-center p-2 text-blue-700 font-semibold"> {{ $permits->ensure_safe }}
                                </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Ensure Work place is
                                    clean/Pastikan tempat kerja yang bersih</td>
                                <td class="text-center p-2 text-blue-700 font-semibold"> {{ $permits->ensure_clean }}
                                </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">MSDS available ( if applicable ) /
                                    MSDS Tersedia (jika terdapat bahan kimia)</td>
                                <td class="text-center p-2 text-blue-700 font-semibold">
                                    {{ $permits->msds_availibility }} </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Tools and Equipment inspected /
                                    Peralatan dan Perlengkapan diperiksa</td>
                                <td class="text-center p-2 text-blue-700 font-semibold">
                                    {{ $permits->tools_equipment }}</td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Operating licensed available /
                                    Operasi berlisensi yang tersedia</td>
                                <td class="text-center p-2 text-blue-700 font-semibold">
                                    {{ $permits->operating_lisence }}</td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Scaffolding Inspected / Perancah
                                    diinspeksi (jika menggunakan)</td>
                                <td class="text-center p-2 text-blue-700 font-semibold">
                                    {{ $permits->scaffholding_inspect }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-gray-200 shadow w-full mb-8">
                <div class="bg-yellow-600 p-2 w-full">
                    <h3 class="text-center font-semibold text-white">Kind of Work & APD/Jenis Pekerjaan & Alat Yang
                        Harus Digunakan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border border-black border-collapse text-sm text-center">
                        <tbody>
                            <tr>
                                <th class="border border-black p-2 bg-gray-100 text-gray-700">Kind of Work</th>
                                <th colspan="12" class="border border-black p-2 bg-gray-100 text-gray-700">
                                    APD/Peralatan Yang Harus Digunakan</th>
                            </tr>
                            <tr>
                                <th class="border font-semibold border-black p-2 bg-gray-100 whitespace-nowrap"
                                    rowspan="2">Cold Work Permit / Ijin Kerja Dingin</th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Safety Shoes</th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Safety Helmet</th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Safety Vest (Rompi)
                                </th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Sarung Tangan Rajut
                                </th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Masker Kain</th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Earmuff/Earplug</th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">First Aid Kit</th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap"> </th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap"> </th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap"> </th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap"> </th>
                            </tr>
                            <tr>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700 ">
                                    {{ $permits->safety_shoes_cold }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_helmet_cold }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_vest_cold }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->sarung_tangan_cold }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->masker_kain_cold }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->earmuff_earplug_cold }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->first_aid_kit_cold }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                            </tr>
                            <tr>
                                <th class="border font-semibold border-black p-2 bg-gray-100" rowspan="2">Hot Work
                                    Permit / Ijin Kerja Panas</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Shoes</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Helmet</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Vest (Rompi)</th>
                                <th class="border border-black p-2 bg-gray-100 ">Sarung Tangan Las/Kulit</th>
                                <th class="border border-black p-2 bg-gray-100 ">Face Shield</th>
                                <th class="border border-black p-2 bg-gray-100 ">Welding Sleeve</th>
                                <th class="border border-black p-2 bg-gray-100 ">Apron/Wearpak</th>
                                <th class="border border-black p-2 bg-gray-100 ">Mask/Cartridge respirator</th>
                                <th class="border border-black p-2 bg-gray-100 ">Fire Extinguisher (APAR)</th>
                                <th class="border border-black p-2 bg-gray-100 ">Earmuff/Earplug</th>
                                <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">First Aid Kit</th>
                            </tr>
                            <tr>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700 ">
                                    {{ $permits->safety_shoes_hot }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_helmet_hot }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_vest_hot }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->sarung_tangan_las_hot }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->face_shield_hot }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->welding_sleeve_hot }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->apron_wearpak_hot }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->mask_cartridge_respirator_hot }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->apar_hot }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->earmuff_earplug_hot }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->first_aid_kit_hot }}</th>
                            </tr>
                            <tr>
                                <th class="border font-semibold border-black p-2 bg-gray-100" rowspan="2">Working
                                    at Height/ Ijin Bekerja Ketinggian</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Shoes</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Helmet - Chin Strap</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Vest (Rompi)</th>
                                <th class="border border-black p-2 bg-gray-100 ">Sarung Tangan Rajut</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Glasses/Goggles</th>
                                <th class="border border-black p-2 bg-gray-100 ">Masker Kain</th>
                                <th class="border border-black p-2 bg-gray-100 ">Full Body Harness</th>
                                <th class="border border-black p-2 bg-gray-100 ">Tangga</th>
                                <th class="border border-black p-2 bg-gray-100 ">Scaffholding</th>
                                <th class="border border-black p-2 bg-gray-100 ">Life Line</th>
                                <th class="border border-black p-2 bg-gray-100 ">First Aid Kit</th>
                            </tr>
                            <tr>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700 ">
                                    {{ $permits->safety_shoes_height }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_helmet_chin_strap_height }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_vest_height }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->sarung_tangan_height }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_glasses_height }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->masker_kain_height }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->full_body_harness_height }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->tangga_height }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->scaffholding_height }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->life_line_height }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->first_aid_kit_height }}</th>
                            </tr>
                            <tr>
                                <th class="border font-semibold border-black p-2 bg-gray-100" rowspan="2">Lifting
                                    Work / Pekerjaan Pengangkatan</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Shoes</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Helmet</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Vest (Rompi)</th>
                                <th class="border border-black p-2 bg-gray-100 ">Sarung Tangan Rajut</th>
                                <th class="border border-black p-2 bg-gray-100 ">Masker Kain</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Line/ Garis Keselamatan</th>
                                <th class="border border-black p-2 bg-gray-100 ">Signal Flag</th>
                                <th class="border border-black p-2 bg-gray-100 ">First Aid Kit</th>
                                <th class="border border-black p-2 bg-gray-100 "> </th>
                                <th class="border border-black p-2 bg-gray-100 "> </th>
                                <th class="border border-black p-2 bg-gray-100 "> </th>
                            </tr>
                            <tr>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_shoes_lifting }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_helmet_lifting }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_vest_lifting }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->sarung_tangan_lifting }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->masker_kain_lifting }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_line_lifting }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->signal_flag_lifting }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->first_aid_kit_lifting }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                            </tr>
                            <tr>
                                <th class="border font-semibold border-black p-2 bg-gray-100" rowspan="2">Confine
                                    Space / Ijin kerja Ruang Terbatas</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Shoes</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Helmet - Chin Strap</th>
                                <th class="border border-black p-2 bg-gray-100 ">Safety Vest (Rompi)</th>
                                <th class="border border-black p-2 bg-gray-100 ">Sarung Tangan Karet</th>
                                <th class="border border-black p-2 bg-gray-100 ">SCBA</th>
                                <th class="border border-black p-2 bg-gray-100 ">Full Body Harness</th>
                                <th class="border border-black p-2 bg-gray-100 ">Life Line</th>
                                <th class="border border-black p-2 bg-gray-100 ">Wearpak</th>
                                <th class="border border-black p-2 bg-gray-100 ">First Aid Kit</th>
                                <th class="border border-black p-2 bg-gray-100 "></th>
                                <th class="border border-black p-2 bg-gray-100 "></th>
                            </tr>
                            <tr>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700 ">
                                    {{ $permits->safety_shoes_confine }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_helmet_chin_strap_confine }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->safety_vest_confine }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->sarung_tangan_karet_confine }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700"> {{ $permits->scba }}
                                </th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->full_body_harness_confine }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->life_line_confine }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->wearpak_confine }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700">
                                    {{ $permits->first_aid_kit_confine }}</th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700"></th>
                                <th class="border border-black p-2 bg-gray-100 text-blue-700"></th>
                            </tr>
                    </table>
                </div>
            </div>

            <div class="bg-gray-200 shadow w-full mb-8">
                <div class=" bg-lime-600 p-2 w-full">
                    <h3 class="text-center font-semibold text-white">Lampiran</h3>
                </div>
                <div class=" overflow-x-auto">
                    <table class="w-full border  border-black border-collapse">
                        <tbody>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Job Safety Analysis</td>
                                <td class="text-center p-2 text-blue-700 font-semibold">
                                    @if ($permits->lampiran_jsa)
                                        <a href="{{ asset('storage/' . $permits->lampiran_jsa) }}"
                                            target="_blank" class="text-blue-500 underline">
                                            Lihat Lampiran JSA
                                        </a>
                                    @else
                                        <span class="text-gray-500">Belum ada lampiran</span>
                                    @endif
                                </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">MSDS</td>
                                <td class="text-center p-2 text-blue-700 font-semibold"> @if ($permits->lampiran_msds)
                                    <a href="{{ asset('storage/' . $permits->lampiran_msds) }}"
                                        target="_blank" class="text-blue-500 underline">
                                        Lihat Lampiran MSDS
                                    </a>
                                @else
                                    <span class="text-gray-500">Belum ada lampiran</span>
                                @endif
                                </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Daftar Peralatan</td>
                                <td class="text-center p-2 text-blue-700 font-semibold">
                                    @if ($permits->lampiran_tools)
                                            <a href="{{ asset('storage/' . $permits->lampiran_tools) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran Daftar Peralatan
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif
                                </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Bukti Pemeriksaan Peralatan</td>
                                <td class="text-center p-2 text-blue-700 font-semibold">
                                    @if ($permits->lampiran_pemeriksaan_tools)
                                            <a href="{{ asset('storage/' . $permits->lampiran_pemeriksaan_tools) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran Bukti Pemeriksaan Peralatan
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif
                                </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Bukti Pemeriksaan Scaffholding
                                </td>
                                <td class="text-center p-2 text-blue-700 font-semibold">@if ($permits->lampiran_scaffholding)
                                    <a href="{{ asset('storage/' . $permits->lampiran_scaffholding) }}"
                                        target="_blank" class="text-blue-500 underline">
                                        Lihat Lampiran Pemeriksaan Scaffholding
                                    </a>
                                @else
                                    <span class="text-gray-500">Belum ada lampiran</span>
                                @endif </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Lisesnsi SIO/SILO/SUKET</td>
                                <td class="text-center p-2 text-blue-700 font-semibold">
                                    @if ($permits->lampiran_lisence)
                                            <a href="{{ asset('storage/' . $permits->lampiran_lisence) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran Lisesnsi SIO/SILO/SUKET
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif
                                </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black">Lifting Plan</td>
                                <td class="text-center p-2 text-blue-700 font-semibold">
                                    @if ($permits->lampiran_lifting_plan)
                                            <a href="{{ asset('storage/' . $permits->lampiran_lifting_plan) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran Lifting Plan
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-gray-200 shadow w-full mb-8">
                <div class=" bg-cyan-700 p-2 w-full">
                    <h3 class="text-center font-semibold text-white">Status</h3>
                </div>
                <div class=" overflow-x-auto">
                    <table class="w-full border  border-black border-collapse">
                        <tbody>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black text-center"> </td>
                                <td class="font-semibold p-2 border-r  border-black text-center ">Pemohon :</td>
                                <td class="font-semibold p-2 border-r  border-black text-center ">Mengetahui :</td>
                                <td class="font-semibold p-2 border-r  border-black text-center ">Menyetujui :</td>
                                <td class="font-semibold p-2 border-r  border-black text-center ">Menyetujui :</td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black text-center"> </td>
                                <td class="font-semibold p-2 border-r  border-black text-center whitespace-nowrap">Site
                                    Manager /HSE Kontraktor</td>
                                <td class="font-semibold p-2 border-r  border-black text-center whitespace-nowrap">User
                                    (Supervisor Area)</td>
                                <td class="font-semibold p-2 border-r  border-black text-center whitespace-nowrap">User
                                    (Manager Area)</td>
                                <td class="font-semibold p-2 border-r  border-black text-center whitespace-nowrap">HSE
                                    PT Bintang Toedjoe</td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black text-center"> </td>
                                <td
                                    class="font-extrabold text-4xl text-red-800 py-16 px-4 border-r  border-black text-center">
                                    {{ $permits->esign }}</td>
                                <td
                                    class="font-extrabold text-4xl text-red-800 py-16 px-4 border-r border-black text-center">
                                    {{ $permits->status_spv == 0 ? 'Pending' : ($permits->status_spv == 1 ? 'Approved' : 'Rejected') }}
                                </td>
                                <td
                                    class="font-extrabold text-4xl text-red-800 py-16 px-4 border-r border-black text-center">
                                    {{ $permits->status_mnjr == 0 ? 'Pending' : ($permits->status_mnjr == 1 ? 'Approved' : 'Rejected') }}
                                </td>
                                <td
                                    class="font-extrabold text-4xl text-red-800 py-16 px-4 border-r border-black text-center">
                                    {{ $permits->status_hse == 0 ? 'Pending' : ($permits->status_hse == 1 ? 'Approved' : 'Rejected') }}
                                </td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black text-center"> </td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->nama_supervisor }}</td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->supervisor_area }}</td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->manager_area }}</td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->hse }}</td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class="font-semibold p-2 border-r  border-black text-center px-4">comment</td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->created_at }}</td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->comment_spv }}</td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->comment_mnjr }}</td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->comment_hse }}</td>
                            </tr>
                            <tr class="border-b  border-black">
                                <td class=" font-semibold p-2 border-r border-black text-center px-4"> Waktu
                                    Aprroval/Reject</td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                </td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->tanggal_approval_spv }}</td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->tanggal_approval_mnjr }}</td>
                                <td class="font-bold p-2 border-r  border-black text-center text-blue-700">
                                    {{ $permits->tanggal_approval_hse }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            @if (in_array(Auth::user()->role, ['HSE', 'Manajer Area', 'Supervisor Area']) &&
                    $permits->status_permit == 0 &&
                    in_array(Auth::user()->email, [
                        $permits->email_supervisor_area,
                        $permits->email_manager_area,
                        $permits->email_hse,
                    ]))
                <!-- Main Content -->
                <div class="w-full p-4">
                    <label for="message" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Tambahkan Komentar
                    </label>
                    <textarea id="comment-text" rows="4"
                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 @if ($disableAction) cursor-not-allowed opacity-50 @endif"
                        placeholder="Tulis komentar Anda..." @if ($disableAction) disabled @endif></textarea>
                </div>
            @endif

            <div class="w-full flex">
                <div class="text-left w-full my-4">
                    <button class="me-4">
                        <a href="{{ route('permit.download', ['permit_id' => $permits->id]) }}"
                            class="flex items-center p-4 bg-gray-500 hover:bg-gray-600 rounded-full text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6 me-2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            Download E-PTW
                        </a>
                    </button>
                </div>

                @if (in_array(Auth::user()->role, ['HSE', 'Manajer Area', 'Supervisor Area']) &&
                        $permits->status_permit == 0 &&
                        in_array(Auth::user()->email, [
                            $permits->email_supervisor_area,
                            $permits->email_manager_area,
                            $permits->email_hse,
                        ]))
                    <div class="md:flex md:justify-end grid grid-rows-2 place-items-end gap-2 md:gap-12 w-full my-4">
                        <form id="approve-form"
                            action="{{ route('permit.updateStatus', ['permit_id' => $permits->id, 'status' => 'approve']) }}"
                            method="POST">
                            @csrf
                            <input type="hidden" name="comment" id="approve-comment">
                            <button type="button" onclick="handleSubmit('approve-form')"
                                class="flex items-center @if ($disableAction) cursor-not-allowed opacity-50 @endif"
                                @if ($disableAction) disabled @endif>
                                <span
                                    class="flex items-center p-4 bg-green-600 hover:bg-green-500 rounded-full text-white">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Approve
                                </span>
                            </button>
                        </form>

                        <form id="reject-form"
                            action="{{ route('permit.updateStatus', ['permit_id' => $permits->id, 'status' => 'reject']) }}"
                            method="POST">
                            @csrf
                            <input type="hidden" name="comment" id="reject-comment">
                            <button type="button" onclick="handleSubmit('reject-form')"
                                class="flex items-center p-4 bg-red-600 hover:bg-red-500 rounded-full text-white @if ($disableAction) cursor-not-allowed opacity-50 @endif"
                                @if ($disableAction) disabled @endif>
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Reject
                            </button>
                        </form>
                    </div>
            </div>
            @endif
        </div>


    </section>
</body>


<!-- Modal with Animation -->
<div id="warningModal"
    class="hidden fixed inset-0 z-50 overflow-y-auto h-full w-full transition-all duration-300 ease-in-out">
    <!-- Backdrop with fade -->
    <div class="fixed inset-0 transition-opacity" aria-hidden="true">
        <div class="absolute inset-0 bg-gray-600 opacity-0 transition-opacity duration-300" id="modal-backdrop">
        </div>
    </div>

    <!-- Modal Content with slide and fade -->
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white transform opacity-0 transition-all duration-300 -translate-y-full"
        id="modal-content">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">Peringatan!</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">
                    Mohon isi komentar sebelum melakukan approve atau reject.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button id="closeModal"
                    class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal"
    class="hidden fixed inset-0 z-50 overflow-y-auto h-full w-full transition-all duration-300 ease-in-out">
    <!-- Backdrop with fade -->
    <div class="fixed inset-0 transition-opacity" aria-hidden="true">
        <div class="absolute inset-0 bg-gray-600 opacity-0 transition-opacity duration-300"
            id="success-modal-backdrop"></div>
    </div>

    <!-- Modal Content with slide and fade -->
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white transform opacity-0 transition-all duration-300 -translate-y-full"
        id="success-modal-content">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                    </path>
                </svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4" id="success-modal-title">
                Sukses!</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500" id="success-modal-message">
                    <!-- Message will be set dynamically -->
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button id="closeSuccessModal"
                    class="px-4 py-2 bg-green-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-300">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>


<div id="loadingModal" tabindex="-1" aria-hidden="true"
    class="hidden fixed top-0 left-0 right-0 bottom-0 z-50 justify-center items-center w-full h-full bg-gray-500 bg-opacity-50">
    <div class="relative p-4 w-full max-w-md h-auto bg-white rounded-lg shadow-lg">
        <!-- Modal content -->
        <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
            <!-- Animasi Loading -->
            <div class="flex justify-center space-x-2 mb-3.5">
                <span class="w-3 h-3 bg-yellow-300 rounded-full animate-bounce [animation-delay:-0.3s]"></span>
                <span class="w-3 h-3 bg-yellow-300 rounded-full animate-bounce [animation-delay:-0.15s]"></span>
                <span class="w-3 h-3 bg-yellow-300 rounded-full animate-bounce"></span>
                <span class="w-3 h-3 bg-yellow-300 rounded-full animate-bounce [animation-delay:0.15s]"></span>
            </div>
            <p class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                Memproses Permintaan, Harap Tunggu...</p>
        </div>
    </div>
</div>

</html>
