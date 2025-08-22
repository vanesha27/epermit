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
    <title>Work Map PLG Lantai 1</title>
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
            Pulogadung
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
        <img id="floorMap" src="{{ asset('assets/lantai_1.jpg') }}" alt="Peta Lantai 1" usemap="#image-map"
            style="max-width: 100%;" onload="initMap()" onerror="handleImageError()">

        <!-- SVG overlay for active areas -->
        <svg id="mapOverlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
            <!-- Polygons will be added here -->
        </svg>

        <map name="image-map">
            <area target="" alt="gudang_lt_1_pg" title="gudang_lt_1_pg" href=""
                coords="146,126,189,124,191,207,146,209" shape="poly">
            <area target="" alt="packaging1_lt_1_pg" title="packaging1_lt_1_pg" href=""
                coords="193,127,401,125,401,514,147,516,149,211,191,210" shape="poly">
            <area target="" alt="staging_lp_lt_1_pg" title="staging_lp_lt_1_pg" href=""
                coords="174,552,400,552,400,752,166,757,165,635,177,631" shape="poly">
            <area target="" alt="packaging2_lt_1_pg" title="packaging2_lt_1_pg" href=""
                coords="522,123,708,122,862,123,965,122,1105,123,1221,123,1308,126,1309,170,1331,191,1346,190,1349,244,1346,290,1255,294,1140,297,1136,267,1049,266,1046,294,840,294,714,297,604,292,522,297"
                shape="poly">
            <area target="" alt="staging_lw_lt_1_pg" title="staging_lw_lt_1_pg" href=""
                coords="143,893,400,895,401,1062,143,1064" shape="poly">
            <area target="" alt="gudang_obat_jadi_lt_1_pg" title="gudang_obat_jadi_lt_1_pg" href=""
                coords="401,636,572,637,575,895,659,899,660,975,739,981,741,1061,401,1062" shape="poly">
            <area target="" alt="gudang_bahan_baku_1_lt_1_pg" title="gudang_bahan_baku_1_lt_1_pg" href=""
                coords="575,639,826,640,827,975,662,972,657,891,575,891" shape="poly">
            <area target="" alt="gudang_bahan_kemas_1_lt_1_pg" title="gudang_bahan_kemas_1_lt_1_pg" href=""
                coords="827,639,1171,638,1171,720,1255,724,1253,974,832,979" shape="poly">
            <area target="" alt="gudang_bahan_baku_2_lt_1_pg" title="gudang_bahan_baku_2_lt_1_pg" href=""
                coords="657,1067,827,1062,829,1191,660,1194" shape="poly">
            <area target="" alt="gudang_bahan_kemas_2_lt_1_pg" title="gudang_bahan_kemas_2_lt_1_pg" href=""
                coords="914,1064,1083,1064,1083,1192,914,1195" shape="poly">
            <area target="" alt="ruang_sampling_lt_1_pg" title="ruang_sampling_lt_1_pg" href=""
                coords="916,1000,999,1000,999,1062,913,1062" shape="poly">
            <area target="" alt="office_imc_lt_1_pg" title="office_imc_lt_1_pg" href=""
                coords="1173,1067,1257,1067,1255,1129,1171,1130" shape="poly">
            <area target="" alt="office_omc_lt_1_pg" title="office_omc_lt_1_pg" href=""
                coords="400,1066,457,1068,456,1120,434,1122,432,1144,398,1144" shape="poly">
            <area target="" alt="gudang_bahan_baku_ac_3_lt_1_pg" title="gudang_bahan_baku_ac_3_lt_1_pg"
                href="" coords="1173,639,1404,640,1404,724,1348,724,1348,806,1258,809,1257,724,1168,723"
                shape="poly">
            <area target="" alt="tps_b3_lt_1_pg" title="tps_b3_lt_1_pg" href=""
                coords="1405,518,1526,520,1436,724,1407,724" shape="poly">
            <area target="" alt="tps_non_b3_lt_1_pg" title="tps_non_b3_lt_1_pg" href=""
                coords="1490,365,1593,364,1548,469,1492,468" shape="poly">
            <area target="" alt="staging_ll_lt_1_pg" title="staging_ll_lt_1_pg" href=""
                coords="460,596,533,595,535,553,702,553,700,635,459,635" shape="poly">
            <area target="" alt="gudang_bahan_baku_ac_2_lt_1_pg" title="gudang_bahan_baku_ac_2_lt_1_pg"
                href="" coords="702,554,827,554,829,635,700,638" shape="poly">
            <area target="" alt="gudang_bahan_baku_ac_1_lt_1_pg" title="gudang_bahan_baku_ac_1_lt_1_pg"
                href="" coords="871,554,956,554,956,638,872,638" shape="poly">
            <area target="" alt="gudang_bahan_baku_ac_4_lt_1_pg" title="gudang_bahan_baku_ac_4_lt_1_pg"
                href="" coords="956,553,1085,553,1086,638,958,638" shape="poly">
            <area target="" alt="ruang_manager_warehouse_lt_1_pg" title="ruang_manager_warehouse_lt_1_pg"
                href="" coords="1133,554,1170,553,1171,638,1130,638" shape="poly">
            <area target="" alt="ruang_office_2_lt_1_pg" title="ruang_office_2_lt_1_pg" href=""
                coords="1348,299,1393,299,1391,183,1353,155" shape="poly">
            <area target="" alt="mushola_lt_1_pg" title="mushola_lt_1_pg" href=""
                coords="1171,551,1255,551,1255,636,1171,636" shape="poly">
            <area target="" alt="toilet_lt_1_pg" title="toilet_lt_1_pg" href=""
                coords="1257,552,1349,552,1348,516,1402,518,1402,637,1255,637" shape="poly">
            <area target="" alt="locker_buffer_lt_1_pg" title="locker_buffer_lt_1_pg" href=""
                coords="1396,188,1456,233,1456,361,1489,367,1492,480,1349,480,1349,365,1349,305,1394,302"
                shape="poly">
            <area target="" alt="filling_solid_1_lt_1_pg" title="filling_solid_1_lt_1_pg" href=""
                coords="401,125,487,126,485,182,401,182" shape="poly">
            <area target="" alt="staging_foil_2_lt_1_pg" title="staging_foil_2_lt_1_pg" href=""
                coords="403,184,487,185,488,266,401,266" shape="poly">
            <area target="" alt="filling_solid_2_lt_1_pg" title="filling_solid_2_lt_1_pg" href=""
                coords="401,268,487,268,487,323,401,324" shape="poly">
            <area target="" alt="filling_solid_3_lt_1_pg" title="filling_solid_3_lt_1_pg" href=""
                coords="405,325,487,326,487,381,401,381" shape="poly">
            <area target="" alt="staging_foil_3_lt_1_pg" title="staging_foil_3_lt_1_pg" href=""
                coords="405,383,485,382,487,450,403,450" shape="poly">
            <area target="" alt="filling_solid_4_lt_1_pg" title="filling_solid_4_lt_1_pg" href=""
                coords="403,450,485,452,487,516,401,516" shape="poly">
            <area target="" alt="koridor_class_f_lt_1_pg" title="koridor_class_f_lt_1_pg" href=""
                coords="144,547,143,516,1322,517,1322,296,1351,294,1349,550" shape="poly">
            <area target="" alt="filling_liquid_4_lt_1_pg" title="filling_liquid_4_lt_1_pg" href=""
                coords="1139,299,1305,299,1301,378,1136,381" shape="poly">
            <area target="" alt="filling_liquid_3_lt_1_pg" title="filling_liquid_3_lt_1_pg" href=""
                coords="922,297,1047,294,1049,365,1032,381,920,381" shape="poly">
            <area target="" alt="filling_liquid_2_lt_1_pg" title="filling_liquid_2_lt_1_pg" href=""
                coords="812,297,920,295,920,377,814,379" shape="poly">
            <area target="" alt="filling_liquid_1_lt_1_pg" title="filling_liquid_1_lt_1_pg" href=""
                coords="659,297,814,295,812,380,659,379" shape="poly">
            <area target="" alt="filling_liquid_12_lt_1_pg" title="filling_liquid_12_lt_1_pg" href=""
                coords="589,298,657,297,659,382,590,382" shape="poly">
            <area target="" alt="staging_filling_2_lt_1_pg" title="staging_filling_2_lt_1_pg" href=""
                coords="524,299,589,299,589,379,536,383,522,365" shape="poly">
            <area target="" alt="ruang_office_1_lt_1_pg" title="ruang_office_1_lt_1_pg" href=""
                coords="524,416,656,414,656,468,570,464,570,513,522,515" shape="poly">
            <area target="" alt="ruang_meeting_lt_1_pg" title="ruang_meeting_lt_1_pg" href=""
                coords="573,470,660,469,662,514,570,514" shape="poly">
            <area target="" alt="staging_foil_1_lt_1_pg" title="staging_foil_1_lt_1_pg" href=""
                coords="1257,383,1318,383,1318,516,1227,516,1227,416,1257,416" shape="poly">
            <area target="" alt="staging_lt_1_pg" title="staging_lt_1_pg" href=""
                coords="1173,420,1226,419,1227,516,1173,518" shape="poly">
            <area target="" alt="lobby" title="lobby" href=""
                coords="146,758,400,755,401,892,141,892" shape="poly">
            <area target="" alt="gowning_lt_1_pg" title="gowning_lt_1_pg" href=""
                coords="659,417,742,419,744,513,660,513" shape="poly">
            <area target="" alt="ruang_preparasi_lt_1_pg" title="ruang_preparasi_lt_1_pg" href=""
                coords="784,419,826,416,827,464,872,469,869,492,787,487" shape="poly">
            <area target="" alt="timbang_1_lt_1_pg" title="timbang_1_lt_1_pg" href=""
                coords="914,419,958,419,956,469,914,469" shape="poly">
            <area target="" alt="timbang_2_lt_1_pg" title="timbang_2_lt_1_pg" href=""
                coords="959,418,1001,418,999,466,958,466" shape="poly">
            <area target="" alt="timbang_3_lt_1_pg" title="timbang_3_lt_1_pg" href=""
                coords="1003,418,1088,416,1085,466,999,466" shape="poly">
            <area target="" alt="timbang_4_lt_1_pg" title="timbang_4_lt_1_pg" href=""
                coords="1088,417,1128,417,1128,468,1086,467" shape="poly">
            <area target="" alt="timbang_5_lt_1_pg" title="timbang_5_lt_1_pg" href=""
                coords="1126,418,1171,416,1171,467,1128,467" shape="poly">
            <area target="" alt="ruang_spv_lt_1_pg" title="ruang_spv_lt_1_pg" href=""
                coords="744,437,783,438,786,514,741,513" shape="poly">
            <area target="" alt="koridor_class_e_lt_1_pg" title="koridor_class_e_lt_1_pg" href=""
                coords="1255,381,1253,415,595,417,594,381" shape="poly">
            <area target="" alt="koridor_class_e_lt_1_pg" title="koridor_class_e_lt_1_pg" href=""
                coords="487,126,522,124,522,296,487,293" shape="poly">
            <area target="" alt="koridor_class_e_khusus_lt_1_pg" title="koridor_class_e_khusus_lt_1_pg"
                href="" coords="490,513,522,516,521,334,487,334" shape="poly">
            <area target="" alt="cuci_alat_lt_1_pg" title="cuci_alat_lt_1_pg" href=""
                coords="744,416,786,416,784,437,744,437" shape="poly">
            <area target="" alt="loading_dock_lt_1_pg" title="loading_dock_lt_1_pg" href=""
                coords="1089,1100,1131,1101,1131,1149,1257,1148,1257,1129,1168,1131,1171,1063,1088,1064"
                shape="poly">
            <area target="" alt="loading_dock_lt_1_pg" title="loading_dock_lt_1_pg" href=""
                coords="829,1126,854,1127,857,1101,911,1101,911,1064,827,1064" shape="poly">
            <area target="" alt="loading_dock_lt_1_pg" title="loading_dock_lt_1_pg" href=""
                coords="398,1151,471,1150,473,1100,529,1100,532,1148,570,1150,572,1100,656,1099,654,1065,459,1068,457,1123,436,1123,434,1144,398,1147"
                shape="poly">
            <area target="" alt="loading_dock_lt_1_pg" title="loading_dock_lt_1_pg" href=""
                coords="1605,517,1540,486,1548,468,1614,499" shape="poly">
            <area target="" alt="mesin_crusher_presser" title="mesin_crusher_presser" href=""
                coords="1549,463,1605,491,1625,445,1569,422" shape="poly">
            <area target="" alt="ruang_gardener_lt_1_pg" title="ruang_gardener_lt_1_pg" href=""
                coords="1310,125,1349,153,1349,189,1331,187,1312,166" shape="poly">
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
