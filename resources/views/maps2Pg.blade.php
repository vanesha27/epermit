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
    <title>Work Map PLG Lantai 2</title>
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
            Lantai 2
        </div>
    </div>

    <div class="map-container">
        <div class="loading-message">Loading map and active areas...</div>

        <!-- Peta Lantai -->
        <img id="floorMap" src="{{ asset('assets/lantai_2.jpg') }}" alt="Peta Lantai 2" usemap="#image-map"
            style="max-width: 100%;" onload="initMap()" onerror="handleImageError()">

        <!-- SVG overlay for active areas -->
        <svg id="mapOverlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
            <!-- Polygons will be added here -->
        </svg>

        <map name="image-map">
            <area target="" alt="compounding_liquid_3_lt_2_pg" title="compounding_liquid_3_lt_2_pg" href="" coords="209,177,624,179,624,371,209,371" shape="poly">
            <area target="" alt="hopper_solid_1_lt_2_pg" title="hopper_solid_1_lt_2_pg" href="" coords="623,204,690,204,693,289,625,289" shape="poly">
            <area target="" alt="staging_alat_2_lt_2_pg" title="staging_alat_2_lt_2_pg" href="" coords="693,181,811,181,813,340,690,340" shape="poly">
            <area target="" alt="compounding_solid_2_lt_2_pg" title="compounding_solid_2_lt_2_pg" href="" coords="811,182,973,180,973,343,811,342" shape="poly">
            <area target="" alt="compounding_solid_3_lt_2_pg" title="compounding_solid_3_lt_2_pg" href="" coords="973,182,1098,182,1100,344,973,340" shape="poly">
            <area target="" alt="compounding_solid_4_lt_2_pg" title="compounding_solid_4_lt_2_pg" href="" coords="1100,180,1363,180,1365,342,1098,340" shape="poly">
            <area target="" alt="staging_rm_2_lt_2_pg" title="staging_rm_2_lt_2_pg" href="" coords="1363,180,1604,180,1604,342,1365,340" shape="poly">
            <area target="" alt="staging_rm_1_lt_2_pg" title="staging_rm_1_lt_2_pg" href="" coords="1604,183,1849,181,2103,367,2103,422,1606,422" shape="poly">
            <area target="" alt="loker_penimbangan_lt_2_pg" title="loker_penimbangan_lt_2_pg" href="" coords="1981,425,1981,468,2103,471,2103,422" shape="poly">
            <area target="" alt="loker_produksi_lt_2_pg" title="loker_produksi_lt_2_pg" href="" coords="1981,471,2103,471,2108,541,1981,541" shape="poly">
            <area target="" alt="gowning_penimbangan_lt_2_pg" title="gowning_penimbangan_lt_2_pg" href="" coords="1792,425,1944,425,1946,471,1792,471" shape="poly">
            <area target="" alt="gowning_produksi_lt_2_pg" title="gowning_produksi_lt_2_pg" href="" coords="1773,471,1944,473,1946,539,1773,541" shape="poly">
            <area target="" alt="outdoor_lt_2_pg" title="outdoor_lt_2_pg" href="" coords="1852,566,1893,568,1889,542,2233,544,2263,479,1852,181,1902,183,2298,470,2044,1053,1904,1053,1906,1022,2025,1020,2027,785,1773,783,1775,737,1856,728" shape="poly">
            <area target="" alt="office_teknik_lt_2_pg" title="office_teknik_lt_2_pg" href="" coords="1906,781,2025,784,2025,902,1906,900" shape="poly">
            <area target="" alt="gudang_spare_part_lt_2_pg" title="gudang_spare_part_lt_2_pg" href="" coords="1904,904,1904,1020,2027,1018,2022,904" shape="poly">
            <area target="" alt="aquademin_lt_2_pg" title="aquademin_lt_2_pg" href="" coords="1775,784,1900,781,1904,1049,1773,1051" shape="poly">
            <area target="" alt="utility_lt_2_pg" title="utility_lt_2_pg" href="" coords="1773,731,1854,733,1849,545,1773,545" shape="poly">
            <area target="" alt="staging_alat_bersih_lt_2_pg" title="staging_alat_bersih_lt_2_pg" href="" coords="1654,469,1773,469,1770,539,1654,542" shape="poly">
            <area target="" alt="ruang_cuci_alat_lt_2_pg" title="ruang_cuci_alat_lt_2_pg" href="" coords="1768,540,1654,540,1654,613,1773,613" shape="poly">
            <area target="" alt="office_utility_lt_2_pg" title="office_utility_lt_2_pg" href="" coords="1654,612,1773,614,1770,730,1657,730" shape="poly">
            <area target="" alt="workshop_lt_2_pg" title="workshop_lt_2_pg" href="" coords="1654,784,1773,786,1770,902,1652,900" shape="poly">
            <area target="" alt="ruang_repair_lt_2_pg" title="ruang_repair_lt_2_pg" href="" coords="1532,782,1652,782,1654,904,1532,902" shape="poly">
            <area target="" alt="cip_liquid_1_lt_2_pg" title="cip_liquid_1_lt_2_pg" href="" coords="1481,663,1484,591,1532,591,1584,591,1604,613,1602,709,1582,731,1484,734" shape="poly">
            <area target="" alt="koridor_class_e_lt_2_pg" title="koridor_class_e_lt_2_pg" href="" coords="690,379,690,341,1602,344,1604,379,1530,383,1534,543,1606,541,1606,425,1652,420,1654,615,1606,615,1589,589,1484,589,1484,403,1464,379,1313,379,1289,401,1295,659,1234,659,1247,390,1229,376" shape="poly">
            <area target="" alt="ruangan_pw_1_lt_2_pg" title="ruangan_pw_1_lt_2_pg" href="" coords="1411,781,1530,781,1532,901,1411,901" shape="poly">
            <area target="" alt="ruang_ahu_1_lt_2_pg" title="ruang_ahu_1_lt_2_pg" href="" coords="1232,782,1411,782,1411,898,1232,902" shape="poly">
            <area target="" alt="sparepart_lt_2_pg" title="sparepart_lt_2_pg" href="" coords="1172,783,1229,778,1229,901,1170,903" shape="poly">
            <area target="" alt="compounding_liquid_2_lt_2_pg" title="compounding_liquid_2_lt_2_pg" href="" coords="1172,663,1293,663,1291,730,1170,733" shape="poly">
            <area target="" alt="timbang_6_lt_2_pg" title="timbang_6_lt_2_pg" href="" coords="1172,380,1229,380,1243,391,1243,461,1172,461" shape="poly">
            <area target="" alt="staging_rm_3_lt_2_pg" title="staging_rm_3_lt_2_pg" href="" coords="1098,384,1170,382,1170,463,1098,461" shape="poly">
            <area target="" alt="compounding_liquid_1_lt_2_pg" title="compounding_liquid_1_lt_2_pg" href="" coords="1291,730,1293,403,1310,381,1462,381,1481,403,1484,730" shape="poly">
            <area target="" alt="koridor_class_f_lt_2_pg" title="koridor_class_f_lt_2_pg" href="" coords="572,716,620,711,640,731,1584,731,1606,711,1654,711,1654,777,651,779,651,900,570,900" shape="poly">
            <area target="" alt="ruang_ahu_2_lt_2_pg" title="ruang_ahu_2_lt_2_pg" href="" coords="1096,779,1170,779,1172,904,1094,900" shape="poly">
            <area target="" alt="server_lt_2_pg" title="server_lt_2_pg" href="" coords="1052,783,1096,783,1098,901,1052,901" shape="poly">
            <area target="" alt="mushola_lt_2_pg" title="mushola_lt_2_pg" href="" coords="931,784,1050,784,1050,904,931,904" shape="poly">
            <area target="" alt="toilet_lt_2_pg" title="toilet_lt_2_pg" href="" coords="870,781,927,784,931,902,870,902" shape="poly">
            <area target="" alt="toilet_lt_2_pg" title="toilet_lt_2_pg" href="" coords="653,784,690,784,690,844,747,841,750,898,653,898" shape="poly">
            <area target="" alt="ruang_ahu_3_lt_2_pg" title="ruang_ahu_3_lt_2_pg" href="" coords="750,784,868,781,868,900,752,900" shape="poly">
            <area target="" alt="staging_solid_4_lt_2_pg" title="staging_solid_4_lt_2_pg" href="" coords="1131,544,1240,542,1245,463,1133,465" shape="poly">
            <area target="" alt="ruang_administrasi_lt_2_pg" title="ruang_administrasi_lt_2_pg" href="" coords="1052,539,1131,542,1131,463,1050,463" shape="poly">
            <area target="" alt="staging_alat_1_lt_2_pg" title="staging_alat_1_lt_2_pg" href="" coords="931,383,1098,381,1100,460,934,462" shape="poly">
            <area target="" alt="staging_solid_1_lt_2_pg" title="staging_solid_1_lt_2_pg" href="" coords="741,401,761,377,931,382,931,461,741,461" shape="poly">
            <area target="" alt="staging_solid_5_lt_2_pg" title="staging_solid_5_lt_2_pg" href="" coords="931,462,1050,462,1050,541,931,541" shape="poly">
            <area target="" alt="staging_foil_4_lt_2_pg" title="staging_foil_4_lt_2_pg" href="" coords="743,462,929,464,931,543,743,543" shape="poly">
            <area target="" alt="compounding_solid_8_lt_2_pg" title="compounding_solid_8_lt_2_pg" href="" coords="1050,590,1175,592,1175,732,1052,732" shape="poly">
            <area target="" alt="compounding_solid_7_lt_2_pg" title="compounding_solid_7_lt_2_pg" href="" coords="931,592,1052,590,1052,732,929,730" shape="poly">
            <area target="" alt="compounding_solid_6_lt_2_pg" title="compounding_solid_6_lt_2_pg" href="" coords="842,594,929,592,931,732,844,732" shape="poly">
            <area target="" alt="staging_solid_3_lt_2_pg" title="staging_solid_3_lt_2_pg" href="" coords="743,590,842,592,842,730,743,733" shape="poly">
            <area target="" alt="koridor_class_e_khusus_lt_2_pg" title="koridor_class_e_khusus_lt_2_pg" href="" coords="693,661,693,475,739,473,741,541,1172,543,1170,589,741,589,739,659" shape="poly">
            <area target="" alt="hopper_solid_4_lt_2_pg" title="hopper_solid_4_lt_2_pg" href="" coords="618,663,739,663,743,733,640,731,618,709" shape="poly">
            <area target="" alt="staging_solid_2_lt_2_pg" title="staging_solid_2_lt_2_pg" href="" coords="623,287,688,287,690,406,625,406" shape="poly">
            <area target="" alt="hopper_solid_2_lt_2_pg" title="hopper_solid_2_lt_2_pg" href="" coords="623,408,690,410,690,491,623,493" shape="poly">
            <area target="" alt="hopper_solid_3_lt_2_pg" title="hopper_solid_3_lt_2_pg" href="" coords="623,494,690,494,690,540,634,542,623,534" shape="poly">
            <area target="" alt="staging_alat_3_lt_2_pg" title="staging_alat_3_lt_2_pg" href="" coords="616,605,634,589,690,589,690,662,618,662" shape="poly">
            <area target="" alt="packaging_3_lt_2_pg" title="packaging_3_lt_2_pg" href="" coords="353,420,493,420,491,681,570,685,570,1184,447,1187,445,1263,568,1268,570,1498,329,1502,331,961,358,959" shape="poly">
            <area target="" alt="compounding_liquid_4_lt_2_pg" title="compounding_liquid_4_lt_2_pg" href="" coords="493,682,566,684,568,515,493,511" shape="poly">
            <area target="" alt="panel_lt_2_pg" title="panel_lt_2_pg" href="" coords="493,507,493,422,572,422,572,510" shape="poly">
            <area target="" alt="filling_liquid_5_lt_2_pg" title="filling_liquid_5_lt_2_pg" href="" coords="250,601,349,599,351,424,248,424" shape="poly">
            <area target="" alt="filling_liquid_6_lt_2_pg" title="filling_liquid_6_lt_2_pg" href="" coords="250,603,353,598,355,780,252,778" shape="poly">
            <area target="" alt="filling_liquid_7_lt_2_pg" title="filling_liquid_7_lt_2_pg" href="" coords="252,1112,252,784,353,779,353,957,327,957,331,1117" shape="poly">
            <area target="" alt="filling_liquid_9_lt_2_pg" title="filling_liquid_9_lt_2_pg" href="" coords="248,1262,329,1262,329,1118,250,1113" shape="poly">
            <area target="" alt="filling_liquid_10_lt_2_pg" title="filling_liquid_10_lt_2_pg" href="" coords="250,1361,327,1363,329,1262,250,1260" shape="poly">
            <area target="" alt="filling_liquid_11_lt_2_pg" title="filling_liquid_11_lt_2_pg" href="" coords="211,1367,329,1367,329,1507,211,1507" shape="poly">
            <area target="" alt="area_ringkas_lt_2_pg" title="area_ringkas_lt_2_pg" href="" coords="809,1621,929,1624,934,1503,811,1499" shape="poly">
            <area target="" alt="gudang_retur_lt_2_pg" title="gudang_retur_lt_2_pg" href="" coords="1172,1621,1295,1624,1289,1505,1175,1503" shape="poly">
            <area target="" alt="gudang_mi_lt_2_pg" title="gudang_mi_lt_2_pg" href="" coords="1532,1503,1652,1507,1654,1626,1532,1621" shape="poly">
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
