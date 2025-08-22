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
    <title>Work Map CKR Lantai 3</title>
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
            Lantai 3
        </div>
    </div>

    <div class="map-container">
        <div class="loading-message">Loading map and active areas...</div>

        <!-- Peta Lantai -->
        <img id="floorMap" src="{{ asset('assets/lantai_3_cikarang.jpg') }}" alt="Peta Lantai 3" usemap="#image-map"
            style="max-width: 100%;" onload="initMap()" onerror="handleImageError()">

        <!-- SVG overlay for active areas -->
        <svg id="mapOverlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
            <!-- Polygons will be added here -->
        </svg>

        <map name="image-map">
            <area target="" alt="aula_lt_3_ckr" title="aula_lt_3_ckr" href="" coords="903,783,1476,789,1472,416,1306,372,1117,416,973,530,907,688" shape="poly">
            <area target="" alt="office_qa_qs_lt_3_ckr" title="office_qa_qs_lt_3_ckr" href="" coords="1113,1341,1481,1345,1577,1249,1472,1152,1472,789,903,793,898,889,973,1043,1061,1113,1113,1148" shape="poly">
            <area target="" alt="ruang_manager_qa_lt_3_ckr" title="ruang_manager_qa_lt_3_ckr" href="" coords="1113,1348,1214,1348,1214,1462,1113,1462" shape="poly">
            <area target="" alt="ruang_manager_qs_lt_3_ckr" title="ruang_manager_qs_lt_3_ckr" href="" coords="1209,1347,1306,1347,1306,1465,1214,1465" shape="poly">
            <area target="" alt="ruang_qo_head_lt_3_ckr" title="ruang_qo_head_lt_3_ckr" href="" coords="1306,1348,1481,1348,1481,1467,1306,1462" shape="poly">
            <area target="" alt="ruang_meeting_lt_3_ckr" title="ruang_meeting_lt_3_ckr" href="" coords="1476,1341,1577,1249,1674,1350,1555,1464,1485,1468" shape="poly">
            <area target="" alt="ruang_shaft_utility_lt_3_ckr" title="ruang_shaft_utility_lt_3_ckr" href="" coords="1691,621,1730,621,1730,516,1800,516,1800,700,1897,704,1901,608,2002,604,2002,770,1730,775,1730,700,1695,704" shape="poly">
            <area target="" alt="toilet_lt_3_ckr" title="toilet_lt_3_ckr" href="" coords="1577,868,1726,868,1726,1070,1814,1070,1814,1157,1643,1157,1577,1096" shape="poly">
            <area target="" alt="mushola_lt_3_ckr" title="mushola_lt_3_ckr" href="" coords="1730,782,2028,778,2028,975,1730,971" shape="poly">
            <area target="" alt="ruang_ahu_7_lt_3_ckr" title="ruang_ahu_7_lt_3_ckr" href="" coords="2098,830,2247,834,2247,970,2462,974,2462,1036,2650,1040,2654,1329,2278,1329,2260,1294,2238,1272,2212,1250,2173,1246,1989,1246,1993,1049,2103,1044" shape="poly">
            <area target="" alt="ruang_perluasan_lt_3_ckr" title="ruang_perluasan_lt_3_ckr" href="" coords="3013,706,3377,706,3377,605,3018,601" shape="poly">
            <area target="" alt="koridor_lift_lt_3_ckr" title="koridor_lift_lt_3_ckr" href="" coords="3372,787,2243,778,2243,712,2650,712,2650,603,2891,598,3013,598,3009,708,3372,708" shape="poly">
            <area target="" alt="ruang_utility_gea_lt_3_ckr" title="ruang_utility_gea_lt_3_ckr" href="" coords="2921,793,3372,793,3377,1704,2926,1704" shape="poly">
            <area target="" alt="area_weighing_station_lt_3_ckr" title="area_weighing_station_lt_3_ckr" href="" coords="2654,1706,2921,1706,2921,790,2256,786,2251,970,2462,970,2462,1031,2654,1036" shape="poly">
            <area target="" alt="ruang_server_lt_3_ckr" title="ruang_server_lt_3_ckr" href="" coords="1888,1344,2089,1344,2089,1532" shape="poly">
            <area target="" alt="ruang_uji_stabilitas_lt_3_ckr" title="ruang_uji_stabilitas_lt_3_ckr" href="" coords="2821,1781,3197,1781,3197,2013,2821,2013" shape="poly">
            <area target="" alt="ruang_dokumen_qc_rnd_lt_3_ckr" title="ruang_dokumen_qc_rnd_lt_3_ckr" href="" coords="2536,1782,2816,1782,2816,2010,2536,2010" shape="poly">
            <area target="" alt="ruang_retain_rm_suhu_kamar_lt_3_ckr" title="ruang_retain_rm_suhu_kamar_lt_3_ckr" href="" coords="2282,1779,2475,1779,2475,1897,2282,1897" shape="poly">
            <area target="" alt="ruang_retain_rm_pm_suhu_ac_lt_3_ckr" title="ruang_retain_rm_pm_suhu_ac_lt_3_ckr" href="" coords="2278,1900,2470,1900,2470,2010,2278,2010" shape="poly">
            <area target="" alt="ruang_ganti_locker_rnd_qc_lt_3_ckr" title="ruang_ganti_locker_rnd_qc_lt_3_ckr" href="" coords="1967,1623,1923,1666,1945,1688,1919,1715,1892,1715,1892,1815,2024,1815,2024,2013,2278,2013,2282,1780,2138,1780" shape="poly">
            <area target="" alt="ruang_asam_lt_3_ckr" title="ruang_asam_lt_3_ckr" href="" coords="1888,2013,2024,2013,2024,1816,1888,1812" shape="poly">
            <area target="" alt="ruang_panel_ups_lt_3_ckr" title="ruang_panel_ups_lt_3_ckr" href="" coords="1752,1814,1888,1818,1888,2015,1752,2015" shape="poly">
            <area target="" alt="ruang_cuci_alat_qc_lt_3_ckr" title="ruang_cuci_alat_qc_lt_3_ckr" href="" coords="1752,1809,1752,1687,1844,1599,1923,1669,1888,1717,1888,1814" shape="poly">
            <area target="" alt="ruang_supervisor_qc_lt_3_ckr" title="ruang_supervisor_qc_lt_3_ckr" href="" coords="1411,1723,1411,1832,1752,1832,1748,1723" shape="poly">
            <area target="" alt="ruang_retain_sample_qc_lt_3_ckr" title="ruang_retain_sample_qc_lt_3_ckr" href="" coords="1113,1713,1678,1717,1682,1525,1113,1525" shape="poly">
            <area target="" alt="ruang_manager_qc_lt_3_ckr" title="ruang_manager_qc_lt_3_ckr" href="" coords="1314,1716,1411,1716,1415,1825,1314,1829" shape="poly">
            <area target="" alt="lab_office_qc_lt_3_ckr" title="lab_office_qc_lt_3_ckr" href="" coords="1113,2203,1682,2203,1678,2019,1757,2019,1748,1835,1314,1830,1310,1716,1117,1716" shape="poly">
            <area target="" alt="lab_andev_office_rnd_lt_3_ckr" title="lab_andev_office_rnd_lt_3_ckr" href="" coords="2308,2094,1822,2094,1809,2637,2536,2637,2536,2567,2838,2567,2838,2703,3197,2707,3197,2230,2308,2234" shape="poly">
            <area target="" alt="ruang_aas_autotitrator_lt_3_ckr" title="ruang_aas_autotitrator_lt_3_ckr" href="" coords="1113,2215,1218,2215,1218,2403,1117,2408" shape="poly">
            <area target="" alt="ruang_kf_autotitrator_lt_3_ckr" title="ruang_kf_autotitrator_lt_3_ckr" href="" coords="1218,2404,1319,2404,1314,2203,1214,2207" shape="poly">
            <area target="" alt="ruang_desikator_timbang_lt_3_ckr" title="ruang_desikator_timbang_lt_3_ckr" href="" coords="1319,2404,1485,2404,1481,2207,1319,2207" shape="poly">
            <area target="" alt="ruang_ipc_sensory_lt_3_ckr" title="ruang_ipc_sensory_lt_3_ckr" href="" coords="1481,2206,1586,2206,1582,2408,1485,2408" shape="poly">
            <area target="" alt="ruang_suhu_panas_lt_3_ckr" title="ruang_suhu_panas_lt_3_ckr" href="" coords="1586,2406,1682,2406,1687,2209,1586,2209" shape="poly">
            <area target="" alt="ruang_instrumen_lt_3_ckr" title="ruang_instrumen_lt_3_ckr" href="" coords="1109,2762,1805,2762,1809,2407,1117,2407" shape="poly">
            <area target="" alt="lab_packdev_lt_3_ckr" title="lab_packdev_lt_3_ckr" href="" coords="2536,2702,2834,2702,2829,2571,2536,2571" shape="poly">
            <area target="" alt="ruang_cuci_lt_3_ckr" title="ruang_cuci_lt_3_ckr" href="" coords="3005,2706,3202,2711,3197,2833,3005,2833" shape="poly">
            <area target="" alt="ruang_timbah_lt_3_ckr" title="ruang_timbah_lt_3_ckr" href="" coords="2843,2710,3000,2710,3005,2833,2843,2833" shape="poly">
            <area target="" alt="ruang_proses_powder_liquid_lt_3_ckr" title="ruang_proses_powder_liquid_lt_3_ckr" href="" coords="2536,2767,2654,2767,2659,2916,3197,2916,3197,2841,2838,2833,2834,2710,2536,2714" shape="poly">
            <area target="" alt="ruang_filling_powder_lt_3_ckr" title="ruang_filling_powder_lt_3_ckr" href="" coords="3022,3125,3197,3130,3197,2924,3022,2924" shape="poly">
            <area target="" alt="ruang_fbd_sm_powder_lt_3_ckr" title="ruang_fbd_sm_powder_lt_3_ckr" href="" coords="2943,3123,3022,3123,3022,2921,2943,2921" shape="poly">
            <area target="" alt="ruang_filling_liquid_lt_3_ckr" title="ruang_filling_liquid_lt_3_ckr" href="" coords="2838,3130,2943,3130,2943,2919,2843,2924" shape="poly">
            <area target="" alt="ruang_mixing_tank_liquid_lt_3_ckr" title="ruang_mixing_tank_liquid_lt_3_ckr" href="" coords="2698,3127,2843,3127,2838,2921,2702,2921" shape="poly">
            <area target="" alt="ruang_sensory_lt_3_ckr" title="ruang_sensory_lt_3_ckr" href="" coords="2536,3127,2702,3127,2702,2925,2540,2921" shape="poly">
            <area target="" alt="ruang_ganti_andev_lt_3_ckr" title="ruang_ganti_andev_lt_3_ckr" href="" coords="2540,2924,2659,2924,2659,2775,2540,2774" shape="poly">
            <area target="" alt="gudang_reagen_lt_3_ckr" title="gudang_reagen_lt_3_ckr" href="" coords="2199,2771,2475,2771,2475,2640,2199,2640" shape="poly">
            <area target="" alt="ruang_cuci_lt_3_ckr" title="ruang_cuci_lt_3_ckr" href="" coords="2063,2771,2199,2771,2199,2640,2063,2640" shape="poly">
            <area target="" alt="gudang_rm_lt_3_ckr" title="gudang_rm_lt_3_ckr" href="" coords="1888,2780,2475,2780,2470,2872,1888,2876" shape="poly">
            <area target="" alt="ruang_timbang_lt_3_ckr" title="ruang_timbang_lt_3_ckr" href="" coords="1892,2776,2063,2771,2059,2644,1892,2644" shape="poly">
            <area target="" alt="ruang_trial_lab_lt_3_ckr" title="ruang_trial_lab_lt_3_ckr" href="" coords="1967,3124,2475,3129,2470,2940,1971,2940" shape="poly">
            <area target="" alt="ruang_limbah_b3_lt_3_ckr" title="ruang_limbah_b3_lt_3_ckr" href="" coords="1884,3131,1967,3131,1971,2939,1884,2939" shape="poly">
            <area target="" alt="ruang_laf_lt_3_ckr" title="ruang_laf_lt_3_ckr" href="" coords="1113,2766,1231,2766,1236,3130,1113,3130" shape="poly">
            <area target="" alt="ruang_inkubasi_pengamatan_lt_3_ckr" title="ruang_inkubasi_pengamatan_lt_3_ckr" href="" coords="1293,2766,1293,2858,1485,2862,1490,2766" shape="poly">
            <area target="" alt="ruang_manager_andev_lt_3_ckr" title="ruang_manager_andev_lt_3_ckr" href="" coords="2308,2093,2405,2093,2409,2225,2308,2225" shape="poly">
            <area target="" alt="ruang_rak_switch_it_lt_3_ckr" title="ruang_rak_switch_it_lt_3_ckr" href="" coords="2405,2095,2475,2095,2475,2226,2409,2226" shape="poly">
            <area target="" alt="ruang_persiapan_oven_lt_3_ckr" title="ruang_persiapan_oven_lt_3_ckr" href="" coords="1490,2859,1674,2863,1674,2767,1490,2763" shape="poly">
            <area target="" alt="ruang_ups_lt_3_ckr" title="ruang_ups_lt_3_ckr" href="" coords="1678,2767,1809,2767,1805,2833,1678,2833" shape="poly">
            <area target="" alt="ruang_pemusnahan_cuci_mikro_lt_3_ckr" title="ruang_pemusnahan_cuci_mikro_lt_3_ckr" href="" coords="1674,2836,1805,2832,1809,2959,1674,2959" shape="poly">
            <area target="" alt="ruang_timbang_lt_3_ckr" title="ruang_timbang_lt_3_ckr" href="" coords="1297,3011,1402,3011,1402,3127,1297,3127" shape="poly">
            <area target="" alt="ruang_bsc_lt_3_ckr" title="ruang_bsc_lt_3_ckr" href="" coords="1398,3012,1498,3012,1503,3131,1402,3126" shape="poly">
            <area target="" alt="lab_mikro_lt_3_ckr" title="lab_mikro_lt_3_ckr" href="" coords="1293,2860,1293,3004,1498,3009,1503,3123,1809,3131,1814,2961,1669,2952,1665,2860" shape="poly">
            <area target="" alt="ruang_meeting_2_lt_3_ckr" title="ruang_meeting_2_lt_3_ckr" href="" coords="2536,2094,2838,2094,2838,2225,2536,2225" shape="poly">
            <area target="" alt="ruang_pd_manager_lt_3_ckr" title="ruang_pd_manager_lt_3_ckr" href="" coords="2843,2094,3009,2094,3009,2225,2838,2225" shape="poly">
            <area target="" alt="ruang_rnd_head_lt_3_ckr" title="ruang_rnd_head_lt_3_ckr" href="" coords="3009,2093,3193,2093,3197,2225,3005,2225" shape="poly">
            <area target="" alt="koridor_l31_lt_3_ckr" title="koridor_l31_lt_3_ckr" href="" coords="1682,2399,1809,2399,1818,2088,2475,2092,2475,2219,2532,2224,2527,2092,3197,2088,3193,2022,2532,2009,2532,1777,2475,1777,2470,2009,1682,2022" shape="poly">
            <area target="" alt="koridor_lab_lt_3_ckr" title="koridor_lab_lt_3_ckr" href="" coords="1113,1519,1113,1462,1555,1462,1770,1252,2094,1252,2085,1335,1888,1335,1770,1432,1678,1519" shape="poly">
            <area target="" alt="koridor_p32_lt_3_ckr" title="koridor_p32_lt_3_ckr" href="" coords="1770,1432,2138,1773,2282,1778,2282,1716,1879,1340" shape="poly">
            <area target="" alt="koridor_p33_lt_3_ckr" title="koridor_p33_lt_3_ckr" href="" coords="2287,1712,3153,1716,3153,1778,2282,1773" shape="poly">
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
