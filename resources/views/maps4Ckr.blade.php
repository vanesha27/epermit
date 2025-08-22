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
    <title>Work Map CKR Lantai 4</title>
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

<body class="bg-gray-100">
    <div class="container">
        <x-header />
    </div>

    <div class="flex font-extrabold justify-between items-center px-4 bg-gray-400 py-4 text-lg md:text-2xl mt-20">
        <div>
            Cikarang
        </div>
        <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="w-5 h-5 md:w-6 md:h-6 my-auto me-3">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
            </svg>
            Lantai 4
        </div>
    </div>

    <div class="map-container relative flex justify-center items-center mt-6 w-full">
        <div
            class="loading-message absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-red-600 font-bold bg-white bg-opacity-80 px-4 py-2 rounded-lg">
            Loading map and active areas...
        </div>

        <!-- Peta Lantai -->
        <img id="floorMap" src="{{ asset('assets/lantai_4_cikarang.jpg') }}" alt="Peta Lantai 4" usemap="#image-map"
            class="max-w-full h-auto" onload="initMap()" onerror="handleImageError()">

        <!-- SVG overlay for active areas -->
        <svg id="mapOverlay" class="absolute top-0 left-0 w-full h-full">
            <!-- Polygons will be added here -->
        </svg>

        <map name="image-map">
            <area target="" alt="koridor_lt_4_ckr" title="koridor_lt_4_ckr" href=""
                coords="3372,3063,3372,3260,863,3265,863,902,2304,906,2300,696,3714,691,3710,858,2527,862,2532,1029,1187,1029,1117,1068,1069,1125,1056,1199,1061,2918,1065,2967,1096,3006,1131,3032,1174,3050,1279,3054"
                shape="poly">
            <area target="" alt="ruang_supervisor_gudang_lt_4_ckr" title="ruang_supervisor_gudang_lt_4_ckr"
                href="" coords="2527,1036,2891,1040,2886,865,2532,865" shape="poly">
            <area target="" alt="ruang_ganti_non_karyawan_lt_4_ckr" title="ruang_ganti_non_karyawan_lt_4_ckr"
                href="" coords="2886,863,3005,863,3005,1034,2891,1034" shape="poly">
            <area target="" alt="rao_kelas_e_f_lt_4_ckr" title="rao_kelas_e_f_lt_4_ckr" href=""
                coords="3005,865,3118,865,3118,1106,3009,1106" shape="poly">
            <area target="" alt="ruang_minum_gudang_lt_4_ckr" title="ruang_minum_gudang_lt_4_ckr" href=""
                coords="3118,1106,3232,1106,3232,865,3118,865" shape="poly">
            <area target="" alt="tampat_sampah_jumbo_bag_lt_4_ckr" title="tampat_sampah_jumbo_bag_lt_4_ckr"
                href="" coords="3228,1105,3548,1105,3548,864,3232,860" shape="poly">
            <area target="" alt="rab_sampah_jumbo_bag_lt_4_ckr" title="rab_sampah_jumbo_bag_lt_4_ckr"
                href="" coords="3548,1099,3714,1103,3710,862,3548,867" shape="poly">
            <area target="" alt="ruang_antara_lt_4_ckr" title="ruang_antara_lt_4_ckr" href=""
                coords="3005,1108,3005,1257,3710,1262,3710,1108" shape="poly">
            <area target="" alt="ruang_janitor_grey_gudang_lt_4_ckr" title="ruang_janitor_grey_gudang_lt_4_ckr"
                href="" coords="3596,1263,3710,1263,3714,1421,3596,1421" shape="poly">
            <area target="" alt="ruang_cuci_alat_gudang_lt_4_ckr" title="ruang_cuci_alat_gudang_lt_4_ckr"
                href="" coords="3228,1420,3596,1420,3591,1263,3228,1263" shape="poly">
            <area target="" alt="ruang_alat_bersih_lt_4_ckr" title="ruang_alat_bersih_lt_4_ckr" href=""
                coords="3005,1263,3228,1259,3228,1417,3009,1421" shape="poly">
            <area target="" alt="musholla_karyawan_lt_4_ckr" title="musholla_karyawan_lt_4_ckr" href=""
                coords="3232,2828,2869,2828,2873,2942,3224,2947" shape="poly">
            <area target="" alt="musholla_karyawan_lt_4_ckr" title="musholla_karyawan_lt_4_ckr" href=""
                coords="1932,2947,1932,2828,1577,2824,1577,2942" shape="poly">
            <area target="" alt="toilet_karyawan_lt_4_ckr" title="toilet_karyawan_lt_4_ckr" href=""
                coords="1577,2946,1932,2954,1932,3055,1577,3064" shape="poly">
            <area target="" alt="toilet_karyawan_lt_4_ckr" title="toilet_karyawan_lt_4_ckr" href=""
                coords="2869,2947,3101,2947,3105,3070,2865,3066" shape="poly">
            <area target="" alt="ruang_ganti_karyawan_lt_4_ckr" title="ruang_ganti_karyawan_lt_4_ckr"
                href="" coords="1932,3058,2865,3062,2869,2826,1936,2830" shape="poly">
            <area target="" alt="ruang_hub_lt_4_ckr" title="ruang_hub_lt_4_ckr" href=""
                coords="3105,2952,3228,2947,3228,3070,3110,3066" shape="poly">
            <area target="" alt="ruang_hub_lt_4_ckr" title="ruang_hub_lt_4_ckr" href=""
                coords="3381,3039,3710,3039,3710,3262,3377,3258" shape="poly">
            <area target="" alt="toilet_karyawan_gudang_lt_4_ckr" title="toilet_karyawan_gudang_lt_4_ckr"
                href="" coords="1056,683,1240,683,1240,902,1052,902" shape="poly">
            <area target="" alt="ruang_gudang_lt_4_ckr" title="ruang_gudang_lt_4_ckr" href=""
                coords="872,687,1052,687,1056,902,863,902" shape="poly">
            <area target="" alt="ruang_persiapan_materia_zak_lt_4_ckr"
                title="ruang_persiapan_materia_zak_lt_4_ckr" href=""
                coords="1814,1045,1818,1974,1573,1983,1577,3039,1174,3039,1113,3012,1074,2968,1056,2907,1065,1150,1087,1097,1113,1058,1170,1027"
                shape="poly">
            <area target="" alt="ruang_persiapan_materia_zak_lt_4_ckr"
                title="ruang_persiapan_materia_zak_lt_4_ckr" href=""
                coords="2103,1036,3005,1041,3013,2824,1936,2828,1941,2473,1818,2478,1818,2294,1822,1041"
                shape="poly">
            <area target="" alt="ruang_deduster_lt_4_ckr" title="ruang_deduster_lt_4_ckr" href=""
                coords="1573,1988,1809,1988,1818,2474,1586,2479" shape="poly">
            <area target="" alt="ruang_rab_lt_4_ckr" title="ruang_rab_lt_4_ckr" href=""
                coords="1582,2479,1809,2483,1809,2649,1586,2649" shape="poly">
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
        document.getElementById('btn-floating').addEventListener('click', function() {
            document.getElementById('menu-dropdown').classList.toggle('hidden');
        });

        document.getElementById('btn-floating-site').addEventListener('click', function() {
            document.getElementById('menu-dropdown-site').classList.toggle('hidden');
        });
    </script>
</body>


</html>
