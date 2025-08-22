<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <!-- Flowbite -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <title>Work Map CKR Lantai 1</title>
    @vite('resources/js/map.js')
    <style>
        .map-container {
            position: relative;
            display: inline-block;
            min-height: 300px;
            min-width: 400px;
        }

        .loading-message {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: red;
            font-weight: bold;
            background: rgba(255, 255, 255, 0.8);
            padding: 10px;
            border-radius: 5px;
        }

        .active-area {
            fill: rgba(255, 0, 0, 0.5);
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0% {
                fill-opacity: 0.3;
            }

            50% {
                fill-opacity: 0.8;
            }

            100% {
                fill-opacity: 0.3;
            }
        }
    </style>
</head>

<body>

    <div>
        <x-header />
    </div>

    <div class=" flex font-extrabold justify-between px-4 bg-gray-400 py-4 text-2xl mt-20">
        <div>
            Cikarang
        </div>
        <div class="flex">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6 my-auto me-3">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
            </svg>
            Lantai 1
        </div>
    </div>

    <div class="map-container">
        <div class="loading-message">Loading map and active areas...</div>

        <!-- Peta Lantai -->
        <img id="floorMap" src="{{ asset('assets/lantai_1_cikarang.jpg') }}" alt="Peta Lantai 1" usemap="#image-map"
            style="max-width: 100%;" onload="initMap()" onerror="handleImageError()">

        <!-- SVG overlay for active areas -->
        <svg id="mapOverlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
            <!-- Polygons will be added here -->
        </svg>

        <map name="image-map">
            <area target="" alt="toilet_non_karyawan_lt_1_ckr" title="toilet_non_karyawan_lt_1_ckr" href="" coords="768,211,885,211,885,280,768,280" shape="poly">
            <area target="" alt="ruang_ganti_gudang_non_karyawan_lt_1_ckr" title="ruang_ganti_gudang_non_karyawan_lt_1_ckr" href="" coords="773,286,848,286,848,408,768,408" shape="poly">
            <area target="" alt="ruang_antara_barang_1_lt_1_ckr" title="ruang_antara_barang_1_lt_1_ckr" href="" coords="763,470,846,470,842,408,767,408" shape="poly">
            <area target="" alt="ruang_ganti_gudang_karyawan_1_lt_1_ckr" title="ruang_ganti_gudang_karyawan_1_lt_1_ckr" href="" coords="763,472,929,472,929,599,767,599" shape="poly">
            <area target="" alt="ruang_ganti_gudang_karyawan_2_lt_1_ckr" title="ruang_ganti_gudang_karyawan_2_lt_1_ckr" href="" coords="929,471,934,655,1043,660,1039,471" shape="poly">
            <area target="" alt="ruang_antara_barang_2_lt_1_ckr" title="ruang_antara_barang_2_lt_1_ckr" href="" coords="1043,476,1144,476,1148,598,1043,598" shape="poly">
            <area target="" alt="ruang_dokumen_produksi_lt_1_ckr" title="ruang_dokumen_produksi_lt_1_ckr" href="" coords="1144,395,1301,395,1301,474,1144,470" shape="poly">
            <area target="" alt="koridor_p1.2_lt_1_ckr" title="koridor_p1.2_lt_1_ckr" href="" coords="1144,474,1590,474,1590,597,1144,597" shape="poly">
            <area target="" alt="ruang_minum_produksi_lt_1_ckr" title="ruang_minum_produksi_lt_1_ckr" href="" coords="1301,396,1411,396,1411,475,1301,475" shape="poly">
            <area target="" alt="gudang_alat_produksi_lt_1_ckr" title="gudang_alat_produksi_lt_1_ckr" href="" coords="1406,396,1595,396,1590,475,1406,475" shape="poly">
            <area target="" alt="panel_kontrol_kemas_sekunder_lt_1_ckr" title="panel_kontrol_kemas_sekunder_lt_1_ckr" href="" coords="1590,471,1779,471,1774,283,1590,283" shape="poly">
            <area target="" alt="buffer_alum_foil_lt_1_ckr" title="buffer_alum_foil_lt_1_ckr" href="" coords="1774,283,1958,283,1958,471,1774,471" shape="poly">
            <area target="" alt="buffer_pm/s_lt_1_ckr" title="buffer_pm/s_lt_1_ckr" href="" coords="1958,282,2146,282,2146,475,1958,475" shape="poly">
            <area target="" alt="forklift_station_lt_1_ckr" title="forklift_station_lt_1_ckr" href="" coords="2142,284,2510,284,2510,472,2146,472" shape="poly">
            <area target="" alt="area_produksi_lt_1_ckr" title="area_produksi_lt_1_ckr" href="" coords="2514,475,3521,475,3521,409,3806,418,3806,256,2510,260" shape="poly">
            <area target="" alt="jalur_agv_lt_1_ckr" title="jalur_agv_lt_1_ckr" href="" coords="3797,2816,3985,2820,3990,214,3806,214" shape="poly">
            <area target="" alt="toilet_produksi_lt_1_ckr" title="toilet_produksi_lt_1_ckr" href="" coords="3521,412,3802,412,3802,473,3521,473" shape="poly">
            <area target="" alt="ruang_manager_poduksi_class_f_lt_1_ckr" title="ruang_manager_poduksi_class_f_lt_1_ckr" href="" coords="1406,598,1406,694,1590,698,1590,602" shape="poly">
            <area target="" alt="ruang_administrasi_kemas_sekunder_lt_1_ckr" title="ruang_administrasi_kemas_sekunder_lt_1_ckr" href="" coords="1402,695,1590,695,1590,1023,1406,1023" shape="poly">
            <area target="" alt="ruang_maintenance_lt_1_ckr" title="ruang_maintenance_lt_1_ckr" href="" coords="1223,840,1411,840,1406,599,1223,599" shape="poly">
            <area target="" alt="ruang_kalibrasi_lt_1_ckr" title="ruang_kalibrasi_lt_1_ckr" href="" coords="1039,839,1218,839,1223,598,1043,603" shape="poly">
            <area target="" alt="ruang_evaluasi_batch_record_lt_1_ckr" title="ruang_evaluasi_batch_record_lt_1_ckr" href="" coords="1034,1207,1034,844,1406,844,1402,1023,1223,1019,1223,1203" shape="poly">
            <area target="" alt="ruang_training_produksi_lt_1_ckr" title="ruang_training_produksi_lt_1_ckr" href="" coords="850,663,1034,659,1039,1211,850,1206" shape="poly">
            <area target="" alt="ruang_penyimpanan_batch_record_lt_1_ckr" title="ruang_penyimpanan_batch_record_lt_1_ckr" href="" coords="1223,1209,1223,1025,1590,1025,1595,1213" shape="poly">
            <area target="" alt="area_pengemasan_sekunder_serbuk_oral_effervescent_lt_1_ckr" title="area_pengemasan_sekunder_serbuk_oral_effervescent_lt_1_ckr" href="" coords="1595,1354,1590,478,3793,478,3793,1205,3710,1205,3710,1349" shape="poly">
            <area target="" alt="ruang_ganti_black_non_karyawan_lt_1_ckr" title="ruang_ganti_black_non_karyawan_lt_1_ckr" href="" coords="850,1520,955,1520,951,1354,1590,1349,1590,1209,850,1209" shape="poly">
            <area target="" alt="ruang_sampah_produksi_lt_1_ckr" title="ruang_sampah_produksi_lt_1_ckr" href="" coords="3981,1019,4126,1019,4126,1396,3977,1396" shape="poly">
            <area target="" alt="ruang_stag_sampah_pack_lt_1_ckr" title="ruang_stag_sampah_pack_lt_1_ckr" href="" coords="3714,1207,3797,1207,3802,1352,3714,1352" shape="poly">
            <area target="" alt="ruang_sampah_alumunium_foil_lt_1_ckr" title="ruang_sampah_alumunium_foil_lt_1_ckr" href="" coords="3714,1358,3797,1358,3793,1586,3710,1586" shape="poly">
            <area target="" alt="ruang_ipc_lt_1_ckr" title="ruang_ipc_lt_1_ckr" href="" coords="3600,1359,3710,1355,3710,1582,3600,1582" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_15_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_15_lt_1_ckr" href="" coords="3412,1352,3600,1356,3600,1584,3416,1580" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_16_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_16_lt_1_ckr" href="" coords="3232,1359,3412,1359,3416,1582,3232,1582" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_17_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_17_lt_1_ckr" href="" coords="3048,1355,3228,1355,3232,1588,3048,1583" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_18_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_18_lt_1_ckr" href="" coords="2865,1355,3044,1355,3048,1588,2865,1588" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_14_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_14_lt_1_ckr" href="" coords="3442,1684,3621,1684,3621,1912,3442,1908" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_13_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_13_lt_1_ckr" href="" coords="3258,1681,3442,1681,3446,1914,3258,1914" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_12_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_12_lt_1_ckr" href="" coords="3074,1912,3074,1680,3258,1680,3262,1912" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_11_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_11_lt_1_ckr" href="" coords="2890,1911,2890,1683,3074,1683,3074,1911" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_10_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_10_lt_1_ckr" href="" coords="2706,1912,2706,1679,2890,1679,2894,1916" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_9_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_9_lt_1_ckr" href="" coords="2523,1912,2523,1684,2702,1680,2707,1912" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_8_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_8_lt_1_ckr" href="" coords="2326,1680,2523,1680,2519,1913,2326,1913" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_7_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_7_lt_1_ckr" href="" coords="2155,1677,2326,1677,2322,1914,2155,1914" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_6_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_6_lt_1_ckr" href="" coords="1971,1910,2155,1914,2151,1682,1971,1678" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_5_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_5_lt_1_ckr" href="" coords="1787,1914,1787,1681,1971,1681,1971,1909" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_4_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_4_lt_1_ckr" href="" coords="1603,1909,1787,1914,1787,1686,1603,1681" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_3_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_3_lt_1_ckr" href="" coords="1420,1682,1603,1682,1608,1910,1420,1914" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_2_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_2_lt_1_ckr" href="" coords="1236,1912,1420,1912,1415,1684,1236,1684" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_effervescent_1_lt_1_ckr" title="ruang_filling_serbuk_oral_effervescent_1_lt_1_ckr" href="" coords="1047,1679,1236,1679,1240,1911,1047,1911" shape="poly">
            <area target="" alt="rab_filling_lt_1_ckr" title="rab_filling_lt_1_ckr" href="" coords="951,1684,1047,1684,1052,1912,951,1912" shape="poly">
            <area target="" alt="ruangan_supervisor_lt_1_ckr" title="ruangan_supervisor_lt_1_ckr" href="" coords="3622,1683,3710,1683,3705,1911,3622,1911" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_1_lt_1_ckr" title="ruang_filling_serbuk_oral_1_lt_1_ckr" href="" coords="2681,1355,2865,1354,2865,1583,2681,1583" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_2_lt_1_ckr" title="ruang_filling_serbuk_oral_2_lt_1_ckr" href="" coords="2497,1354,2681,1354,2676,1581,2497,1586" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_3_lt_1_ckr" title="ruang_filling_serbuk_oral_3_lt_1_ckr" href="" coords="2326,1357,2497,1357,2501,1585,2326,1585" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_4_lt_1_ckr" title="ruang_filling_serbuk_oral_4_lt_1_ckr" href="" coords="2129,1355,2322,1355,2322,1587,2129,1591" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_5_lt_1_ckr" title="ruang_filling_serbuk_oral_5_lt_1_ckr" href="" coords="1945,1354,2129,1358,2129,1586,1945,1586" shape="poly">
            <area target="" alt="ruang_filling_serbuk_oral_6_lt_1_ckr" title="ruang_filling_serbuk_oral_6_lt_1_ckr" href="" coords="1765,1583,1945,1588,1949,1355,1765,1355" shape="poly">
            <area target="" alt="rab_foil_lt_1_ckr" title="rab_foil_lt_1_ckr" href="" coords="1656,1529,1656,1358,1765,1358,1761,1525" shape="poly">
            <area target="" alt="ruang_staging_alumunium_foil_lt_1_ckr" title="ruang_staging_alumunium_foil_lt_1_ckr" href="" coords="1433,1359,1652,1359,1652,1530,1765,1530,1765,1587,1433,1587" shape="poly">
            <area target="" alt="ruang_simpan_alat_bersih_lt_1_ckr" title="ruang_simpan_alat_bersih_lt_1_ckr" href="" coords="1301,1355,1428,1355,1428,1583,1306,1583" shape="poly">
            <area target="" alt="ruang_cuci_alat_filling_lt_1_ckr" title="ruang_cuci_alat_filling_lt_1_ckr" href="" coords="1223,1586,1301,1586,1297,1354,1218,1354" shape="poly">
            <area target="" alt="koridor_filling_lt_1_ckr" title="koridor_filling_lt_1_ckr" href="" coords="951,1588,951,1676,3705,1676,3705,1702,3788,1698,3793,1588" shape="poly">
            <area target="" alt="tangga_class_e_dsb_lt_1_ckr" title="tangga_class_e_dsb_lt_1_ckr" href="" coords="955,1355,1218,1355,1218,1583,951,1583" shape="poly">
            <area target="" alt="area_pengemasan_sekunder_serbuk_oral_effervescent_lt_1_ckr" title="area_pengemasan_sekunder_serbuk_oral_effervescent_lt_1_ckr" href="" coords="846,1520,951,1525,951,1914,3705,1914,3710,2085,3793,2085,3793,2821,850,2817" shape="poly">
            <area target="" alt="ruang_stag_sampah_pack_lt_1_ckr" title="ruang_stag_sampah_pack_lt_1_ckr" href="" coords="3710,2082,3793,2082,3797,1915,3710,1915" shape="poly">
            <area target="" alt="buffer_pm/s_lt_1_ckr" title="buffer_pm/s_lt_1_ckr" href="" coords="2142,3003,2142,2827,2326,2823,2326,3007" shape="poly">
            <area target="" alt="parkir_forklift_battery_charger_lt_1_ckr" title="parkir_forklift_battery_charger_lt_1_ckr" href="" coords="1779,2830,2138,2830,2142,3001,1779,3005" shape="poly">
            <area target="" alt="buffer_pm/s_lt_1_ckr" title="buffer_pm/s_lt_1_ckr" href="" coords="1590,3004,1774,3004,1774,2825,1595,2825" shape="poly">
            <area target="" alt="ruang_administrasi_kemas_sekunder_lt_1_ckr" title="ruang_administrasi_kemas_sekunder_lt_1_ckr" href="" coords="1406,2824,1590,2824,1590,2999,1406,3003" shape="poly">
            <area target="" alt="panel_kontrol_kemas_sekunder" title="panel_kontrol_kemas_sekunder" href="" coords="1253,3003,1253,2824,1406,2824,1406,3003" shape="poly">
            <area target="" alt="ruang_ganti_gudang_lt_1_ckr" title="ruang_ganti_gudang_lt_1_ckr" href="" coords="1161,2824,1253,2824,1249,3003,925,2999,925,2828" shape="poly">
            <area target="" alt="toilet_produksi_lt_1_ckr" title="toilet_produksi_lt_1_ckr" href="" coords="3517,2826,3517,2887,3806,2891,3802,2826" shape="poly">
            <area target="" alt="tangga_gudang_lt_1_ckr" title="tangga_gudang_lt_1_ckr" href="" coords="1034,290,1223,290,1223,391,1043,391" shape="poly">
            <area target="" alt="lift_lt_1_ckr" title="lift_lt_1_ckr" href="" coords="1223,286,1590,286,1590,391,1223,391" shape="poly">
            <area target="" alt="tangga_produksi_filling_lt_1_ckr" title="tangga_produksi_filling_lt_1_ckr" href="" coords="3714,1701,3797,1706,3797,1907,3705,1903" shape="poly">
        </map>
    </div>

    <!-- Button floating -->
    <button id="btn-floating"
        class="fixed bottom-5 right-5 bg-gray-900 text-white p-5 rounded-full shadow-lg hover:bg-gray-600 transition">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>

    <!-- Menu dropdown -->
    <div id="menu-dropdown" class="fixed bottom-24 right-5 hidden">
        <div class="dropdown-menu w-48 bg-gray-200 rounded-xl">
            <ul class="space-y-1">
                <li>
                    <a href="Lantai1" class="block py-2 px-4 hover:bg-gray-100">Lantai 1</a>
                </li>
                <li>
                    <a href="Lantai2" class="block py-2 px-4 hover:bg-gray-100">Lantai 2</a>
                </li>
                <li>
                    <a href="Lantai3" class="block py-2 px-4 hover:bg-gray-100"> Lantai 3</a>
                </li>
                <li>
                    <a href="Lantai4" class="block py-2 px-4 hover:bg-gray-100"> Lantai 4</a>
                </li>
                <li>
                    <a href="Outdoor" class="block py-2 px-4 hover:bg-gray-100"> Outdoor</a>
                </li>
                <li>
                    <a href="/welcome" class=" block py-2 px-4 hover:bg-gray-100">Back to Main Page</a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Button floating -->
    <div class="fixed bottom-5 left-5 flex gap-3">

        <!-- Button 2 -->
        <a href="/welcome">
            <button id="btn-floating-home"
                class="bg-gray-500 text-white p-5 rounded-full shadow-lg hover:bg-gray-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
            </button>
        </a>
        <!-- Button 1 -->
        <button id="btn-floating-site"
            class="bg-green-500 text-white p-5 rounded-full shadow-lg hover:bg-green-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
        </button>


    </div>

    <!-- Menu dropdown -->
    <div id="menu-dropdown-site" class="fixed bottom-24 left-5 hidden">
        <div class="dropdown-menu-site w-48 bg-gray-200 rounded-xl">
            <ul class="space-y-1">
                <li>
                    <a href="/maps/Cikarang/Lantai1" class="block py-2 px-4 hover:bg-gray-100">Cikarang</a>
                </li>
                <li>
                    <a href="/maps/Pulogadung/Lantai1" class="block py-2 px-4 hover:bg-gray-100">Pulogadung</a>
                </li>
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Tambahkan event listener pada button floating
        document.getElementById('btn-floating').addEventListener('click', function() {
            // Toggle menu dropdown
            var menuDropdown = document.getElementById('menu-dropdown');
            menuDropdown.classList.toggle('hidden');
        });

        document.getElementById('btn-floating-site').addEventListener('click', function() {
            // Toggle menu dropdown
            var menuDropdown = document.getElementById('menu-dropdown-site');
            menuDropdown.classList.toggle('hidden');
        });

    </script>

</body>

</html>
