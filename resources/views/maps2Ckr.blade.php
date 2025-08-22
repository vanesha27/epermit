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
    <title>Work Map CKR Lantai 2</title>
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
            Lantai 2
        </div>
    </div>

    <div class="map-container">
        <div class="loading-message">Loading map and active areas...</div>

        <!-- Peta Lantai -->
        <img id="floorMap" src="{{ asset('assets/lantai_2_cikarang.jpg') }}" alt="Peta Lantai 1" usemap="#image-map"
            style="max-width: 100%;" onload="initMap()" onerror="handleImageError()">

        <!-- SVG overlay for active areas -->
        <svg id="mapOverlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
            <!-- Polygons will be added here -->
        </svg>

        <map name="image-map">
            <area target="" alt="gallery_lt_2_ckr" title="gallery_lt_2_ckr" href="" coords="977,832,1113,911,1187,859,1266,854,1314,872,1349,902,1297,951,1297,1086,1354,1139,1310,1174,1258,1187,1201,1187,1166,1174,1113,1135,982,1213,929,1104,925,942" shape="poly">
            <area target="" alt="ruang_utility_lt_2_ckr" title="ruang_utility_lt_2_ckr" href="" coords="1560,806,1617,810,1617,951,1695,955,1695,1253,1564,1253" shape="poly">
            <area target="" alt="mushola_toilet_lt_2_ckr" title="mushola_toilet_lt_2_ckr" href="" coords="1441,1084,1555,1084,1560,1307,1468,1312,1468,1237,1441,1237" shape="poly">
            <area target="" alt="ruang_gudang_alat_lt_2_ckr" title="ruang_gudang_alat_lt_2_ckr" href="" coords="1700,874,1853,874,1849,962,1700,962" shape="poly">
            <area target="" alt="koridor_lift_lt_2_ckr" title="koridor_lift_lt_2_ckr" href="" coords="1700,1019,1700,962,2273,966,2269,879,2409,879,2409,949,3267,949,3267,879,3548,879,3548,949,4121,953,4121,1023" shape="poly">
            <area target="" alt="pure_water_generator_lt_2_ckr" title="pure_water_generator_lt_2_ckr" href="" coords="2414,879,3123,879,3123,949,2414,949" shape="poly">
            <area target="" alt="skid_softener_lt_2_ckr" title="skid_softener_lt_2_ckr" href="" coords="3123,880,3267,880,3267,945,3123,950" shape="poly">
            <area target="" alt="ruang_perluasan_lt_2_ckr" title="ruang_perluasan_lt_2_ckr" href="" coords="3552,948,3552,882,4121,878,4121,948" shape="poly">
            <area target="" alt="ruang_utility_ahu_lt_2_ckr" title="ruang_utility_ahu_lt_2_ckr" href="" coords="3902,1025,4121,1025,4121,1586,3907,1590" shape="poly">
            <area target="" alt="ruang_ibc_lt_2_ckr" title="ruang_ibc_lt_2_ckr" href="" coords="2891,1162,3407,1166,3407,1591,2891,1595" shape="poly">
            <area target="" alt="ruang_ahu_lt_2_ckr" title="ruang_ahu_lt_2_ckr" href="" coords="2838,1027,3407,1031,3407,1163,2838,1163" shape="poly">
            <area target="" alt="ruang_chiller_lt_2_ckr" title="ruang_chiller_lt_2_ckr" href="" coords="2414,1225,2414,1102,2453,1102,2453,1023,2834,1023,2838,1225" shape="poly">
            <area target="" alt="ruang_utility_fbd_lt_2_ckr" title="ruang_utility_fbd_lt_2_ckr" href="" coords="2414,1227,2838,1223,2838,1306,2414,1306" shape="poly">
            <area target="" alt="ruang_fbd_1_lt_2_ckr" title="ruang_fbd_1_lt_2_ckr" href="" coords="2414,1305,2838,1310,2843,1454,2414,1450" shape="poly">
            <area target="" alt="ruang_fbd_2_lt_2_ckr" title="ruang_fbd_2_lt_2_ckr" href="" coords="2409,1449,2510,1449,2510,1519,2484,1546" shape="poly">
            <area target="" alt="ruang_utility_fbd_lt_2_ckr" title="ruang_utility_fbd_lt_2_ckr" href="" coords="2484,1542,2510,1520,2510,1450,2843,1450,2843,1590,2523,1590" shape="poly">
            <area target="" alt="ruang_panel_mesin_lt_2_ckr" title="ruang_panel_mesin_lt_2_ckr" href="" coords="1984,1025,2046,1021,2050,1161,1989,1165" shape="poly">
            <area target="" alt="ruang_final_mix_1_lt_2_ckr" title="ruang_final_mix_1_lt_2_ckr" href="" coords="1989,1168,2133,1168,2133,1308,1989,1308" shape="poly">
            <area target="" alt="ruang_final_mix_2_lt_2_ckr" title="ruang_final_mix_2_lt_2_ckr" href="" coords="1989,1314,2133,1314,2133,1450,1989,1450" shape="poly">
            <area target="" alt="ruang_final_mix_3_lt_2_ckr" title="ruang_final_mix_3_lt_2_ckr" href="" coords="1989,1456,2129,1452,2129,1592,1989,1592" shape="poly">
            <area target="" alt="ruang_mixing_serbuk_oral_effervescent_lt_2_ckr" title="ruang_mixing_serbuk_oral_effervescent_lt_2_ckr" href="" coords="2054,1028,2414,1023,2414,1453,2523,1593,2838,1593,2838,1733,2133,1733,2133,1593,2138,1164,2050,1164" shape="poly">
            <area target="" alt="ibc_kosong_lt_2_ckr" title="ibc_kosong_lt_2_ckr" href="" coords="2838,1597,3407,1597,3407,1733,2838,1733" shape="poly">
            <area target="" alt="ruang_ganti_tamu_staff_lt_2_ckr" title="ruang_ganti_tamu_staff_lt_2_ckr" href="" coords="1941,1589,2129,1589,2129,1734,1901,1730,1901,1681,1945,1681" shape="poly">
            <area target="" alt="koridor_kelas_e_ruang_mixing_lt_2_ckr" title="koridor_kelas_e_ruang_mixing_lt_2_ckr" href="" coords="1941,1591,1984,1591,1984,1127,1941,1127" shape="poly">
            <area target="" alt="ruang_ganti_karyawan_pria_class_f_lt_2_ckr" title="ruang_ganti_karyawan_pria_class_f_lt_2_ckr" href="" coords="1984,1063,1836,1063,1840,1185,1787,1185,1787,1023,1984,1023" shape="poly">
            <area target="" alt="ruang_ahu_lt_2_ckr" title="ruang_ahu_lt_2_ckr" href="" coords="3692,2837,4121,2837,4121,2132,3692,2132" shape="poly">
            <area target="" alt="koridor_class_f_lt_2_ckr" title="koridor_class_f_lt_2_ckr" href="" coords="1787,1189,1836,1189,1840,1631,1792,1631" shape="poly">
            <area target="" alt="ruang_ganti_karyawan_lt_2_ckr" title="ruang_ganti_karyawan_lt_2_ckr" href="" coords="1836,1069,1984,1065,1984,1126,1936,1126,1936,1481,1840,1481" shape="poly">
            <area target="" alt="tangga_grey_lt_2_ckr" title="tangga_grey_lt_2_ckr" href="" coords="1840,1485,1936,1485,1936,1595,1840,1599" shape="poly">
            <area target="" alt="ruang_ganti_tamu_lt_2_ckr" title="ruang_ganti_tamu_lt_2_ckr" href="" coords="1840,1602,1936,1602,1941,1680,1840,1680" shape="poly">
            <area target="" alt="ruang_ahu_utility_2_lt_2_ckr" title="ruang_ahu_utility_2_lt_2_ckr" href="" coords="1490,1447,1638,1447,1634,1684,1494,1688" shape="poly">
            <area target="" alt="ruang_laundry_lt_2_ckr" title="ruang_laundry_lt_2_ckr" href="" coords="1634,1417,1787,1417,1787,1684,1634,1684" shape="poly">
            <area target="" alt="koridor_utility_lt_2_ckr" title="koridor_utility_lt_2_ckr" href="" coords="3688,2840,3688,2797,2418,2797,2418,2840" shape="poly">
            <area target="" alt="ruang_ahu_lt_2_ckr" title="ruang_ahu_lt_2_ckr" href="" coords="1844,2840,2418,2845,2418,2692,1844,2692" shape="poly">
            <area target="" alt="kantin_lt_2_ckr" title="kantin_lt_2_ckr" href="" coords="1516,2835,1709,2835,1704,2695,1914,2686,1914,2415,1520,2410,1520,2550,1376,2550,1376,2695,1459,2691,1459,2835" shape="poly">
            <area target="" alt="kantor_lt_2_ckr" title="kantor_lt_2_ckr" href="" coords="1455,2835,1087,2840,1087,1345,1560,1341,1560,1442,1485,1447,1376,1447,1376,2695,1455,2695" shape="poly">
            <area target="" alt="ruang_docking_filling_lt_2_ckr" title="ruang_docking_filling_lt_2_ckr" href="" coords="2843,1831,3837,1831,3837,1735,2843,1735" shape="poly">
            <area target="" alt="lobang_docking_lt_2_ckr" title="lobang_docking_lt_2_ckr" href="" coords="2414,1836,2843,1831,2838,1739,2414,1735" shape="poly">
            <area target="" alt="ibc_kosong_lt_2_ckr" title="ibc_kosong_lt_2_ckr" href="" coords="2414,1832,2414,1736,2269,1737,2269,1829" shape="poly">
            <area target="" alt="ruangan_wip_lt_2_ckr" title="ruangan_wip_lt_2_ckr" href="" coords="2098,1734,2269,1738,2265,1830,2098,1831" shape="poly">
            <area target="" alt="ruang_central_kontrol_produksi_lt_2_ckr" title="ruang_central_kontrol_produksi_lt_2_ckr" href="" coords="1989,1829,2094,1829,2098,1741,1989,1737" shape="poly">
            <area target="" alt="ruang_cuci_alat_lt_2_ckr" title="ruang_cuci_alat_lt_2_ckr" href="" coords="1844,1732,1678,1732,1678,1842,1849,1846" shape="poly">
            <area target="" alt="ruangan_supervisor_lt_2_ckr" title="ruangan_supervisor_lt_2_ckr" href="" coords="3837,1836,3981,1836,3977,1735,3837,1735" shape="poly">
            <area target="" alt="ruang_panel_lt_2_ckr" title="ruang_panel_lt_2_ckr" href="" coords="3977,1834,4025,1834,4025,1733,3977,1733" shape="poly">
            <area target="" alt="ruang_buffer_3_lt_2_ckr" title="ruang_buffer_3_lt_2_ckr" href="" coords="4025,1836,4112,1836,4108,1775,4182,1771,4178,1736,4025,1736" shape="poly">
            <area target="" alt="ruang_agv_lt_2_ckr" title="ruang_agv_lt_2_ckr" href="" coords="3832,2123,3832,1974,4060,1974,4060,2123" shape="poly">
            <area target="" alt="ruang_docking_filling_lt_2_ckr" title="ruang_docking_filling_lt_2_ckr" href="" coords="2838,1828,4060,1836,4060,1972,3828,1972,3832,2130,2843,2130" shape="poly">
            <area target="" alt="shaft_m&amp;a_hvac_lt_2_ckr" title="shaft_m&amp;a_hvac_lt_2_ckr" href="" coords="1713,1851,1857,1851,1857,1829,2834,1834,2838,2132,1849,2132,1844,1987,1709,1987" shape="poly">
            <area target="" alt="exhibition_viewing_gallery_lt_2_ckr" title="exhibition_viewing_gallery_lt_2_ckr" href="" coords="1989,2268,1612,2260,1608,2124,1674,2128,1674,2133,1989,2137" shape="poly">
            <area target="" alt="koridor_p23_lt_2_ckr" title="koridor_p23_lt_2_ckr" href="" coords="1634,1971,1709,1971,1709,1849,1674,1844,1674,1730,1634,1730" shape="poly">
            <area target="" alt="toilet_lt_2_ckr" title="toilet_lt_2_ckr" href="" coords="1678,2050,1796,2050,1792,1989,1844,1989,1844,2129,1678,2133" shape="poly">
            <area target="" alt="toilet_lt_2_ckr" title="toilet_lt_2_ckr" href="" coords="4112,1772,4182,1772,4182,2044,4108,2048" shape="poly">
            <area target="" alt="koridor_kotor_kelas_e_lt_2_ckr" title="koridor_kotor_kelas_e_lt_2_ckr" href="" coords="4060,2045,4108,2045,4108,1839,4060,1839" shape="poly">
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
