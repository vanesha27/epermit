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
    <title>Work Map PLG Lantai 3</title>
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
            Lantai 3
        </div>
    </div>

    <div class="map-container">
        <div class="loading-message">Loading map and active areas...</div>

        <!-- Peta Lantai -->
        <img id="floorMap" src="{{ asset('assets/lantai_3.jpg') }}" alt="Peta Lantai 3" usemap="#image-map"
            style="max-width: 100%;" onload="initMap()" onerror="handleImageError()">

        <!-- SVG overlay for active areas -->
        <svg id="mapOverlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
            <!-- Polygons will be added here -->
        </svg>

        <map name="image-map">
            <area target="" alt="kantin_black_lt_3_pg" title="kantin_black_lt_3_pg" href="" coords="421,783,570,785,572,1135,261,1135,261,818,423,820" shape="poly">
            <area target="" alt="kantin_uncontrolled_lt_3_pg" title="kantin_uncontrolled_lt_3_pg" href="" coords="261,1138,452,1138,452,1328,213,1326,213,1262,263,1265" shape="poly">
            <area target="" alt="kantin_preparasi_lt_3_pg" title="kantin_preparasi_lt_3_pg" href="" coords="213,1260,259,1260,259,816,421,816,421,784,213,781" shape="poly">
            <area target="" alt="ppic_lt_3_pg" title="ppic_lt_3_pg" href="" coords="213,1330,452,1327,454,1382,217,1384" shape="poly">
            <area target="" alt="bod_head_lt_3_pg" title="bod_head_lt_3_pg" href="" coords="213,1503,294,1503,294,1386,213,1384" shape="poly">
            <area target="" alt="site_pg_head_lt_3_pg" title="site_pg_head_lt_3_pg" href="" coords="353,1424,454,1422,452,1503,355,1500" shape="poly">
            <area target="" alt="ga_lt_3_pg" title="ga_lt_3_pg" href="" coords="294,1501,355,1503,353,1420,454,1420,454,1501,570,1501,570,1315,454,1311,454,1383,294,1383" shape="poly">
            <area target="" alt="ruang_komix_lt_3_pg" title="ruang_komix_lt_3_pg" href="" coords="570,1503,693,1503,693,1314,570,1314" shape="poly">
            <area target="" alt="batch_record_qa_1_lt_3_pg" title="batch_record_qa_1_lt_3_pg" href="" coords="695,1382,936,1382,936,1500,695,1503" shape="poly">
            <area target="" alt="ruang_alat_qa_lt_3_pg" title="ruang_alat_qa_lt_3_pg" href="" coords="934,1383,993,1383,993,1444,934,1444" shape="poly">
            <area target="" alt="manager_qc_lt_3_pg" title="manager_qc_lt_3_pg" href="" coords="993,1382,1054,1382,1054,1441,995,1441" shape="poly">
            <area target="" alt="arsip_qc_lt_3_pg" title="arsip_qc_lt_3_pg" href="" coords="934,1503,1094,1503,1094,1383,1054,1383,1059,1446,934,1446" shape="poly">
            <area target="" alt="ruang_retained_lt_3_pg" title="ruang_retained_lt_3_pg" href="" coords="1094,1383,1153,1383,1155,1503,1096,1501" shape="poly">
            <area target="" alt="ups_lt_3_pg" title="ups_lt_3_pg" href="" coords="934,1353,975,1355,975,1266,934,1266" shape="poly">
            <area target="" alt="spv_qc_lt_3_pg" title="spv_qc_lt_3_pg" href="" coords="975,1353,1113,1353,1115,1265,975,1265" shape="poly">
            <area target="" alt="office_qa_qs_lt_3_pg" title="office_qa_qs_lt_3_pg" href="" coords="695,1065,811,1063,809,1128,934,1128,934,1380,695,1380" shape="poly">
            <area target="" alt="manager_qa_lt_3_pg" title="manager_qa_lt_3_pg" href="" coords="811,1063,870,1063,872,1127,809,1124" shape="poly">
            <area target="" alt="manager_qs_lt_3_pg" title="manager_qs_lt_3_pg" href="" coords="872,1064,934,1064,931,1127,872,1127" shape="poly">
            <area target="" alt="instrumen_qc_lt_3_pg" title="instrumen_qc_lt_3_pg" href="" coords="934,1064,1113,1064,1113,1261,934,1263" shape="poly">
            <area target="" alt="reagent_lt_3_pg" title="reagent_lt_3_pg" href="" coords="1155,1383,1236,1383,1236,1506,1155,1503" shape="poly">
            <area target="" alt="ruang_asam_lt_3_pg" title="ruang_asam_lt_3_pg" href="" coords="1236,1383,1295,1383,1295,1503,1236,1501" shape="poly">
            <area target="" alt="ruang_timbang_qc_lt_3_pg" title="ruang_timbang_qc_lt_3_pg" href="" coords="1298,1387,1353,1387,1353,1462,1298,1466" shape="poly">
            <area target="" alt="ruang_tanur_qc_lt_3_pg" title="ruang_tanur_qc_lt_3_pg" href="" coords="1294,1466,1353,1466,1353,1506,1294,1502" shape="poly">
            <area target="" alt="ruang_preparasi_qc_lt_3_pg" title="ruang_preparasi_qc_lt_3_pg" href="" coords="1436,1447,1574,1443,1574,1502,1436,1506" shape="poly">
            <area target="" alt="ruang_sterilisasi_lt_3_pg" title="ruang_sterilisasi_lt_3_pg" href="" coords="1574,1447,1656,1447,1652,1502,1574,1502" shape="poly">
            <area target="" alt="ruang_destrusi_qc_lt_3_pg" title="ruang_destrusi_qc_lt_3_pg" href="" coords="1617,1335,1656,1335,1652,1445,1617,1445" shape="poly">
            <area target="" alt="laf_qc_lt_3_pg" title="laf_qc_lt_3_pg" href="" coords="1574,1410,1617,1413,1613,1335,1574,1335" shape="poly">
            <area target="" alt="biosafety_qc_lt_3_pg" title="biosafety_qc_lt_3_pg" href="" coords="1526,1415,1574,1415,1574,1336,1526,1336" shape="poly">
            <area target="" alt="ruang_inkubator_qc_lt_3_pg" title="ruang_inkubator_qc_lt_3_pg" href="" coords="1475,1336,1522,1336,1522,1411,1475,1415" shape="poly">
            <area target="" alt="sensory_qc_lt_3_pg" title="sensory_qc_lt_3_pg" href="" coords="1392,1373,1392,1334,1432,1334,1432,1373" shape="poly">
            <area target="" alt="pdca_qc_lt_3_pg" title="pdca_qc_lt_3_pg" href="" coords="1235,1088,1412,1088,1412,1147,1235,1143" shape="poly">
            <area target="" alt="retained_suhu_kamar_lt_3_pg" title="retained_suhu_kamar_lt_3_pg" href="" coords="1413,1083,1573,1083,1576,1140,1657,1142,1657,1302,1416,1302" shape="poly">
            <area target="" alt="pantry_qc_lt_3_pg" title="pantry_qc_lt_3_pg" href="" coords="1191,1144,1235,1144,1231,1088,1191,1085" shape="poly">
            <area target="" alt="qc_analis_lt_3_pg" title="qc_analis_lt_3_pg" href="" coords="934,1384,934,1355,1118,1353,1115,1062,1177,1064,1172,1079,1192,1084,1197,1145,1413,1145,1413,1301,1652,1303,1652,1329,1391,1329,1391,1371,1433,1373,1433,1498,1354,1500,1359,1382" shape="poly">
            <area target="" alt="koprasi_server_lt_3_pg" title="koprasi_server_lt_3_pg" href="" coords="456,1192,572,1190,572,1142,454,1142" shape="poly">
            <area target="" alt="qo_head_lt_3_pg" title="qo_head_lt_3_pg" href="" coords="574,1171,653,1174,655,1266,574,1263" shape="poly">
            <area target="" alt="gowning_qc_lt_3_pg" title="gowning_qc_lt_3_pg" href="" coords="1433,1332,1475,1332,1473,1413,1615,1413,1613,1441,1433,1443" shape="poly">
            <area target="" alt="ruang_puyer_lt_3_pg" title="ruang_puyer_lt_3_pg" href="" coords="574,1021,693,1024,693,903,572,903" shape="poly">
            <area target="" alt="stabtest_qc_lt_3_pg" title="stabtest_qc_lt_3_pg" href="" coords="1576,1085,1654,1081,1657,1142,1576,1142" shape="poly">
            <area target="" alt="office_hrd_lt_3_pg" title="office_hrd_lt_3_pg" href="" coords="739,962,774,962,774,1021,975,1023,977,905,736,903" shape="poly">
            <area target="" alt="batch_record_qa_2_lt_3_pg" title="batch_record_qa_2_lt_3_pg" href="" coords="975,902,1135,902,1133,1023,977,1021" shape="poly">
            <area target="" alt="gowning_pantry_lt_3_pg" title="gowning_pantry_lt_3_pg" href="" coords="572,1023,653,1023,655,1170,574,1170" shape="poly">
            <area target="" alt="dokumen_qs_lt_3_pg" title="dokumen_qs_lt_3_pg" href="" coords="739,964,772,964,774,1023,736,1023" shape="poly">
            <area target="" alt="ruang_sensory_ts_lt_3_pg" title="ruang_sensory_ts_lt_3_pg" href="" coords="1175,1000,1295,1000,1295,1081,1175,1081" shape="poly">
            <area target="" alt="pantry_ts_lt_3_pg" title="pantry_ts_lt_3_pg" href="" coords="1295,999,1332,999,1335,1082,1293,1082" shape="poly">
            <area target="" alt="gudang_ts_lt_3_pg" title="gudang_ts_lt_3_pg" href="" coords="1176,706,1262,706,1262,785,1176,785" shape="poly">
            <area target="" alt="stabtest_tk_lt_3_pg" title="stabtest_tk_lt_3_pg" href="" coords="1574,1023,1652,1023,1652,1082,1574,1086" shape="poly">
            <area target="" alt="stabtest_accelerate_ts_lt_3_pg" title="stabtest_accelerate_ts_lt_3_pg" href="" coords="1574,963,1656,967,1652,928,1574,928" shape="poly">
            <area target="" alt="lab_ts_lt_3_pg" title="lab_ts_lt_3_pg" href="" coords="1337,1023,1332,903,1413,901,1413,861,1473,863,1473,885,1576,885,1576,1021" shape="poly">
            <area target="" alt="office_ts_lt_3_pg" title="office_ts_lt_3_pg" href="" coords="1170,996,1332,996,1332,904,1416,899,1413,704,1267,704,1267,787,1175,787" shape="poly">
            <area target="" alt="gudang_ts_lt_3_pg" title="gudang_ts_lt_3_pg" href="" coords="1337,1084,1337,1029,1574,1025,1574,1084" shape="poly">
            <area target="" alt="ruang_kerja_ts_lt_3_pg" title="ruang_kerja_ts_lt_3_pg" href="" coords="1416,791,1510,791,1510,704,1416,704" shape="poly">
            <area target="" alt="ruang_filling_ts_lt_3_pg" title="ruang_filling_ts_lt_3_pg" href="" coords="1577,866,1652,866,1652,925,1577,925" shape="poly">
            <area target="" alt="oven_ts_lt_3_pg" title="oven_ts_lt_3_pg" href="" coords="1574,965,1656,965,1652,1025,1577,1021" shape="poly">
            <area target="" alt="compounding_ts_lt_3_pg" title="compounding_ts_lt_3_pg" href="" coords="1475,882,1475,860,1413,860,1416,790,1654,792,1654,862,1573,862,1571,882" shape="poly">
            <area target="" alt="aas_qc_lt_3_pg" title="aas_qc_lt_3_pg" href="" coords="1659,1334,1681,1334,1678,1303,1735,1303,1738,1351,1654,1351" shape="poly">
            <area target="" alt="mushola_lt_3_pg" title="mushola_lt_3_pg" href="" coords="935,782,1053,782,1053,904,935,904" shape="poly">
            <area target="" alt="gudang_qc_lt_3_pg" title="gudang_qc_lt_3_pg" href="" coords="1053,783,1132,783,1136,906,1050,906" shape="poly">
            <area target="" alt="ruang_cs_lt_3_pg" title="ruang_cs_lt_3_pg" href="" coords="1093,780,1136,780,1132,705,1093,705" shape="poly">
            <area target="" alt="ruang_olahraga_lt_3_pg" title="ruang_olahraga_lt_3_pg" href="" coords="813,782,931,782,931,905,813,905" shape="poly">
            <area target="" alt="office_bm_lt_3_pg" title="office_bm_lt_3_pg" href="" coords="1416,541,1507,541,1507,663,1412,667" shape="poly">
            <area target="" alt="toilet_lt_3_pg" title="toilet_lt_3_pg" href="" coords="653,784,693,784,693,845,754,845,754,784,813,784,813,900,653,900" shape="poly">
            <area target="" alt="serbaguna_ga_lt_3_pg" title="serbaguna_ga_lt_3_pg" href="" coords="734,724,734,538,848,538,848,424,931,422,934,658,872,660,870,722" shape="poly">
            <area target="" alt="laundry_lt_3_pg" title="laundry_lt_3_pg" href="" coords="314,781,314,707,375,707,375,542,213,540,213,779" shape="poly">
            <area target="" alt="gudang_kantin_lt_3_pg" title="gudang_kantin_lt_3_pg" href="" coords="313,779,419,783,419,708,313,708" shape="poly">
            <area target="" alt="ruang_cuci_piring_lt_3_pg" title="ruang_cuci_piring_lt_3_pg" href="" coords="419,708,498,708,494,783,419,783" shape="poly">
            <area target="" alt="ruang_arsip_lt_3_pg" title="ruang_arsip_lt_3_pg" href="" coords="935,727,1026,727,1022,692,1053,692,1050,664,935,668" shape="poly">
            <area target="" alt="panel_pac_lt_3_pg" title="panel_pac_lt_3_pg" href="" coords="872,723,931,723,931,664,872,664" shape="poly">
            <area target="" alt="tempat_alat_bm_lt_3_pg" title="tempat_alat_bm_lt_3_pg" href="" coords="1416,541,1534,541,1534,427,1416,423" shape="poly">
            <area target="" alt="ruang_pw_3_lt_3_pg" title="ruang_pw_3_lt_3_pg" href="" coords="734,424,849,424,849,539,734,539" shape="poly">
            <area target="" alt="ruang_ahu_lt_3_pg" title="ruang_ahu_lt_3_pg" href="" coords="211,184,336,182,336,544,213,544" shape="poly">
            <area target="" alt="ruang_ahu_lt_3_pg" title="ruang_ahu_lt_3_pg" href="" coords="936,303,1054,303,1056,182,934,182" shape="poly">
            <area target="" alt="ruang_ahu_lt_3_pg" title="ruang_ahu_lt_3_pg" href="" coords="1172,182,1295,184,1297,305,1175,305" shape="poly">
            <area target="" alt="ruang_ahu_lt_3_pg" title="ruang_ahu_lt_3_pg" href="" coords="1525,303,1654,303,1654,246,1523,246" shape="poly">
            <area target="" alt="ruang_ahu_lt_3_pg" title="ruang_ahu_lt_3_pg" href="" coords="1608,541,1657,543,1654,425,1611,425" shape="poly">
            <area target="" alt="ruang_karaoke_lt_3_pg" title="ruang_karaoke_lt_3_pg" href="" coords="612,724,734,726,734,665,616,665" shape="poly">
            <area target="" alt="ruang_skretariat_puk_lt_3_pg" title="ruang_skretariat_puk_lt_3_pg" href="" coords="515,723,618,723,614,662,515,667" shape="poly">
            <area target="" alt="ruang_ahu_lt_3_pg" title="ruang_ahu_lt_3_pg" href="" coords="1532,669,1530,564,1661,564,1659,721,1560,721,1560,667" shape="poly">
            <area target="" alt="outdoor_ahu_lt_3_pg" title="outdoor_ahu_lt_3_pg" href="" coords="450,547,568,547,568,661,732,659,728,418,452,418" shape="poly">
            <area target="" alt="outdoor_fbd_lt_3_pg" title="outdoor_fbd_lt_3_pg" href="" coords="1297,305,1473,301,1475,244,1652,242,1652,185,1293,185" shape="poly">
            <area target="" alt="outdoor_fbd_lt_3_pg" title="outdoor_fbd_lt_3_pg" href="" coords="815,303,813,239,721,239,723,217,693,215,693,182,931,184,934,303" shape="poly">
            <area target="" alt="ruang_cip_liquid_2_lt_3_pg" title="ruang_cip_liquid_2_lt_3_pg" href="" coords="572,298,623,300,625,263,693,263,693,182,574,182" shape="poly">
            <area target="" alt="ruang_cip_liquid_3_lt_3_pg" title="ruang_cip_liquid_3_lt_3_pg" href="" coords="697,343,690,220,717,218,719,240,813,242,815,347" shape="poly">
            <area target="" alt="steam_skid_lt_3_pg" title="steam_skid_lt_3_pg" href="" coords="458,350,671,352,671,302,688,304,688,267,623,265,625,298,458,300" shape="poly">
            <area target="" alt="outdoor_ahu_lt_3_pg" title="outdoor_ahu_lt_3_pg" href="" coords="934,659,1170,663,1170,585,1286,587,1291,420,934,418" shape="poly">
            <area target="" alt="ruang_softwater_lt_3_pg" title="ruang_softwater_lt_3_pg" href="" coords="401,302,456,302,454,181,404,181" shape="poly">
            <area target="" alt="ruang_pw_2_lt_3_pg" title="ruang_pw_2_lt_3_pg" href="" coords="456,301,574,299,572,183,456,181" shape="poly">
            <area target="" alt="outdoor_ahu_lt_3_pg" title="outdoor_ahu_lt_3_pg" href="" coords="1683,1379,1779,1379,1779,1507,1685,1507" shape="poly">
            <area target="" alt="outdoor_ahu_lt_3_pg" title="outdoor_ahu_lt_3_pg" href="" coords="1689,1143,1788,1141,1790,907,1692,902" shape="poly">
            <area target="" alt="workshop_bm_lt_3_pg" title="workshop_bm_lt_3_pg" href="" coords="1687,901,1790,904,1788,794,1692,796" shape="poly">
            <area target="" alt="outdoor_fbd_lt_3_pg" title="outdoor_fbd_lt_3_pg" href="" coords="1054,305,1177,303,1175,183,1059,183" shape="poly">
            <area target="" alt="chiller_ac_lt_3_pg" title="chiller_ac_lt_3_pg" href="" coords="1374,385,1457,387,1457,334,1374,334" shape="poly">
            <area target="" alt="gudang_bm_lt_3_pg" title="gudang_bm_lt_3_pg" href="" coords="" shape="poly">
            <area target="" alt="ruang_compressor_lt_3_pg" title="ruang_compressor_lt_3_pg" href="" coords="1652,421,1775,423,1775,546,1657,543" shape="poly">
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
