<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Form E-Permit Bintang Toedjoe</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    @vite('resources/css/app.css')
    @vite('resources/css/multiForm.css')
    @vite('resources/js/multiForm.js')
    @vite('resources/js/kalkulasiDurasiPekerjaan.js')
    @vite('resources/js/otherTextForm.js')
    @vite('resources/js/lampiran.js')
    @vite('resources/js/apd.js')
    @vite('resources/js/mapsArea.js')
</head>

<body class=" bg-[url('/public/assets/background.jpg')] bg-center bg-cover ">

    <form id="multiStepForm" action="{{ route('permit.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- Step 1: Form 1 -->
        <div class="form-step active">
            <div class="flex items-center justify-center py-20">
                <div class="max-w-xl bg-white/90 border border-gray-200 rounded-lg shadow">
                    <img class="rounded-t-lg" src="{{ asset('assets/helmet.png') }}" alt="" />
                    <div class="p-5">
                        <a href="">
                            <h5 class="text-center mb-2 text-2xl font-bold tracking-tight text-gray-900">E-Permit to
                                Work PT
                                Bintang Toedjoe</h5>
                        </a>
                        <br><br>
                        <p class="text-justify mb-3 font-normal text-gray-700 ">Permit to Work/Ijin Kerja ini harus
                            diisi bagi
                            vendor/kontraktor yang akan melakukan pekerjaan di dalam area PT Bintang Toedjoe, Permit to
                            Work/Ijin Kerja dibuat pada pekerjaan singkat atau pekerjaan dengan durasi panjang hingga
                            berminggu-minggu. Untuk yang berdurasi panjang, permit harus dibuat setiap satu minggu
                            sekali dan
                            submit permit terbaru setiap hari Senin. Koordinasi harian dapat dilakukan jika terdapat
                            pekerjaan
                            yang berbahaya. Harap mengisi permit dengan benar sesuai dengan instruksi yang tersedia.</p>
                        <p class="text-justify mb-3 font-normal text-gray-700 ">Untuk membuat JSA (Job Safety Analysis),
                            list
                            peralatan dan lembar pemeriksaan peralatan dapat mengunduh pada link di bawah, kemudian
                            setelah
                            terisi dapat disimpan dengan format PDF kemudian diunggah di E-Permit ini. Terlampir juga
                            formulir-formulir yang dibutuhkan dalam pelaksanaan Pre Job Activity serta Execution dan
                            Evaluation
                            terhadap Contractor Safety Management System.</p>

                        <br>
                        <p class="font-normal text-gray-700 ">JSA</p>
                        <a href="https://bit.ly/b7jsa"
                            class="text-blue-600 hover:text-blue-300">https://bit.ly/b7jsa</a>
                        <br><br>
                        <p class="font-normal text-gray-700 ">List Peralatan dan Bahan</p>
                        <a href="https://bit.ly/LampiranAlatBahanB7"
                            class="text-blue-600 hover:text-blue-300">https://bit.ly/LampiranAlatBahanB7</a>
                        <br><br>
                        <p class="font-normal text-gray-700 ">Lembar Pemeriksaan Peralatan</p>
                        <a href="https://bit.ly/b7riksaalat"
                            class="text-blue-600 hover:text-blue-300">https://bit.ly/b7riksaalat</a>
                        <br><br>
                        <p class="font-normal text-gray-700 ">Checklist Pengecekan Scaffolding</p>
                        <a href="https://bit.ly/b7riksascaffolding"
                            class=" text-blue-600 hover:text-blue-300">https://bit.ly/b7riksascaffolding</a>
                        <br><br>
                        <p class="font-normal text-gray-700 ">Form Lifting Plan & Checklist</p>
                        <a href="https://bit.ly/b7liftingplan"
                            class=" text-blue-600 hover:text-blue-300">https://bit.ly/b7liftingplan</a>
                        <br><br>
                        <p class="font-normal text-gray-700 ">Template HSE Plan</p>
                        <a href="https://bit.ly/b7hseplan"
                            class=" text-blue-600 hover:text-blue-300">https://bit.ly/b7hseplan</a>
                        <br><br>
                        <p class="font-normal text-gray-700 ">HSE Performance Report</p>
                        <a href="https://bit.ly/b7hsereport"
                            class=" text-blue-600 hover:text-blue-300">https://bit.ly/b7hsereport</a>
                        <br><br>
                        <p class="font-normal text-gray-700 ">Inspeksi Kontraktor</p>
                        <a href="https://bit.ly/b7inspeksikontraktor"
                            class=" text-blue-600 hover:text-blue-300">https://bit.ly/b7inspeksikontraktor</a>
                        <br><br>
                        <p class="font-normal text-gray-700 ">Dokumentasi Sosialisasi, Induksi, Komunikasi K3LH
                            Kontraktor B7
                        </p>
                        <a href="https://bit.ly/b7komunikasikontraktor"
                            class=" text-blue-600 hover:text-blue-300">https://bit.ly/b7komunikasikontraktor</a>
                        <br><br><br>

                        <button type=" button"
                            class=" next inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Isi Form
                            <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2: Form 2 -->
        <div class="form-step hidden">
            <div class="flex items-center justify-center py-20">
                <div class="w-full max-w-2xl bg-white/90 p-8 rounded-lg shadow-md">
                    <h1 class="text-2xl font-bold text-center mb-6">E-Permit to Work PT Bintang Toedjoe</h1>
                    <br>
                    <div class=" bg-sky-600 rounded-lg">
                        <h1 class=" text-center p-2 ">Data Umum Pekerjaan</h1>
                    </div>
                    <br>
                    <div>
                        <label for="nama_kontraktor" class="block text-gray-700 font-semibold">Nama
                            Kontraktor</label>
                        <p class=" text-justify text-gray-500">Nama Perusahaan Kontraktor/Vendor yang bekerja di PT
                            Bintang
                            Toedjoe.</p>
                        <input type="text" id="nama_kontraktor" name="nama_kontraktor"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            value="{{ old('nama_kontraktor') }}" required>
                    </div>
                    <br>
                    <div>
                        <label for="nama_pemohon" class="block text-gray-700 font-semibold">Nama Pemohon</label>
                        <input type="text" id="nama_pemohon" name="nama_pemohon"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            value="{{ old('nama_pemohon') }}" required>
                    </div>
                    <br>
                    <div>
                        <label for="no_po" class="block text-gray-700 font-semibold">Nomor Purchase Order (Nomor PO)</label>
                        <input type="text" id="no_po" name="no_po"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            value="{{ old('no_po') }}" required>
                    </div>
                    <br>
                    <div>
                        <label for="esign" class="block text-gray-700 font-semibold">Sign Site Manager/HSE
                            Kontraktor</label>
                        <p class=" text-justify text-gray-500">Pilih E-signed, berarti anda telah melakukan tanda
                            tangan
                            digital.</p>
                        <input checked id="esign" name="esign" type="checkbox" value="E-Signed"
                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 "
                            onchange="handleCheckboxChange(this)">
                        <label for="esign"> E-Signed</label>
                    </div>
                    <br>
                    <div>
                        <label for="email_kontraktor" class="block text-gray-700 font-semibold">Alamat Email</label>
                        <p class=" text-justify text-gray-500">Alamat Email dari Kontraktor terhadap pekerjaan yang
                            akan
                            dilakukan.</p>
                        <input type="email" id="email_kontraktor" name="email_kontraktor"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            value="{{ old('email_kontraktor') }}" required>
                    </div>
                    <br>
                    <div>
                        <label for="nama_supervisor" class="block text-gray-700 font-semibold">Nama
                            Supervisor</label>
                        <p class=" text-justify text-gray-500">Nama Supervisor dari Kontraktor terhadap pekerjaan
                            yang akan
                            dilakukan.</p>
                        <input type="text" id="nama_supervisor" name="nama_supervisor"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            value="{{ old('nama_supervisor') }}" required>
                    </div>
                    <br>
                    <div>
                        <label for="nama_safetyOfficer" class="block text-gray-700 font-semibold">Nama Safety
                            Officer</label>
                        <p class=" text-justify text-gray-500">Nama Safety Officer dari Kontraktor terhadap
                            pekerjaan yang
                            akan dilakukan.</p>
                        <input type="text" id="nama_safetyOfficer" name="nama_safetyOfficer"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            value="{{ old('nama_safetyOfficer') }}" required>
                    </div>
                    <br>
                    <div>
                        <label for="aktivitas" class="block text-gray-700 font-semibold">Aktivitas</label>
                        <p class=" text-justify text-gray-500">Tulis jenis pekerjaan yang akan dilakukan. Jika
                            terdapat
                            beberapa aktivitas yang berbeda, dapat dibuat form terpisah dengan menggunakan form ini.
                        </p>
                        <input type="text" id="aktivitas" name="aktivitas"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            value="{{ old('aktivitas') }}" required>
                    </div>
                    <br>
                    <div>
                        <label for="lokasi_site" class="block text-gray-700 font-semibold">Lokasi Site</label>
                        <p class=" text-justify text-gray-500">Lokasi/site di mana akan melakukan pekerjaan.</p>
                        <select id="lokasi_site" name="lokasi_site"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 "
                            onchange=" updateLokasiSiteValue(this)" required>

                            <option value="">--Pilih Site--</option>
                            <option class="text-gray-700 font-semibold" value="Cikarang">Cikarang</option>
                            <option class="text-gray-700 font-semibold" value="Pulogadung">Pulogadung</option>
                        </select>
                    </div>
                    <div class="mt-4">
                        <label for="lantai" class="block text-gray-700 font-semibold">Lantai</label>
                        <select id="lantai" name="lantai"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            disabled>
                            <option value="">-- Pilih Lantai --</option>
                        </select>
                    </div>
                    
                    <div class="mt-4">
                        <label for="area" class="block text-gray-700 font-semibold">Area</label>
                        <select id="area" name="area"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            disabled required>
                            <option value="">-- Pilih Area --</option>
                        </select>
                    </div>
                    <br>
                    <div>
                        <label for="tanggal_pekerjaan" class="block text-gray-700 font-semibold">Tanggal
                            Pekerjaan Mulai</label>
                        <p class=" text-justify text-gray-500">Tanggal di mana pekerjaan akan dimulai.</p>
                        <input type="date" id="tanggal_pekerjaan_mulai" name="tanggal_pekerjaan_mulai"
                            class=" rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    <br>
                    <div>
                        <label for="tanggal_pekerjaan" class="block text-gray-700 font-semibold">Tanggal
                            Pekerjaan Selesai</label>
                        <p class=" text-justify text-gray-500">Tanggal di mana pekerjaan selesai.</p>
                        <input type="date" id="tanggal_pekerjaan_selesai" name="tanggal_pekerjaan_selesai"
                            class=" rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    <br>
                    <div>
                        <label for="durasi_pekerjaan" class="block text-gray-700 font-semibold">Durasi
                            Pekerjaan</label>
                        <p class=" text-justify text-gray-500">Durasi Pekerjaan yang akan dilakukan.</p>
                        <input type="number" id="durasi_pekerjaan" name="durasi_pekerjaan"
                            class=" border bg-gray-300 border-gray-200 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            value="{{ old('durasi_pekerjaan') }}" readonly required> Hari
                    </div>
                    <br>
                    <div>
                        <label for="tanggal_permohonan" class="block text-gray-700 font-semibold">Tanggal
                            Permohonan</label>
                        <p class=" text-justify text-gray-500">Diisi berdasarkan kapan form ini dibuat.</p>
                        <input type="date" id="tanggal_permohonan" name="tanggal_permohonan"
                            class=" rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    <br>
                    <div>
                        <label for="jumlah_pekerja" class="block text-gray-700 font-semibold">Jumlah
                            Pekerja</label>
                        <input type="number" id="jumlah_pekerja" name="jumlah_pekerja"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            value="{{ old('jumlah_pekerja') }}" min="0" required>
                    </div>

                    <br><br>

                    <div class="flex justify-between"> <button type="button"
                            class=" previous text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                            Previous </button> <button type="button"
                            class=" next text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:hover:bg-blue-500 dark:focus:ring-blue-800">
                            Next </button> </div>

                </div>
            </div>
        </div>

        <!-- Step 3: Form 3 -->
        <div class="form-step hidden">
            <div class="flex items-center justify-center min-h-screen py-20">
                <div class="w-full max-w-2xl bg-white/90 p-8 rounded-lg shadow-md">
                    <h1 class="text-2xl font-bold text-center mb-6">E-Permit to Work PT Bintang Toedjoe</h1>
                    <div class=" bg-sky-600 rounded-lg">
                        <h1 class=" text-center p-2 ">HSE Risk Analysis/Analisis Risiko HSE</h1>
                    </div>
                    <br><br>

                    <div>
                        <label for="jsa_validate" class="block text-gray-700 font-semibold pb-2">JSA validated and
                            suitable
                            for work/JSA divalidasi dan cocok untuk pekerjaan</label>
                        <select id="jsa_validate" name="jsa_validate"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-44 p-2.5 "
                            required>
                            <option value="Ya" selected>Ya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold pb-2 " for="lampiran_jsa">Lampiran Job Safety
                            Analysis</label>
                        <input id="lampiran_jsa" name="lampiran_jsa"
                            class="block w-fit text-sm text-gray-900 border border-gray-300 cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none"
                            type="file" accept=".pdf" required>
                    </div>

                    <script>
                        document.getElementById('lampiran_jsa').addEventListener('change', function () {
                            const file = this.files[0];
                            if (file && file.type !== 'application/pdf') {
                                alert('Hanya file PDF yang diperbolehkan!');
                                this.value = ''; // Reset input jika bukan PDF
                            }
                        });
                    </script>

                    <br>

                    <div>
                        <label for="work_safety_hazard" class="block text-gray-700 font-semibold pb-2">Work not
                            creating
                            safety hazards for its surroundings/Bekerja tidak menciptakan bahaya keamanan untuk
                            sekitarnya</label>
                        <select id="work_safety_hazard" name="work_safety_hazard"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-44 p-2.5 "
                            required>
                            <option disabled>Pilih</option>
                            <option value="Ya">Ya</option>
                            <option value="Tidak">Tidak</option>
                            <option selected value="N/A">N/A</option>
                        </select>
                    </div>

                    <div>
                        <label for="ensure_safe" class="block text-gray-700 font-semibold pb-2">Ensure Work place is
                            safe/Pastikan tempat kerja yang aman</label>
                        <select id="ensure_safe" name="ensure_safe"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-44 p-2.5 "
                            required>
                            <option disabled>Pilih</option>
                            <option value="Ya">Ya</option>
                            <option value="Tidak">Tidak</option>
                            <option selected value="N/A">N/A</option>
                        </select>
                    </div>

                    <div>
                        <label for="ensure_clean" class="block text-gray-700 font-semibold pb-2">Ensure Work place is
                            clean/Pastikan tempat kerja yang bersih</label>
                        <select id="ensure_clean" name="ensure_clean"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-44 p-2.5 "
                            required>
                            <option disabled>Pilih</option>
                            <option value="Ya">Ya</option>
                            <option value="Tidak">Tidak</option>
                            <option selected value="N/A">N/A</option>
                        </select>
                    </div>

                    <br>

                    <div>
                        <label for="msds_availibility" class="block text-gray-700 font-semibold pb-2">MSDS available
                            (if
                            applicable)/MSDS tersedia (jika terdapat bahan kimia)</label>
                        <select id="msds_availibility" name="msds_availibility"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-44 p-2.5"
                            required>
                            <option disabled>Pilih</option>
                            <option value="Ya">Ya</option>
                            <option value="Tidak">Tidak</option>
                            <option selected value="N/A">N/A</option>
                        </select>
                    </div>

                    <div id="lampiran_msds_wrapper" class="hidden">
                        <label class="block text-gray-700 font-semibold pb-2" for="lampiran_msds">Lampiran
                            MSDS</label>
                        <input id="lampiran_msds" name="lampiran_msds"
                            class="block w-fit text-sm text-gray-900 border border-gray-300 cursor-pointer bg-gray-50 focus:outline-none"
                            type="file" accept=".pdf">
                    </div>

                    <script>
                        document.getElementById('lampiran_msds').addEventListener('change', function () {
                            const file = this.files[0];
                            if (file && file.type !== 'application/pdf') {
                                alert('Hanya file PDF yang diperbolehkan!');
                                this.value = ''; // Reset input jika bukan PDF
                            }
                        });
                    </script>

                    <br>

                    <div>
                        <label for="tools_equipment" class="block text-gray-700 font-semibold pb-2">Tools and
                            Equipment
                            inspected/Peralatan dan Perlengkapan diperiksa</label>
                        <select id="tools_equipment" name="tools_equipment"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-44 p-2.5 "
                            required>
                            <option value="Ya" selected>Ya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold pb-2 " for="lampiran_tools">Lampiran Daftar
                            Peralatan</label>
                        <input id="lampiran_tools" name="lampiran_tools"
                            class="block w-fit text-sm text-gray-900 border border-gray-300 cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none"
                            type="file" accept=".pdf" required>
                    </div>                    

                    <script>
                        document.getElementById('lampiran_tools').addEventListener('change', function () {
                            const file = this.files[0];
                            if (file && file.type !== 'application/pdf') {
                                alert('Hanya file PDF yang diperbolehkan!');
                                this.value = ''; // Reset input jika bukan PDF
                            }
                        });
                    </script>

                    <div>
                        <label class="block text-gray-700 font-semibold pb-2 " for="lampiran_tools">Lampirkan Lembar
                            Bukti Pemeriksaan Peralatan</label>
                        <input id="lampiran_pemeriksaan_tools" name="lampiran_pemeriksaan_tools"
                            class="block w-fit text-sm text-gray-900 border border-gray-300 cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none"
                            type="file" accept=".pdf" required>
                    </div>

                    <script>
                        document.getElementById('lampiran_pemeriksaan_tools').addEventListener('change', function () {
                            const file = this.files[0];
                            if (file && file.type !== 'application/pdf') {
                                alert('Hanya file PDF yang diperbolehkan!');
                                this.value = ''; // Reset input jika bukan PDF
                            }
                        });
                    </script>

                    <br>

                    <div>
                        <label for="scaffholding_inspect" class="block text-gray-700 font-semibold pb-2">Scaffolding
                            Inspected/Perancah diinspeksi (jika menggunakan)</label>
                        <select id="scaffholding_inspect" name="scaffholding_inspect"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-44 p-2.5"
                            required>
                            <option disabled>Pilih</option>
                            <option value="Ya">Ya</option>
                            <option value="Tidak">Tidak</option>
                            <option selected value="N/A">N/A</option>
                        </select>
                    </div>

                    <div id="lampiran_scaffholding_wrapper" class="hidden">
                        <label class="block text-gray-700 font-semibold pb-2" for="lampiran_scaffholding">Lampiran
                            Scaffolding</label>
                        <input id="lampiran_scaffholding" name="lampiran_scaffholding"
                            class="block w-full text-sm text-gray-900 border border-gray-300 cursor-pointer bg-gray-50 focus:outline-none"
                            type="file" accept=".pdf">
                    </div>

                    <script>
                        document.getElementById('lampiran_scaffholding').addEventListener('change', function () {
                            const file = this.files[0];
                            if (file && file.type !== 'application/pdf') {
                                alert('Hanya file PDF yang diperbolehkan!');
                                this.value = ''; // Reset input jika bukan PDF
                            }
                        });
                    </script>

                    <br>

                    <div>
                        <label for="operating_lisence" class="block text-gray-700 font-semibold pb-2">Operating
                            licensed
                            available/Operasi berlisensi yang tersedia</label>
                        <select id="operating_lisence" name="operating_lisence"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-44 p-2.5"
                            required>
                            <option disabled>Pilih</option>
                            <option value="Ya">Ya</option>
                            <option value="Tidak">Tidak</option>
                            <option selected value="N/A">N/A</option>
                        </select>
                    </div>

                    <div id="lampiran_lisence_wrapper" class="hidden">
                        <label class="block text-gray-700 font-semibold pb-2" for="lampiran_lisence">Lampiran Lisensi
                            SIO/SILO/SUKET</label>
                        <input id="lampiran_lisence" name="lampiran_lisence"
                            class="block w-fit text-sm text-gray-900 border border-gray-300 cursor-pointer bg-gray-50 focus:outline-none"
                            type="file" accept=".pdf">
                    </div>

                    <script>
                        document.getElementById('lampiran_lisence').addEventListener('change', function () {
                            const file = this.files[0];
                            if (file && file.type !== 'application/pdf') {
                                alert('Hanya file PDF yang diperbolehkan!');
                                this.value = ''; // Reset input jika bukan PDF
                            }
                        });
                    </script>

                    <br><br>

                    <div class="flex justify-between"> <button type="button"
                            class=" previous text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                            Previous </button> <button type="button"
                            class=" next text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:hover:bg-blue-500 dark:focus:ring-blue-800">
                            Next </button> </div>
                </div>
            </div>
        </div>

        <!-- Step 4: Form 4 -->
        <div class=" form-step hidden">
            <div class="flex items-center justify-center min-h-screen">
                <div class="w-full max-w-2xl bg-white/90 p-8 rounded-lg shadow-md">
                    <h1 class="text-2xl font-bold text-center mb-6">E-Permit to Work PT Bintang Toedjoe</h1>
                    <br>
                    <div class=" bg-sky-600 rounded-lg">
                        <h1 class=" text-center p-2 ">APD yang Akan Digunakan</h1>
                    </div>
                    <br>
                    <p class=" text-justify text-gray-700">Jenis APD yang akan digunakan berdasarkan jenis pekerjaan.
                    </p>
                    <br>
                    <p class=" text-justify text-gray-700">Tentukan dan sediakan Alat Pelindung Diri sesuai dengan
                        pekerjaan
                        yang akan dilakukan, pastikan kelaikan dan kondisinya dalam keadaan baik.</p>
                    <br><br>
                    <div class="flex justify-between"> <button type="button"
                            class=" previous text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                            Previous </button> <button type="button"
                            class=" next text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:hover:bg-blue-500 dark:focus:ring-blue-800">
                            Next </button> </div>
                </div>

            </div>
        </div>


        <div class=" form-step hidden">
            <div class="flex items-center justify-center min-h-screen py-20">
                <div class="w-full max-w-2xl bg-white/90 p-8 rounded-lg shadow-md">
                    <h1 class="text-2xl font-bold text-center mb-6 ">E-Permit to Work PT Bintang Toedjoe</h1>
                    <br>
                    <p class="block text-gray-700 font-semibold pb-2 text-justify ">Cold Work Permit/Ijin Kerja
                        Dingin
                        <span class="ml-4">
                            <label class="mr-2"><input name="cold_work_permit_all" type="radio" value="Ya"
                                    id="coldPermitYes"> Ya</label>
                            <label><input name="cold_work_permit_all" type="radio" value="Tidak"
                                    id="coldPermitNo">
                                Tidak</label>
                        </span>
                    </p>
                    <table id="coldWorkTable" class="min-w-full bg-gray-200 ">
                        <thead>
                            <tr class=" bg-gray-400">
                                <th class="py-2"></th>
                                <th class="py-2">Ya</th>
                                <th class="py-2">Tidak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border px-4 py-2">Safety Shoes</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_shoes_cold" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_shoes_cold" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Helmet</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_helmet_cold" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_helmet_cold" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Vest (Rompi)</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_vest_cold" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_vest_cold" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Sarung Tangan Rajut</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="sarung_tangan_cold" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="sarung_tangan_cold" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Masker Kain</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="masker_kain_cold" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="masker_kain_cold" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Earmuff/Earplug</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="earmuff_earplug_cold" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="earmuff_earplug_cold" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">First Aid Kit</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="first_aid_kit_cold" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="first_aid_kit_cold" value="Tidak"  ></td>

                            </tr>
                        </tbody>
                    </table>

                    <br><br>

                    <p class="block text-gray-700 font-semibold pb-2 text-justify">Hot Work Permit/Ijin Kerja Panas
                        <span class="ml-4">
                            <label class="mr-2"><input name="hot_work_permit_all" type="radio" value="Ya"
                                    id="hotPermitYes"> Ya</label>
                            <label><input name="hot_work_permit_all" type="radio" value="Tidak" id="hotPermitNo">
                                Tidak</label>
                        </span>
                    </p>
                    <table id="hotWorkTable" class="min-w-full bg-gray-200 ">
                        <thead>
                            <tr class=" bg-gray-400">
                                <th class="py-2"></th>
                                <th class="py-2">Ya</th>
                                <th class="py-2">Tidak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border px-4 py-2">Safety Shoes</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_shoes_hot" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_shoes_hot" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Helmet</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_helmet_hot" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_helmet_hot" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Vest (Rompi)</td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="safety_vest_hot"
                                        value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="safety_vest_hot"
                                        value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Sarung Tangan Las/Kulit</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="sarung_tangan_las_hot" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="sarung_tangan_las_hot" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Face Shield</td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="face_shield_hot"
                                        value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="face_shield_hot"
                                        value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Welding Sleeve</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="welding_sleeve_hot" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="welding_sleeve_hot" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Apron/Wearpak</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="apron_wearpak_hot" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="apron_wearpak_hot" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Mask/Cartridge respirator</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="mask_cartridge_respirator_hot" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="mask_cartridge_respirator_hot" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Fire Extiguisher (APAR)</td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="apar_hot"
                                        value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="apar_hot"
                                        value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Earmuff/Earplug</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="earmuff_earplug_hot" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="earmuff_earplug_hot" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">First Aid Kit</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="first_aid_kit_hot" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="first_aid_kit_hot" value="Tidak"  ></td>

                            </tr>
                        </tbody>
                    </table>

                    <br><br>

                    <p class="block text-gray-700 font-semibold pb-2 text-justify">Working at Height/Ijin Bekerja
                        Ketinggian
                        <span class="ml-4">
                            <label class="mr-2"><input name="height_work_permit_all" type="radio" value="Ya"
                                    id="heightPermitYes"> Ya</label>
                            <label><input name="height_work_permit_all" type="radio" value="Tidak"
                                    id="heightPermitNo">
                                Tidak</label>
                        </span>
                    </p>
                    <table id="heightWorkTable" class="min-w-full bg-gray-200 ">
                        <thead>
                            <tr class=" bg-gray-400">
                                <th class="py-2"></th>
                                <th class="py-2">Ya</th>
                                <th class="py-2">Tidak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border px-4 py-2">Safety Shoes</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_shoes_height" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_shoes_height" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Helmet (Chin Strap)</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_helmet_chin_strap_height" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_helmet_chin_strap_height" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Vest (Rompi)</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_vest_height" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_vest_height" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Sarung Tangan Rajut</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="sarung_tangan_height" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="sarung_tangan_height" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Glasses/Goggles</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_glasses_height" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_glasses_height" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Masker Kain</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="masker_kain_height" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="masker_kain_height" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Full Body Harness</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="full_body_harness_height" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="full_body_harness_height" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Tangga</td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="tangga_height"
                                        value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="tangga_height"
                                        value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Scaffolding</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="scaffholding_height" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="scaffholding_height" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Life Line</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="life_line_height" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="life_line_height" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">First Aid Kit</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="first_aid_kit_height" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="first_aid_kit_height" value="Tidak"  ></td>

                            </tr>
                        </tbody>
                    </table>

                    <br><br>

                    <p class="block text-gray-700 font-semibold pb-2 text-justify">Lifting Work/Pekerjaan
                        Pengangkatan
                        <span class="ml-4">
                            <label class="mr-2"><input name="lifting_work_permit_all" type="radio"
                                    value="Ya" id="liftingPermitYes"> Ya</label>
                            <label><input name="lifting_work_permit_all" type="radio" value="Tidak"
                                    id="liftingPermitNo">
                                Tidak</label>
                        </span>
                    </p>
                    <table id="liftingWorkTable" class="min-w-full bg-gray-200 ">
                        <thead>
                            <tr class=" bg-gray-400">
                                <th class="py-2"></th>
                                <th class="py-2">Ya</th>
                                <th class="py-2">Tidak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border px-4 py-2">Safety Shoes</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_shoes_lifting" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_shoes_lifting" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Helmet</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_helmet_lifting" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_helmet_lifting" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Vest (Rompi)</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_vest_lifting" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_vest_lifting" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Sarung Tangan Rajut</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="sarung_tangan_lifting" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="sarung_tangan_lifting" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Masker Kain</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="masker_kain_lifting" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="masker_kain_lifting" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Line (Garis Keselamatan)</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_line_lifting" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_line_lifting" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Signal Flag</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="signal_flag_lifting" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="signal_flag_lifting" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">First Aid Kit</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="first_aid_kit_lifting" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="first_aid_kit_lifting" value="Tidak"  ></td>

                            </tr>
                        </tbody>
                    </table>

                    <br><br>

                    <div id="lampiranLiftingContainer">
                        <label class="block text-gray-700 font-semibold pb-2 " for="lampiran_lifting_plan">Lampiran
                            Lifting Plan</label>
                        <input id="lampiran_lifting_plan" name="lampiran_lifting_plan"
                            class="block w-full text-sm text-gray-900 border border-gray-300 cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none"
                            type="file" accept=".pdf">
                    </div>

                    <script>
                        document.getElementById('lampiran_lifting_plan').addEventListener('change', function () {
                            const file = this.files[0];
                            if (file && file.type !== 'application/pdf') {
                                alert('Hanya file PDF yang diperbolehkan!');
                                this.value = ''; // Reset input jika bukan PDF
                            }
                        });
                    </script>

                    <br><br>

                    <p class="block text-gray-700 font-semibold pb-2 text-justify">Confine Space/Ijin kerja Ruang
                        Terbatas
                        <span class="ml-4">
                            <label class="mr-2"><input name="confine_work_permit_all" type="radio"
                                    value="Ya" id="confinePermitYes"> Ya</label>
                            <label><input name="confine_work_permit_all" type="radio" value="Tidak"
                                    id="confinePermitNo">
                                Tidak</label>
                        </span>
                    </p>
                    <table id="confineSpaceTable" class="min-w-full bg-gray-200 ">
                        <thead>
                            <tr class=" bg-gray-400">
                                <th class="py-2"></th>
                                <th class="py-2">Ya</th>
                                <th class="py-2">Tidak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border px-4 py-2">Safety Shoes</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_shoes_confine" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_shoes_confine" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Helmet (Chin Strap)</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_helmet_chin_strap_confine" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_helmet_chin_strap_confine" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Safety Vest (Rompi)</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_vest_confine" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="safety_vest_confine" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Sarung Tangan Karet</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="sarung_tangan_karet_confine" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="sarung_tangan_karet_confine" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">SCBA</td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="scba"
                                        value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="scba"
                                        value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Full Body Harness</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="full_body_harness_confine" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="full_body_harness_confine" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Life Line</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="life_line_confine" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="life_line_confine" value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">Wearpak</td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="wearpak_confine"
                                        value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio" name="wearpak_confine"
                                        value="Tidak"  ></td>

                            </tr>
                            <tr>
                                <td class="border px-4 py-2">First Aid Kit</td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="first_aid_kit_confine" value="Ya"  ></td>
                                <td class="border px-4 py-2 text-center"><input type="radio"
                                        name="first_aid_kit_confine" value="Tidak"  ></td>

                            </tr>
                        </tbody>
                    </table>

                    <br>

                    <div class="flex justify-between"> <button type="button"
                            class=" previous text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                            Previous </button> <button type="button"
                            class=" next text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:hover:bg-blue-500 dark:focus:ring-blue-800">
                            Next </button> </div>
                </div>
            </div>
        </div>

        <div class=" form-step hidden ">
            <div class="flex items-center justify-center min-h-screen py-20">
                <div class="w-full max-w-2xl bg-white/90 p-8 rounded-lg shadow-md">
                    <h1 class="text-2xl font-bold text-center mb-6">E-Permit to Work PT Bintang Toedjoe</h1>
                    <p class=" text-center bg-amber-300">Data User PT Bintang Toedjoe</p>
                    <br>
                    <div class="mb-4">
                        <div class=" rounded-lg">
                            <label class="block text-gray-700 font-bold mb-2" for="supervisor_area">Supervisor
                                Pemilik
                                Pekerjaan PT
                                Bintang Toedjoe </label>
                            <p class="text-gray-600 mb-2">Nama Supervisor Pemilik Pekerjaan dari PT Bintang Toedjoe
                            </p>
                            <div class="bg-white p-4 rounded-lg grid grid-cols-1 gap-4 md:gap-3 ">
                                <div>
                                    <label for="supervisor_select" class="block mb-2 font-semibold">Pilih Supervisor /
                                        HSE</label>
                                    <select id="supervisor_select" name="supervisor_area"
                                        class="block w-full p-2 border rounded-lg">
                                        @foreach ($spvUsers as $user)
                                            <option value="{{ $user->nama_depan }} {{ $user->nama_belakang }}"
                                                data-email="{{ $user->email }}">
                                                {{ $user->nama_depan }} {{ $user->nama_belakang }}
                                                ({{ $user->jabatan ?? 'Supervisor Area' }})
                                            </option>
                                        @endforeach
                                        @foreach ($hseUsers as $user)
                                            <option value="{{ $user->nama_depan }} {{ $user->nama_belakang }}"
                                                data-email="{{ $user->email }}">
                                                {{ $user->nama_depan }} {{ $user->nama_belakang }}
                                                ({{ $user->jabatan ?? 'HSE' }})
                                            </option>
                                        @endforeach
                                        <option value="lainnya" data-email="">Yang Lain</option>
                                        <!-- Tambahkan opsi "Yang Lain" -->
                                    </select>
                                </div>

                                <!-- Input Nama & Email untuk "Yang Lain" -->
                                <input type="text" id="input_lainnya_supervisor"
                                    class="mt-2 p-2 border rounded hidden w-full"
                                    placeholder="Masukkan nama supervisor lain">
                                <input type="email" id="input_lainnya_email"
                                    class="mt-2 p-2 border rounded hidden w-full"
                                    placeholder="Masukkan email supervisor lain">
                            </div>

                            <div class="rounded-lg mt-4">
                                <label class="block text-gray-700 font-bold mb-2">Alamat Email Supervisor Pemilik
                                    Pekerjaan
                                    dari PT Bintang Toedjoe</label>
                                <input type="text" id="email_supervisor_area" name=" email_supervisor_area"
                                    class="w-full p-2 border rounded bg-gray-100" readonly>
                            </div>

                            <br><br>

                            <div class=" rounded-lg">
                                <label class="block text-gray-700 font-bold mb-2" for="manager_area">Manager Pemilik
                                    Pekerjaan
                                    PT Bintang Toedjoe</label>
                                <p class="text-gray-600 mb-2">Nama Manager Pemilik Pekerjaan dari PT Bintang Toedjoe
                                </p>
                                <!-- Dropdown Search Manager / HSE -->
                                <div class="bg-white p-4 rounded-lg grid grid-cols-1 gap-4 md:gap-3">
                                    <div>
                                        <label for="manager_select" class="block mb-2 font-semibold">Pilih Manager /
                                            HSE</label>
                                        <select id="manager_select" name="manager_area"
                                            class="block w-full p-2 border rounded-lg">
                                            @foreach ($mnjrUsers as $user)
                                                <option value="{{ $user->nama_depan }} {{ $user->nama_belakang }}"
                                                    data-email="{{ $user->email }}">
                                                    {{ $user->nama_depan }} {{ $user->nama_belakang }}
                                                    ({{ $user->jabatan ?? 'Manajer Area' }})
                                                </option>
                                            @endforeach
                                            @foreach ($hseUsers as $user)
                                                <option value="{{ $user->nama_depan }} {{ $user->nama_belakang }}"
                                                    data-email="{{ $user->email }}">
                                                    {{ $user->nama_depan }} {{ $user->nama_belakang }}
                                                    ({{ $user->jabatan ?? 'HSE' }})
                                                </option>
                                            @endforeach
                                            <option value="lainnya">Yang Lain</option>
                                        </select>
                                    </div>

                                    <!-- Input Manual Jika Yang Lain -->
                                    <input type="text" id="input_lainnya_manager"
                                        class="mt-2 p-2 border rounded hidden w-full"
                                        placeholder="Masukkan manager lain">
                                    <input type="email" id="input_lainnya_email_manager"
                                        class="mt-2 p-2 border rounded hidden w-full"
                                        placeholder="Masukkan email manager lain">
                                </div>
                                <!-- Email Manager Otomatis -->
                                <div class="rounded-lg mt-4">
                                    <label class="block text-gray-700 font-bold mb-2">Alamat Email Manager Pemilik
                                        Pekerjaan dari PT Bintang Toedjoe</label>
                                    <input type="text" id="email_manager_area" name="email_manager_area"
                                        class="w-full p-2 border rounded bg-gray-100" readonly>
                                </div>

                            </div>

                            <br><br>

                            <!-- Dropdown Search HSE -->
                            <div class="rounded-lg">
                                <label class="block text-gray-700 font-bold mb-2" for="hse_select">HSE PT Bintang
                                    Toedjoe</label>
                                <p class="text-gray-600 mb-2">Nama HSE PT Bintang Toedjoe</p>
                                <div class="bg-white space-y-2 p-4 rounded-lg">
                                    <select id="hse_select" name="hse"
                                        class="block w-full p-2 border rounded-lg">
                                        @foreach ($hseUsers as $user)
                                            <option value="{{ $user->nama_depan }} {{ $user->nama_belakang }}"
                                                data-email="{{ $user->email }}">
                                                {{ $user->nama_depan }} {{ $user->nama_belakang }}
                                                ({{ $user->jabatan ?? 'HSE' }})
                                            </option>
                                        @endforeach
                                        <option value="lainnya">Yang Lain</option>
                                    </select>
                                </div>

                                <!-- Input Manual Jika Pilih Yang Lain -->
                                <input type="text" id="input_lainnya_hse"
                                    class="mt-2 p-2 border rounded hidden w-full"
                                    placeholder="Masukkan nama HSE lain">
                                <input type="email" id="input_lainnya_email_hse"
                                    class="mt-2 p-2 border rounded hidden w-full"
                                    placeholder="Masukkan email HSE lain">
                            </div>

                            <!-- Email HSE Otomatis -->
                            <div class="rounded-lg mt-4">
                                <label class="block text-gray-700 font-bold mb-2">Alamat Email HSE PT Bintang
                                    Toedjoe</label>
                                <input type="text" id="email_hse" name="email_hse"
                                    class="w-full p-2 border rounded bg-gray-100" readonly>
                            </div>

                        </div>

                        <br><br>
                        <div class="flex justify-between"> <button type="button"
                                class=" previous text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                                Previous </button> <button type="button"
                                class=" next text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:hover:bg-blue-500 dark:focus:ring-blue-800">
                                Next </button> </div>
                    </div>

                </div>
            </div>
        </div>

        <div class=" form-step hidden">
            <div class="flex items-center justify-center min-h-screen py-20">
                <div class="w-full max-w-2xl bg-white/90 p-8 rounded-lg shadow-md">
                    <h1 class="text-2xl font-bold text-center mb-6">E-Permit to Work PT Bintang Toedjoe</h1>
                    <br>
                    <div class=" bg-sky-600 rounded-lg">
                        <h1 class=" text-center p-2 ">Terima Kasih!</h1>
                    </div>
                    <br>
                    <p class=" text-justify">Terima kasih telah mengisi formulir ini, semoga pekerjaan aman dan
                        dapat
                        dikendalikan.<br><br>

                        1) Yang berwenang mengeluarkan ijin adalah HSE PT Bintang Toedjoe; <br>
                        2) Dengan menandatangani formulir ini Pemohon memahami dan setuju bahwa Pemohon bertanggung
                        jawab
                        untuk
                        memastikan pekerjaan akan dilakukan dalam kondisi yang aman dan sesuai dengan file instruksi
                        kerja,
                        dan
                        standar keselamatan yang telah disepakati; <br>
                        3) Alat Pemadam kebakaran harus tersedia, semua bahan yang mudah terbakar harus dikendalikan
                        dengan
                        baik, kontraktor harus memeriksa area 2 jam setelah pekerjaan panas selesai; <br>
                        4) Hanya dapat ditandatangani oleh HSE PT Bintang Toedjoe; <br>
                        5) Risiko untuk dikelola sesuai dengan persyaratan dalam penilaian risiko; <br>
                        6) Bekerja pada hari Minggu dapat dilakukan setelah mendapat persetujuan dari HSE PT Bintang
                        Toedjoe.<br>
                        <br><br><br>
                        Quality System<br>
                        PT Bintang Toedjoe
                    </p>
                    <br><br>

                    <div class=" rounded-lg p-2">
                        <label for="email_respondent" class="block text-gray-700 font-semibold">Respondent's
                            Email
                            Address</label>
                        <input type="email" id="email_respondent" name="email_respondent"
                            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                            required>
                    </div>

                    <br><br>

                    <div class="flex justify-between"> <button type="button"
                            class=" previous text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                            Previous </button> <button type="submit"
                            class=" text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 shadow-lg shadow-green-500/50 dark:shadow-lg dark:shadow-green-800/80 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 w-full">
                            Submit </button> </div>
                </div>

            </div>
        </div>
    </form>

</body>

<x-footer />

<div id="null-alert-modal" tabindex="-1"
    class="hidden fixed inset-0 items-center justify-center z-50 bg-black bg-opacity-50">
    <div class="relative p-4 w-full max-w-md bg-white rounded-lg shadow dark:bg-gray-700">
        <div class="p-4 md:p-5 text-center">
            <svg class="mx-auto mb-4 text-red-500 w-12 h-12 dark:text-gray-200" aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-400">
                Anda belum mengisi semua form, silakan isi terlebih dahulu sebelum melakukan submit.
            </h3>
            <ul id="error-list" class="mt-4 text-left text-red-500 list-disc list-inside"></ul>
            <button id="close-modal" type="button"
                class="mt-4 py-2.5 px-5 text-sm font-medium text-white bg-red-500 rounded-lg hover:bg-red-600">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Loading -->
<div id="loadingSubmitModal" tabindex="-1" aria-hidden="true"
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
                Memproses permintaan anda, Harap Tunggu...</p>
        </div>
    </div>
</div>

<div id="successSubmitModal" tabindex="-1" aria-hidden="true"
    class="hidden fixed top-0 left-0 right-0 bottom-0 z-50 justify-center items-center w-full h-full bg-gray-500 bg-opacity-50">
    <div class="relative p-4 w-full max-w-md h-auto bg-white rounded-lg shadow-lg">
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
                Form berhasil disubmit!</p>
        </div>
    </div>
</div>

<div id="error-modal" class="modal fixed inset-0 hidden items-center justify-center z-50 bg-black bg-opacity-50">
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h3 class="text-lg font-bold mb-4">Error</h3>
        <p id="error-message" class="mb-4"></p>
        <button id="close-error-modal" class="px-4 py-2 bg-red-500 text-white rounded">Tutup</button>
    </div>
</div>

</html>
