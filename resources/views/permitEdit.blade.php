<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Permit Edit {{ $permits->nama_kontraktor }} {{ $permits->aktivitas }} {{ $permits->tanggal_pekerjaan_mulai }}
    </title>
    <!-- Flowbite -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/js/permitEdit.js')
    @vite('resources/js/mapsAreaEditForm.js')


</head>

<body class=" bg-gray-300">


    <!-- Modal Loading -->
    <div id="loading-modal" tabindex="-1" aria-hidden="true"
        class="opacity-0 pointer-events-none z-[9999] flex fixed top-0 left-0 right-0 bottom-0 justify-center items-center w-full h-full bg-gray-500 bg-opacity-50">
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

    <!-- Modal Sukses -->
    <div id="success-modal" tabindex="-1" aria-hidden="true"
        class="hidden fixed top-0 right-0 left-0 z-[9999] justify-center items-center w-full md:inset-0 h-modal md:h-full opacity-0 scale-90 transition-all duration-300">
        <div class="fixed inset-0 bg-black bg-opacity-50"></div>
        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
            <!-- Modal content -->
            <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                <div
                    class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900 p-2 flex items-center justify-center mx-auto mb-3.5">
                    <svg aria-hidden="true" class="w-8 h-8 text-green-500 dark:text-green-400" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Success</span>
                </div>
                <p class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    Perubahan Permit Berhasil Disimpan!</p>
            </div>
        </div>
    </div>

    <!-- Modal Warning -->
    <div id="warning-modal" tabindex="-1" aria-hidden="true"
        class="opacity-0 pointer-events-none z-[9999] fixed inset-0 flex items-center justify-center w-full h-full scale-90 transition-all duration-300">
        <div class="fixed inset-0 bg-black bg-opacity-50"></div>
        <div class="relative p-4 w-full max-w-md bg-white rounded-lg shadow-lg dark:bg-gray-800">
            <!-- Konten Modal -->
            <div class="text-center">
                <div
                    class="w-12 h-12 mx-auto mb-3.5 flex items-center justify-center rounded-full bg-yellow-100 dark:bg-yellow-900 p-2">
                    <svg class="w-8 h-8 text-yellow-500 dark:text-yellow-400 animate-bounce" fill="currentColor"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M12 2a1 1 0 0 1 .89.55l9 18A1 1 0 0 1 21 22H3a1 1 0 0 1-.89-1.45l9-18A1 1 0 0 1 12 2Zm0 4.12L5.38 20h13.24L12 6.12ZM11 10h2v6h-2v-6Zm2 8h-2v2h2v-2Z">
                        </path>
                    </svg>
                    <span class="sr-only">Warning</span>
                </div>
                <p class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    Anda Tidak Melakukan Perubahan Apapun!
                </p>
                <button id="closeWarningModal"
                    class="px-4 py-2 bg-yellow-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-300">
                    OK
                </button>
            </div>
        </div>
    </div>


    <x-header />

    <x-sidebar />

    <form action="{{ route('update-permit', $permits->id) }}" method="POST" enctype="multipart/form-data"
        id="form-edit">
        @csrf
        {{-- DETAIL PERMIT --}}
        <section id="usersSection"
            class="relative overflow-x-auto shadow-md sm:rounded-lg xl:mt-24 mt-24 xl:ms-72 ms-2 xl:me-8 me-2 md:ms-72 md:me-8 mb-12 xl:mb-12 md:mb-12 rounded-lg">
            <div class="flex flex-col items-center justify-center p-4 bg-white rounded-lg shadow">
                <div class=" bg-yellow-400 rounded-lg p-4 w-full">
                    <h2 class="text-2xl font-bold text-white text-center">EDIT WORK PERMIT</h>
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
                                    <td class="font-semibold p-2 border-r  border-black">Nama Pemohon</td>
                                    <td class="p-2 text-blue-700 font-semibold "> <input type="text" name="nama_pemohon"
                                            id="" value="{{ $permits->nama_pemohon }}" class=" w-full rounded-lg">
                                    </td>
                                </tr>
                                <!-- Aktivitas -->
                                <tr class="border-b  border-black">
                                    <td class="font-semibold p-2 border-r  border-black">Aktivitas</td>
                                    <td class="p-2 text-blue-700 font-semibold "> <input type="text" name="aktivitas"
                                            id="" value="{{ $permits->aktivitas }}" class=" w-full rounded-lg">
                                    </td>
                                </tr>
                                <!-- PTW No -->
                                <tr class="border-b  border-black">
                                    <td class="font-semibold p-2 border-r  border-black">PTW No</td>
                                    <td class="p-2 text-blue-700 font-semibold "> <input type="text"
                                            name="created_at" id="" value="{{ $permits->created_at }}"
                                            class=" w-full rounded-lg">
                                    </td>
                                </tr>
                                <tr class="border-b  border-black">
                                    <td class="font-semibold p-2 border-r  border-black">No Purchase Order (PO)</td>
                                    <td class="p-2 text-blue-700 font-semibold "> <input type="text" name="no_po"
                                            id="" value="{{ $permits->no_po }}" class=" w-full rounded-lg">
                                    </td>
                                </tr>
                                <!-- Lokasi -->
                                <tr class="border-b border-black">
                                    <td class="font-semibold p-2 border-r border-black">Lokasi</td>
                                    <td class="p-2">
                                        <select name="lokasi_site" id="lokasi_site"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Pulogadung"
                                                {{ $permits->lokasi_site == 'Pulogadung' ? 'selected' : '' }}>Pulogadung
                                            </option>
                                            <option value="Cikarang"
                                                {{ $permits->lokasi_site == 'Cikarang' ? 'selected' : '' }}>Cikarang
                                            </option>
                                        </select>
                                    </td>
                                    
                                </tr>
                                <tr class="border-black">
                                    <td class="font-semibold p-2 border-r border-black">Area</td>
                                    <td class="p-2">
                                        <input type="text" name="area_display" value="{{ $permits->area }}" 
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold" readonly>
                                        <input type="hidden" name="area" value="{{ $permits->area }}">
                                    </td>
                                </tr>

                                <tr class=" border-black">
                                    <td class= "font-semibold p-2 border-r border-black"></td>
                                    <td class="mt-4 px-4 pb-2 text-gray-500">
                                        Untuk memperbarui area silahkan pilih ulang lokasi sampai pilihan lantai tersedia untuk dipilih.
                                    </td>
                                </tr>

                                <tr class=" border-black">
                                    <td class= "font-semibold p-2 border-r border-black"></td>
                                    <td class="mt-4 px-4 pb-2">
                                        <label for="lantai" class="block text-gray-700 font-semibold">Lantai</label>
                                        <select id="lantai" name="lantai"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                            disabled>
                                            <option value="">-- Pilih Lantai --</option>
                                        </select>
                                    </td>
                                </tr>

                                <tr class="border-b border-black">
                                    <td class= "font-semibold p-2 border-r border-black"></td>
                                    <td class="mt-4 px-4 pb-2">
                                        <label for="area" class="block text-gray-700 font-semibold">Area</label>
                                        <select id="area" name="area"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                            disabled required>
                                            <option value="">-- Pilih Area --</option>
                                        </select>
                                    </td>
                                </tr>
                                <!-- Durasi Pekerjaan -->
                                <tr class="border-b border-black">
                                    <td class="font-semibold p-2 border-r border-black">Durasi Pekerjaan</td>
                                    <td class="p-2">
                                        <div class="flex flex-col md:flex-row items-center gap-2 w-full">
                                            <input type="date" name="tanggal_pekerjaan_mulai"
                                                value="{{ $permits->tanggal_pekerjaan_mulai }}"
                                                class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">

                                            <span class="inline text-blue-700">s/d</span>

                                            <input type="date" name="tanggal_pekerjaan_selesai"
                                                value="{{ $permits->tanggal_pekerjaan_selesai }}"
                                                class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">

                                            <div class="flex items-center gap-2 w-full">
                                                <input type="number" name="durasi_pekerjaan"
                                                    value="{{ $permits->durasi_pekerjaan }}"
                                                    class="border border-gray-300 rounded-lg p-2 w-full text-center text-blue-700 font-semibold"
                                                    min="1">
                                                <span class=" text-blue-700">Hari</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Tanggal Permohonan -->
                                <tr class="border-b border-black">
                                    <td class="font-semibold p-2 border-r border-black">Tanggal Permohonan</td>
                                    <td class="p-2">
                                        <input type="date" name="tanggal_permohonan"
                                            value="{{ $permits->tanggal_permohonan }}"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                    </td>
                                </tr>
                                <!-- Nama Kontraktor -->
                                <tr class="border-b border-black">
                                    <td class="font-semibold p-2 border-r border-black">Nama Kontraktor</td>
                                    <td class="p-2">
                                        <input type="text" name="nama_kontraktor"
                                            value="{{ $permits->nama_kontraktor }}"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                    </td>
                                </tr>
                                <tr class="border-b border-black">
                                    <td class="font-semibold p-2 border-r border-black">Email Kontraktor</td>
                                    <td class="p-2">
                                        <input type="text" name="email_kontraktor"
                                            value="{{ $permits->email_kontraktor }}"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                    </td>
                                </tr>
                                <!-- Nama Supervisor -->
                                <tr class="border-b border-black">
                                    <td class="font-semibold p-2 border-r border-black">Nama Supervisor</td>
                                    <td class="p-2">
                                        <input type="text" name="nama_supervisor"
                                            value="{{ $permits->nama_supervisor }}"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                    </td>
                                </tr>
                                <!-- Nama Safety Officer -->
                                <tr class="border-b border-black">
                                    <td class="font-semibold p-2 border-r border-black">Nama Safety Officer</td>
                                    <td class="p-2">
                                        <input type="text" name="nama_safetyOfficer"
                                            value="{{ $permits->nama_safetyOfficer }}"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                    </td>
                                </tr>
                                <!-- Jumlah Pekerja -->
                                <tr class="border-b border-black">
                                    <td class="font-semibold p-2 border-r border-black">Jumlah Pekerja</td>
                                    <td class="flex items-center p-2">
                                        <input type="number" name="jumlah_pekerja"
                                            value="{{ $permits->jumlah_pekerja }}"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold"
                                            min="1">
                                        <span class=" ms-2 text-blue-700 font-semibold">Orang</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-gray-200 shadow w-full mb-8">
                    <div class="bg-green-600 p-2 w-full">
                        <h3 class="text-center font-semibold text-white">HSE Risk Analysis/Analisis Risiko HSE</h3>
                    </div>
                    <div class="overflow-x-auto"> <!-- Tambahkan scrolling horizontal -->
                        <table class="w-full border border-black border-collapse min-w-[600px]">
                            <tbody>
                                @foreach ([
        'jsa_validate' => 'JSA validated and suitable for work/JSA divalidasi dan cocok untuk pekerjaan',
        'work_safety_hazard' => 'Work not creating safety hazards for its surroundings/Bekerja tidak menciptakan bahaya keamanan untuk sekitarnya',
        'ensure_safe' => 'Ensure Work place is safe/Pastikan tempat kerja yang aman',
        'ensure_clean' => 'Ensure Work place is clean/Pastikan tempat kerja yang bersih',
        'msds_availibility' => 'MSDS available (if applicable) / MSDS Tersedia (jika terdapat bahan kimia)',
        'tools_equipment' => 'Tools and Equipment inspected / Peralatan dan Perlengkapan diperiksa',
        'operating_lisence' => 'Operating licensed available / Operasi berlisensi yang tersedia',
        'scaffholding_inspect' => 'Scaffolding Inspected / Perancah diinspeksi (jika menggunakan)',
    ] as $name => $label)
                                    <tr class="border-b border-black">
                                        <td class="font-semibold p-2 border-r border-black w-2/3">{{ $label }}
                                        </td>
                                        <td class="p-2 text-center w-1/3">
                                            <select name="{{ $name }}"
                                                class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                                <option value="Ya"
                                                    {{ $permits->$name == 'Ya' ? 'selected' : '' }}>Ya
                                                </option>
                                                <option value="Tidak"
                                                    {{ $permits->$name == 'Tidak' ? 'selected' : '' }}>
                                                    Tidak</option>
                                                <option value="N/A"
                                                    {{ $permits->$name == 'N/A' ? 'selected' : '' }}>
                                                    N/A</option>
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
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
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Safety Helmet
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Safety Vest
                                        (Rompi)
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Sarung Tangan
                                        Rajut
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Masker Kain</th>
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">Earmuff/Earplug
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">First Aid Kit
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap"> </th>
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap"> </th>
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap"> </th>
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap"> </th>
                                </tr>
                                <tr>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_shoes_cold"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_shoes_cold == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->safety_shoes_cold == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_shoes_cold == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_helmet_cold"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_helmet_cold == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->safety_helmet_cold == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_helmet_cold == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_vest_cold"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_vest_cold == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->safety_vest_cold == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_vest_cold == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="sarung_tangan_cold"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->sarung_tangan_cold == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->sarung_tangan_cold == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->sarung_tangan_cold == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="masker_kain_cold"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->masker_kain_cold == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->masker_kain_cold == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->masker_kain_cold == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="earmuff_earplug_cold"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->earmuff_earplug_cold == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->earmuff_earplug_cold == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->earmuff_earplug_cold == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="first_aid_kit_cold"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->first_aid_kit_cold == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->first_aid_kit_cold == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->first_aid_kit_cold == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                    <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                    <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                    <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                </tr>
                                <tr>
                                    <th class="border font-semibold border-black p-2 bg-gray-100" rowspan="2">Hot
                                        Work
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
                                    <th class="border border-black p-2 bg-gray-100 whitespace-nowrap">First Aid Kit
                                    </th>
                                </tr>
                                <tr>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_shoes_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_shoes_hot == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->safety_shoes_hot == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_shoes_hot == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_helmet_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_helmet_hot == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->safety_helmet_hot == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_helmet_hot == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_vest_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_vest_hot == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->safety_vest_hot == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_vest_hot == 'N/A' ? 'selected' : '' }}>N/A</option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="sarung_tangan_las_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->sarung_tangan_las_hot == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->sarung_tangan_las_hot == 'Tidak' ? 'selected' : '' }}>
                                                Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->sarung_tangan_las_hot == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="face_shield_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->face_shield_hot == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->face_shield_hot == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->face_shield_hot == 'N/A' ? 'selected' : '' }}>N/A</option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="welding_sleeve_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->welding_sleeve_hot == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->welding_sleeve_hot == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->welding_sleeve_hot == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="apron_wearpak_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->apron_wearpak_hot == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->apron_wearpak_hot == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->apron_wearpak_hot == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="mask_cartridge_respirator_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->mask_cartridge_respirator_hot == 'Ya' ? 'selected' : '' }}>
                                                Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->mask_cartridge_respirator_hot == 'Tidak' ? 'selected' : '' }}>
                                                Tidak</option>
                                            <option value="N/A"
                                                {{ $permits->mask_cartridge_respirator_hot == 'N/A' ? 'selected' : '' }}>
                                                N/A</option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="apar_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya" {{ $permits->apar_hot == 'Ya' ? 'selected' : '' }}>
                                                Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->apar_hot == 'Tidak' ? 'selected' : '' }}>
                                                Tidak</option>
                                            <option value="N/A"
                                                {{ $permits->apar_hot == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="earmuff_earplug_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->earmuff_earplug_hot == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->earmuff_earplug_hot == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->earmuff_earplug_hot == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="first_aid_kit_hot"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->first_aid_kit_hot == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->first_aid_kit_hot == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->first_aid_kit_hot == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                </tr>
                                <tr>
                                    <th class="border font-semibold border-black p-2 bg-gray-100" rowspan="2">
                                        Working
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
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_shoes_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_shoes_height == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->safety_shoes_height == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_shoes_height == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_helmet_chin_strap_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_helmet_chin_strap_height == 'Ya' ? 'selected' : '' }}>
                                                Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->safety_helmet_chin_strap_height == 'Tidak' ? 'selected' : '' }}>
                                                Tidak</option>
                                            <option value="N/A"
                                                {{ $permits->safety_helmet_chin_strap_height == 'N/A' ? 'selected' : '' }}>
                                                N/A</option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_vest_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_vest_height == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->safety_vest_height == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_vest_height == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="sarung_tangan_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->sarung_tangan_height == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->sarung_tangan_height == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->sarung_tangan_height == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_glasses_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_glasses_height == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->safety_glasses_height == 'Tidak' ? 'selected' : '' }}>
                                                Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_glasses_height == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="masker_kain_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->masker_kain_height == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->masker_kain_height == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->masker_kain_height == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="full_body_harness_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->full_body_harness_height == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->full_body_harness_height == 'Tidak' ? 'selected' : '' }}>
                                                Tidak</option>
                                            <option value="N/A"
                                                {{ $permits->full_body_harness_height == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="tangga_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->tangga_height == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->tangga_height == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->tangga_height == 'N/A' ? 'selected' : '' }}>N/A</option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="scaffholding_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->scaffholding_height == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->scaffholding_height == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->scaffholding_height == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="life_line_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->life_line_height == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->life_line_height == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->life_line_height == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="first_aid_kit_height"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->first_aid_kit_height == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->first_aid_kit_height == 'Tidak' ? 'selected' : '' }}>
                                                Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->first_aid_kit_height == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                </tr>
                                <tr>
                                    <th class="border font-semibold border-black p-2 bg-gray-100" rowspan="2">
                                        Lifting
                                        Work / Pekerjaan Pengangkatan</th>
                                    <th class="border border-black p-2 bg-gray-100 ">Safety Shoes</th>
                                    <th class="border border-black p-2 bg-gray-100 ">Safety Helmet</th>
                                    <th class="border border-black p-2 bg-gray-100 ">Safety Vest (Rompi)</th>
                                    <th class="border border-black p-2 bg-gray-100 ">Sarung Tangan Rajut</th>
                                    <th class="border border-black p-2 bg-gray-100 ">Masker Kain</th>
                                    <th class="border border-black p-2 bg-gray-100 ">Safety Line/ Garis Keselamatan
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100 ">Signal Flag</th>
                                    <th class="border border-black p-2 bg-gray-100 ">First Aid Kit</th>
                                    <th class="border border-black p-2 bg-gray-100 "> </th>
                                    <th class="border border-black p-2 bg-gray-100 "> </th>
                                    <th class="border border-black p-2 bg-gray-100 "> </th>
                                </tr>
                                <tr>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_shoes_lifting"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_shoes_lifting == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->safety_shoes_lifting == 'Tidak' ? 'selected' : '' }}>
                                                Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_shoes_lifting == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_helmet_lifting"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_helmet_lifting == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->safety_helmet_lifting == 'Tidak' ? 'selected' : '' }}>
                                                Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_helmet_lifting == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_vest_lifting"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_vest_lifting == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->safety_vest_lifting == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_vest_lifting == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="sarung_tangan_lifting"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->sarung_tangan_lifting == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->sarung_tangan_lifting == 'Tidak' ? 'selected' : '' }}>
                                                Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->sarung_tangan_lifting == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="masker_kain_lifting"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->masker_kain_lifting == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->masker_kain_lifting == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->masker_kain_lifting == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_line_lifting"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_line_lifting == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->safety_line_lifting == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_line_lifting == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="signal_flag_lifting"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->signal_flag_lifting == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->signal_flag_lifting == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->signal_flag_lifting == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="first_aid_kit_lifting"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->first_aid_kit_lifting == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->first_aid_kit_lifting == 'Tidak' ? 'selected' : '' }}>
                                                Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->first_aid_kit_lifting == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                    <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                    <th class="border border-black p-2 bg-gray-100 text-blue-700"> </th>
                                </tr>
                                <tr>
                                    <th class="border font-semibold border-black p-2 bg-gray-100" rowspan="2">
                                        Confine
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
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_shoes_confine"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_shoes_confine == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->safety_shoes_confine == 'Tidak' ? 'selected' : '' }}>
                                                Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_shoes_confine == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_helmet_chin_strap_confine"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_helmet_chin_strap_confine == 'Ya' ? 'selected' : '' }}>
                                                Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->safety_helmet_chin_strap_confine == 'Tidak' ? 'selected' : '' }}>
                                                Tidak</option>
                                            <option value="N/A"
                                                {{ $permits->safety_helmet_chin_strap_confine == 'N/A' ? 'selected' : '' }}>
                                                N/A</option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="safety_vest_confine"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->safety_vest_confine == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->safety_vest_confine == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->safety_vest_confine == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="sarung_tangan_karet_confine"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->sarung_tangan_karet_confine == 'Ya' ? 'selected' : '' }}>
                                                Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->sarung_tangan_karet_confine == 'Tidak' ? 'selected' : '' }}>
                                                Tidak</option>
                                            <option value="N/A"
                                                {{ $permits->sarung_tangan_karet_confine == 'N/A' ? 'selected' : '' }}>
                                                N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="scba"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya" {{ $permits->scba == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak" {{ $permits->scba == 'Tidak' ? 'selected' : '' }}>
                                                Tidak</option>
                                            <option value="N/A" {{ $permits->scba == 'N/A' ? 'selected' : '' }}>
                                                N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="full_body_harness_confine"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->full_body_harness_confine == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->full_body_harness_confine == 'Tidak' ? 'selected' : '' }}>
                                                Tidak</option>
                                            <option value="N/A"
                                                {{ $permits->full_body_harness_confine == 'N/A' ? 'selected' : '' }}>
                                                N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="life_line_confine"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->life_line_confine == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->life_line_confine == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->life_line_confine == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="wearpak_confine"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->wearpak_confine == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak"
                                                {{ $permits->wearpak_confine == 'Tidak' ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->wearpak_confine == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
                                    <th class="border border-black p-2 bg-gray-100">
                                        <select name="first_aid_kit_confine"
                                            class="border border-gray-300 rounded-lg p-2 w-full text-blue-700 font-semibold">
                                            <option value="Ya"
                                                {{ $permits->first_aid_kit_confine == 'Ya' ? 'selected' : '' }}>Ya
                                            </option>
                                            <option value="Tidak"
                                                {{ $permits->first_aid_kit_confine == 'Tidak' ? 'selected' : '' }}>
                                                Tidak
                                            </option>
                                            <option value="N/A"
                                                {{ $permits->first_aid_kit_confine == 'N/A' ? 'selected' : '' }}>N/A
                                            </option>
                                        </select>
                                    </th>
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
                                    <td class="font-semibold p-2 border-r border-black">Job Safety Analysis</td>
                                    <td
                                        class="flex justify-between items-center text-center p-2 text-blue-700 font-semibold">
                                        <!-- Jika ada file yang sudah diupload, tampilkan link -->
                                        @if ($permits->lampiran_jsa)
                                            <a href="{{ asset('storage/' . $permits->lampiran_jsa) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran JSA
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif

                                        <!-- Input untuk upload file -->
                                        <input type="file" name="lampiran_jsa"
                                            class="mt-2 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white">
                                    </td>

                                </tr>
                                <tr class="border-b  border-black">
                                    <td class="font-semibold p-2 border-r border-black">MSDS</td>
                                    <td
                                        class="flex justify-between items-center text-center p-2 text-blue-700 font-semibold">
                                        <!-- Jika ada file yang sudah diupload, tampilkan link -->
                                        @if ($permits->lampiran_msds)
                                            <a href="{{ asset('storage/' . $permits->lampiran_msds) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran MSDS
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif

                                        <!-- Input untuk upload file -->
                                        <input type="file" name="lampiran_msds"
                                            class="mt-2 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white">
                                    </td>

                                </tr>
                                <tr class="border-b  border-black">
                                    <td class="font-semibold p-2 border-r border-black">Daftar Peralatan</td>
                                    <td
                                        class="flex justify-between items-center text-center p-2 text-blue-700 font-semibold">
                                        <!-- Jika ada file yang sudah diupload, tampilkan link -->
                                        @if ($permits->lampiran_tools)
                                            <a href="{{ asset('storage/' . $permits->lampiran_tools) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran Peralatan
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif

                                        <!-- Input untuk upload file -->
                                        <input type="file" name="lampiran_tools"
                                            class="mt-2 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white">
                                    </td>

                                </tr>
                                <tr class="border-b  border-black">
                                    <td class="font-semibold p-2 border-r border-black">Bukti Pemeriksaan Peralatan
                                    </td>
                                    <td
                                        class="flex justify-between items-center text-center p-2 text-blue-700 font-semibold">
                                        <!-- Jika ada file yang sudah diupload, tampilkan link -->
                                        @if ($permits->lampiran_pemeriksaan_tools)
                                            <a href="{{ asset('storage/' . $permits->lampiran_pemeriksaan_tools) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran Pemeriksaan Peralatan
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif

                                        <!-- Input untuk upload file -->
                                        <input type="file" name="lampiran_pemeriksaan_tools"
                                            class="mt-2 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white">
                                    </td>

                                </tr>
                                <tr class="border-b  border-black">
                                    <td class="font-semibold p-2 border-r border-black">Bukti Pemeriksaan Scaffholding
                                    </td>
                                    <td
                                        class="flex justify-between items-center text-center p-2 text-blue-700 font-semibold">
                                        <!-- Jika ada file yang sudah diupload, tampilkan link -->
                                        @if ($permits->lampiran_scaffholding)
                                            <a href="{{ asset('storage/' . $permits->lampiran_scaffholding) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran Pemeriksaan Scaffholding
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif

                                        <!-- Input untuk upload file -->
                                        <input type="file" name="lampiran_scaffholding"
                                            class="mt-2 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white">
                                    </td>

                                </tr>
                                <tr class="border-b  border-black">
                                    <td class="font-semibold p-2 border-r border-black">Lisensi SIO/SILO/SUKET</td>
                                    <td
                                        class=" flex justify-between items-center text-center p-2 text-blue-700 font-semibold">
                                        <!-- Jika ada file yang sudah diupload, tampilkan link -->
                                        @if ($permits->lampiran_lisence)
                                            <a href="{{ asset('storage/' . $permits->lampiran_lisence) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran SIO/SILO/SUKET
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif

                                        <!-- Input untuk upload file -->
                                        <input type="file" name="lampiran_lisence"
                                            class="mt-2 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white">
                                    </td>

                                </tr>
                                <tr class="border-b  border-black">
                                    <td class="font-semibold p-2 border-r border-black">Lifting Plan</td>
                                    <td
                                        class="flex justify-between items-center text-center p-2 text-blue-700 font-semibold">
                                        <!-- Jika ada file yang sudah diupload, tampilkan link -->
                                        @if ($permits->lampiran_lifting_plan)
                                            <a href="{{ asset('storage/' . $permits->lampiran_lifting_plan) }}"
                                                target="_blank" class="text-blue-500 underline">
                                                Lihat Lampiran Lifting Plan
                                            </a>
                                        @else
                                            <span class="text-gray-500">Belum ada lampiran</span>
                                        @endif

                                        <!-- Input untuk upload file -->
                                        <input type="file" name="lampiran_lifting_plan"
                                            class="mt-2 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class=" w-full flex justify-between mt-8">
                    <a href="/permitList">
                        <button class=" bg-gray-700 p-4 rounded-full text-white hover:bg-gray-500 flex"
                            type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6 me-2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                            </svg>
                            Kembali ke List Permit
                        </button>
                    </a>

                    <button
                        class="fixed bottom-6 right-6 bg-yellow-400 p-4 rounded-full text-white hover:bg-yellow-300 shadow-lg transition duration-300 ease-in-out flex items-center"
                        type="submit" id="save-button">
                        <span class="hidden md:inline me-2">Simpan Perubahan</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.5 3.75V16.5L12 14.25 7.5 16.5V3.75m9 0H18A2.25 2.25 0 0 1 20.25 6v12A2.25 2.25 0 0 1 18 20.25H6A2.25 2.25 0 0 1 3.75 18V6A2.25 2.25 0 0 1 6 3.75h1.5m9 0h-9" />
                        </svg>
                    </button>
                </div>


        </section>

    </form>
</body>

</html>
