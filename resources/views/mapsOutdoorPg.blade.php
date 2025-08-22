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
    <title>Work Map PLG Outdoor</title>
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
            Outdoor
        </div>
    </div>

    <div class="map-container">
        <div class="loading-message">Loading map and active areas...</div>

        <!-- Peta Lantai -->
        <img id="floorMap" src="{{ asset('assets/outdoor.jpg') }}" alt="Peta Lantai 3" usemap="#image-map"
            style="max-width: 100%;" onload="initMap()" onerror="handleImageError()">

        <!-- SVG overlay for active areas -->
        <svg id="mapOverlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
            <!-- Polygons will be added here -->
        </svg>

        <map name="image-map">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="211,1373,228,1373,226,1154,309,1154,309,957,224,959,230,264,239,242,257,227,270,214,287,209,305,207,342,205,1591,205,1731,286,1753,247,1643,185,213,183" shape="poly">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="252,1585,213,1585,213,1515,644,1513,690,1570,690,1585,572,1585,572,1531,252,1531" shape="poly">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="1508,1588,1508,1570,1551,1491,1606,1489,1608,1517,1689,1517,1692,1436,1606,1436,1606,1461,1569,1461,1630,1344,1770,1417,1681,1588" shape="poly">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="686,1320,447,1320,445,1434,412,1434,410,1096,434,1096,432,1274,686,1274" shape="poly">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="" shape="poly">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="412,1017,432,1017,432,807,414,807" shape="poly">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="410,682,432,682,432,294,417,296,410,307" shape="poly">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="1600,327,1600,294,1628,294,1990,500,1996,518,1987,528,1950,500,1941,513,1810,419,1784,458" shape="poly">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="1972,376,2049,422,2029,457,1954,415" shape="poly">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="945,1398,945,1439,1120,1442,1118,1400" shape="poly">
            <area target="" alt="taman_outdoor_pg" title="taman_outdoor_pg" href="" coords="1201,1395,1376,1399,1374,1439,1203,1441" shape="poly">
            <area target="" alt="mrs_pgn_outdoor_pg" title="mrs_pgn_outdoor_pg" href="" coords="213,1434,213,1372,309,1372,309,1432" shape="poly">
            <area target="" alt="pos_satpam_1_outdoor_pg" title="pos_satpam_1_outdoor_pg" href="" coords="252,1532,358,1532,355,1585,255,1585" shape="poly">
            <area target="" alt="ruangan_spsi_outdoor_pg" title="ruangan_spsi_outdoor_pg" href="" coords="355,1585,399,1585,397,1533,355,1533" shape="poly">
            <area target="" alt="klinik_out_ourdoor_pg" title="klinik_out_ourdoor_pg" href="" coords="399,1533,509,1533,509,1586,399,1586" shape="poly">
            <area target="" alt="ruangan_bejo_outdoor_pg" title="ruangan_bejo_outdoor_pg" href="" coords="513,1532,570,1532,572,1582,511,1584" shape="poly">
            <area target="" alt="trotoar_outdoor_pg" title="trotoar_outdoor_pg" href="" coords="690,1571,690,1586,1505,1588,1503,1568" shape="poly">
            <area target="" alt="area_ahu_outdoor_pg" title="area_ahu_outdoor_pg" href="" coords="432,327,432,294,1072,294,1072,327" shape="poly">
            <area target="" alt="area_ahu_outdoor_pg" title="area_ahu_outdoor_pg" href="" coords="1402,327,1402,297,1600,294,1600,330" shape="poly">
            <area target="" alt="ekualisasi_1_outdoor_pg" title="ekualisasi_1_outdoor_pg" href="" coords="1072,296,1245,296,1245,326,1072,326" shape="poly">
            <area target="" alt="ekualisasi_2_outdoor_pg" title="ekualisasi_2_outdoor_pg" href="" coords="1247,296,1247,329,1402,329,1400,296" shape="poly">
            <area target="" alt="parkir_mobil_karyawan_outdoor_pg" title="parkir_mobil_karyawan_outdoor_pg" href="" coords="226,957,228,269,248,234,272,215,318,208,316,443,314,745,312,958" shape="poly">
            <area target="" alt="parkir_mobil_tamu_outdoor_pg" title="parkir_mobil_tamu_outdoor_pg" href="" coords="226,1370,226,1155,307,1155,307,1370" shape="poly">
            <area target="" alt="parkir_motor_pos_1_outdoor_pg" title="parkir_motor_pos_1_outdoor_pg" href="" coords="447,1431,447,1323,653,1323,653,1431" shape="poly">
            <area target="" alt="parkir_motor_outdoor_pg" title="parkir_motor_outdoor_pg" href="" coords="1732,288,1714,314,1642,264,1590,248,408,253,408,209,1229,205,1594,209" shape="poly">
            <area target="" alt="parkir_motor_outdoor_pg" title="parkir_motor_outdoor_pg" href="" coords="1780,316,1791,295,1780,288,1789,270,1971,376,1953,411" shape="poly">
            <area target="" alt="anaerob_outdoor_pg" title="anaerob_outdoor_pg" href="" coords="1782,462,1811,423,1936,512,1909,550" shape="poly">
            <area target="" alt="pos_satpam_2_outdoor_pg" title="pos_satpam_2_outdoor_pg" href="" coords="1922,544,1949,503,1988,527,1966,564" shape="poly">
            <area target="" alt="mushola_outdoor_pg" title="mushola_outdoor_pg" href="" coords="1861,626,1898,545,1951,586,1916,650" shape="poly">
            <area target="" alt="ruang_mesin_crusher_presser_outdoor_pg" title="ruang_mesin_crusher_presser_outdoor_pg" href="" coords="1841,674,1861,628,1914,652,1894,696" shape="poly">
            <area target="" alt="parkir_motor_pos_2_outdoor_pg" title="parkir_motor_pos_2_outdoor_pg" href="" coords="2056,539,2104,450,2242,531,2198,609" shape="poly">
            <area target="" alt="hydrant_outdoor_pg" title="hydrant_outdoor_pg" href="" coords="2047,678,2108,564,2065,544,2008,656" shape="poly">
            <area target="" alt="gardu_pln_outdoor_pg" title="gardu_pln_outdoor_pg" href="" coords="2054,677,2111,568,2159,592,2126,651,2152,667,2126,717" shape="poly">
            <area target="" alt="rpb_2_outdoor_pg" title="rpb_2_outdoor_pg" href="" coords="2128,649,2157,595,2183,606,2152,665" shape="poly">
            <area target="" alt="storage_pam_outdoor_pg" title="storage_pam_outdoor_pg" href="" coords="1544,1016,1721,1016,1730,1018,1725,1029,1570,1320,1546,1320" shape="poly">
            <area target="" alt="loading_dock_outdoor_pg" title="loading_dock_outdoor_pg" href="" coords="1553,1354,1421,1354,1419,1306,1377,1306,1375,1271,1461,1268,1456,1334,1548,1334,1566,1323" shape="poly">
            <area target="" alt="loading_dock_outdoor_pg" title="loading_dock_outdoor_pg" href="" coords="1117,1305,1117,1272,1207,1274,1202,1303" shape="poly">
            <area target="" alt="loading_dock_outdoor_pg" title="loading_dock_outdoor_pg" href="" coords="948,1304,861,1304,863,1354,804,1352,804,1306,760,1306,758,1354,745,1354,747,1271,948,1266" shape="poly">
            <area target="" alt="ruang_office_outdoor_pg" title="ruang_office_outdoor_pg" href="" coords="688,1273,743,1273,743,1327,723,1327,725,1351,690,1351" shape="poly">
            <area target="" alt="klenteng_outdoor_pg" title="klenteng_outdoor_pg" href="" coords="1608,1439,1687,1439,1687,1518,1611,1516" shape="poly">
            <area target="" alt="ruangan_putr_outdoor_pg" title="ruangan_putr_outdoor_pg" href="" coords="1946,771,1998,801,2053,698,2000,668" shape="poly">
            <area target="" alt="ruang_trafo_outdoor_pg" title="ruang_trafo_outdoor_pg" href="" coords="1998,802,2053,699,2119,732,2062,835" shape="poly">
            <area target="" alt="ruang_genset_outdoor_pg" title="ruang_genset_outdoor_pg" href="" coords="1891,898,1954,780,2064,834,2000,950" shape="poly">
            <area target="" alt="tangki_solar_outdoor_pg" title="tangki_solar_outdoor_pg" href="" coords="1871,909,1987,970,1959,1021,1843,961" shape="poly">
            <area target="" alt="boiler_outdoor_pg" title="boiler_outdoor_pg" href="" coords="1795,1055,1841,970,1922,1011,1876,1099" shape="poly">
            <area target="" alt="aerasi_3_outdoor_pg" title="aerasi_3_outdoor_pg" href="" coords="1843,1174,1930,1010,1968,1030,1880,1194" shape="poly">
            <area target="" alt="clarifier_2_outdoor_pg" title="clarifier_2_outdoor_pg" href="" coords="1819,1220,1838,1183,1873,1202,1856,1240" shape="poly">
            <area target="" alt="aerasi_4_outdoor_pg" title="aerasi_4_outdoor_pg" href="" coords="1799,1281,1827,1226,1856,1239,1823,1296" shape="poly">
            <area target="" alt="clarifier_1_outdoor_pg" title="clarifier_1_outdoor_pg" href="" coords="1766,1322,1788,1278,1823,1296,1799,1340" shape="poly">
            <area target="" alt="gudang_alkohol_outdoor_pg" title="gudang_alkohol_outdoor_pg" href="" coords="1665,1300,1703,1232,1786,1276,1738,1368,1703,1352,1718,1326" shape="poly">
            <area target="" alt="ruang_panel_outdoor_pg" title="ruang_panel_outdoor_pg" href="" coords="1797,1186,1808,1166,1834,1184,1823,1201" shape="poly">
            <area target="" alt="intermediate_effluent_outdoor_pg" title="intermediate_effluent_outdoor_pg" href="" coords="1744,1211,1757,1189,1816,1220,1803,1244" shape="poly">
            <area target="" alt="ruang_operator_outdoor_pg" title="ruang_operator_outdoor_pg" href="" coords="1775,1229,1801,1246,1784,1273,1762,1257" shape="poly">
            <area target="" alt="sedimentasi_outdoor_pg" title="sedimentasi_outdoor_pg" href="" coords="1735,1362,1760,1321,1797,1341,1777,1380" shape="poly">
            <area target="" alt="aerasi_2_outdoor_pg" title="aerasi_2_outdoor_pg" href="" coords="1834,1182,1852,1153,1801,1125,1810,1110,1862,1138,1876,1103,1797,1059,1777,1092,1795,1103,1781,1129,1766,1120,1731,1191,1746,1199,1755,1186,1816,1219,1823,1204,1795,1188,1808,1164" shape="poly">
            <area target="" alt="filterpress_outdoor_pg" title="filterpress_outdoor_pg" href="" coords="1703,1372,1731,1389,1735,1374,1707,1356" shape="poly">
            <area target="" alt="beltpress_outdoor_pg" title="beltpress_outdoor_pg" href="" coords="1674,1314,1707,1329,1692,1358,1659,1342" shape="poly">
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