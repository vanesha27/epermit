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
    @vite('resources/js/donutChart.js')
    @vite('resources/js/lineChart.js')
    <title>Dashboard</title>
</head>

<body class=" bg-gray-300">

    <x-header />

    <x-sidebar />

    @if (session('password_warning'))
        <div id="password-alert"
            class="fixed bottom-5 right-5 bg-yellow-50 text-yellow-700 px-6 py-3 rounded-lg shadow-lg flex items-center z-50 w-[90%] md:w-auto border-l-4 border-yellow-400 
        transform translate-x-[120%] opacity-0 transition-all duration-500 ease-in-out will-change-transform">
            <span class="mr-4 font-medium">⚠️ Anda masih menggunakan password default, segera ganti password anda <a
                    href="/profile" class=" underline">disini</a> !!!</span>
            <button onclick="closeAlert()" class="ml-auto text-yellow-700 hover:text-red-500 transition">
                ❌
            </button>
            <div id="progress-bar" class="absolute bottom-0 left-0 bg-yellow-400 h-1 w-full transition-all"></div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let alertBox = document.getElementById("password-alert");

                // Tambahkan delay kecil agar animasi smooth
                setTimeout(() => {
                    alertBox.classList.remove("translate-x-[120%]", "opacity-0");
                    alertBox.classList.add("translate-x-0", "opacity-100");
                }, 100);
            });

            function closeAlert() {
                let alertBox = document.getElementById("password-alert");
                alertBox.classList.add("translate-x-[120%]", "opacity-0"); // Animasi keluar
                setTimeout(() => alertBox.remove(), 500); // Hapus setelah animasi selesai
            }

            setTimeout(() => {
                closeAlert();
            }, 10000);

            let progressBar = document.getElementById("progress-bar");
            let width = 100;
            let interval = setInterval(() => {
                width -= 1;
                progressBar.style.width = width + "%";
                if (width <= 0) clearInterval(interval);
            }, 100);
        </script>
    @endif


    <div class=" sm:ms-64 mt-20 p-4 ">
        <!-- Header -->
        <header class=" flex justify-center text-center mb-4 bg-white p-4 rounded-lg">
            <h1 class="text-4xl font-bold">DASHBOARD E-PERMIT</h1>
        </header>

        <!-- Filter -->
        <div class=" md:flex gap-2">
            <div class=" flex-auto bg-white mb-4 px-4 pt-2 pb-4 rounded flex flex-wrap justify-center">
                <form method="GET" action="{{ route('dashboardDetail') }}"
                    class="w-full flex flex-wrap justify-center gap-4">
                    <!-- Filter Lokasi Site -->
                    <div class="flex-1 relative md:w-1/3">
                        <label for="siteFilter" class="text-sm font-medium text-gray-900 dark:text-gray-300">Select
                            Site</label>
                        <div class="relative">
                            <button type="button" class="w-full p-2 border border-gray-300 rounded-md bg-gray-200"
                                onclick="toggleDropdown('siteDropdown')">
                                Select Site
                            </button>
                            <div id="siteDropdown"
                                class="absolute left-0 mt-2 w-full bg-white border border-gray-300 rounded-md shadow-lg hidden">
                                <div class="p-2">
                                    @foreach (['Pulogadung', 'Cikarang'] as $site)
                                        <div>
                                            <label class="flex items-center">
                                                <input type="checkbox" name="lokasi_site[]" value="{{ $site }}"
                                                    {{ in_array($site, $siteFilter ?? []) ? 'checked' : '' }}
                                                    class="mr-2">
                                                {{ $site }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Bulan -->
                    <div class="flex-1 relative md:w-1/3">
                        <label for="bulanFilter" class="text-sm font-medium text-gray-900">Select Month</label>
                        <div class="relative">
                            <button type="button" class="w-full p-2 border border-gray-300 rounded-md bg-gray-200"
                                onclick="toggleDropdown('monthDropdown')">
                                Select Month
                            </button>
                            <div id="monthDropdown"
                                class="absolute left-0 mt-2 w-full bg-white border border-gray-300 rounded-md shadow-lg hidden">
                                <div class="p-2">
                                    @for ($i = 1; $i <= 12; $i++)
                                        <div>
                                            <label class="flex items-center">
                                                <input type="checkbox" name="bulan[]" value="{{ $i }}"
                                                    {{ in_array($i, $monthFilter ?? []) ? 'checked' : '' }}
                                                    class="mr-2">
                                                {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                                            </label>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Tahun -->
                    <div class="flex-1 relative md:w-1/3">
                        <label for="tahunFilter" class="text-sm font-medium text-gray-900">Select Year</label>
                        <div class="relative">
                            <button type="button" class="w-full p-2 border border-gray-300 rounded-md bg-gray-200"
                                onclick="toggleDropdown('yearDropdown')">
                                Select Year
                            </button>
                            <div id="yearDropdown"
                                class="absolute left-0 mt-2 w-full bg-white border border-gray-300 rounded-md shadow-lg hidden">
                                <div class="p-2">
                                    @for ($i = 2024; $i <= date('Y'); $i++)
                                        <div>
                                            <label class="flex items-center">
                                                <input type="checkbox" name="tahun[]" value="{{ $i }}"
                                                    {{ in_array($i, $yearFilter ?? []) ? 'checked' : '' }}
                                                    class="mr-2">
                                                {{ $i }}
                                            </label>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
            </div>


            <div class="flex flex-wrap gap-2 md:flex-col justify-center mb-4">
                <div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md me-4 w-full">
                        Apply Filters
                    </button>
                </div>
                <div>
                    <button type="button" onclick="window.location.href='/dashboardDetail'"
                        class="bg-gray-500 text-white px-4 py-2 rounded-md w-full flex items-center justify-center md:justify-end">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 me-2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Clear Filters
                    </button>
                </div>
            </div>


            </form>
        </div>


        <script>
            function toggleDropdown(id) {
                const dropdown = document.getElementById(id);
                dropdown.classList.toggle('hidden');
            }
        </script>

        {{-- Card Summary --}}
        <div class="bg-white p-4 mb-4 rounded-2xl shadow-md">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" id="statusCards">

                {{-- Pending --}}
                <div
                    class="status-card bg-yellow-100 text-yellow-800 p-4 rounded-2xl text-center flex flex-col items-center shadow-sm h-44 transition-transform duration-200 hover:scale-105 hover:shadow-lg">
                    <div class="grid items-center w-full h-1/2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-12">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <div class="w-full h-1/2">
                        <h2 class="text-lg font-semibold">Pending</h2>
                        <p class="text-2xl font-bold">{{ $pendingCount }}</p>
                    </div>
                </div>

                {{-- Approved --}}
                <div
                    class="status-card bg-green-100 text-green-800 p-4 rounded-2xl text-center flex flex-col items-center shadow-sm h-44 transition-transform duration-200 hover:scale-105 hover:shadow-lg">
                    <div class="grid items-center w-full h-1/2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-12">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <div class="w-full h-1/2">
                        <h2 class="text-lg font-semibold">Approved</h2>
                        <p class="text-2xl font-bold">{{ $approvedCount }}</p>
                    </div>
                </div>

                {{-- Rejected --}}
                <div
                    class="status-card bg-red-100 text-red-800 p-4 rounded-2xl text-center flex flex-col items-center shadow-sm h-44 transition-transform duration-200 hover:scale-105 hover:shadow-lg">
                    <div class="grid items-center w-full h-1/2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-12">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <div class="w-full h-1/2">
                        <h2 class="text-lg font-semibold">Rejected</h2>
                        <p class="text-2xl font-bold">{{ $rejectedCount }}</p>
                    </div>
                </div>

                {{-- On-Progress --}}
                <div
                    class="status-card bg-blue-100 text-blue-800 p-4 rounded-2xl text-center flex flex-col items-center shadow-sm h-44 transition-transform duration-200 hover:scale-105 hover:shadow-lg">
                    <div class="grid items-center w-full h-1/2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-12">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 0 1-3 3m3-3a3 3 0 0 0-3-3m3 3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <div class="w-full h-1/2">
                        <h2 class="text-lg font-semibold">On Progress Work</h2>
                        <p class="text-2xl font-bold">{{ $onProgressCount }}</p>
                    </div>
                </div>

                {{-- Done Work --}}
                <div
                    class="status-card bg-purple-100 text-purple-800 p-4 rounded-2xl text-center flex flex-col items-center shadow-sm h-44 transition-transform duration-200 hover:scale-105 hover:shadow-lg">
                    <div class="grid items-center w-full h-1/2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-12">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <div class="w-full h-1/2">
                        <h2 class="text-lg font-semibold">Done Work</h2>
                        <p class="text-2xl font-bold">{{ $doneWorkCount }}</p>
                    </div>
                </div>

                {{-- Total --}}
                <div
                    class="status-card bg-cyan-100 text-cyan-800 p-4 rounded-2xl text-center flex flex-col items-center shadow-sm h-44 transition-transform duration-200 hover:scale-105 hover:shadow-lg">
                    <div class="grid items-center w-full h-1/2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-12">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 6.878V6a2.25 2.25 0 0 1 2.25-2.25h7.5A2.25 2.25 0 0 1 18 6v.878m-12 0c.235-.083.487-.128.75-.128h10.5c.263 0 .515.045.75.128m-12 0A2.25 2.25 0 0 0 4.5 9v.878m13.5-3A2.25 2.25 0 0 1 19.5 9v.878m0 0a2.246 2.246 0 0 0-.75-.128H5.25c-.263 0-.515.045-.75.128m15 0A2.25 2.25 0 0 1 21 12v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6c0-.98.626-1.813 1.5-2.122" />
                        </svg>
                    </div>
                    <div class="w-full h-1/2">
                        <h2 class="text-lg font-semibold">Total</h2>
                        <p class="text-2xl font-bold">
                            {{ $pendingCount + $approvedCount + $rejectedCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 mb-4 rounded-lg shadow-lg">
            <div class="text-black text-center py-3 rounded-t-lg">
                <h2 class="text-xl font-bold">Top 3 Contractor 🏆</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="p-3 text-left">Contractor Name</th>
                            <th class="p-3 text-center">Number of Permits</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($topContractors as $index => $contractor)
                            <tr class="border-b hover:bg-gray-100 transition">
                                <td class="p-3 flex items-center gap-2">
                                    @if ($index == 0)
                                        <span class="text-yellow-500">🥇</span>
                                    @elseif ($index == 1)
                                        <span class="text-gray-500">🥈</span>
                                    @elseif ($index == 2)
                                        <span class="text-orange-500">🥉</span>
                                    @endif
                                    {{ $contractor->nama_kontraktor }}
                                </td>
                                <td class="p-3 text-center">
                                    <span
                                        class="px-3 py-1 rounded-lg text-sm font-medium 
                                        {{ $index == 0 ? 'bg-yellow-100 text-yellow-700' : ($index == 1 ? 'bg-gray-100 text-gray-700' : 'bg-orange-100 text-orange-700') }}">
                                        {{ $contractor->jumlah }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <!-- Donut Chart Placeholder -->
            <div class="bg-white rounded-lg flex justify-center">

                <div class=" w-full bg-white rounded-lg shadow p-4 md:p-6">

                    <div class="flex justify-between mb-3">
                        <div class="flex justify-center items-center">
                            <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white pe-1">Permit Status
                            </h5>
                        </div>

                    </div>

                    <!-- Donut Chart -->
                    <div class="py-6" id="donut-chart"></div>
                </div>

            </div>

            <div class="bg-white rounded-lg flex justify-center">

                <div class=" w-full bg-white rounded-lg shadow dark:bg-gray-800 p-4 md:p-6">

                    <div class="flex justify-between mb-3">
                        <div class="flex justify-center items-center">
                            <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white pe-1">Work Status
                            </h5>
                        </div>
                    </div>

                    <!-- Donut Chart -->
                    <div class="py-6" id="work-donut-chart"></div>
                </div>
            </div>

            <script>
                const chartData = @json($chartData);
            </script>

        </div>

        {{-- LINE CHARTS --}}
        <div class=" bg-white p-4 mb-4 rounded-lg">

            <div class="max-w w-full bg-white rounded-lg shadow dark:bg-gray-800">
                <div id="labels-chart" class="px-2.5"></div>
                <div
                    class="grid grid-cols-1 items-center border-gray-200 border-t dark:border-gray-700 justify-between mt-5 p-4 md:p-6 pt-0 md:pt-0">
                </div>
            </div>

        </div>

        <script>
            const lineChartData = @json($lineChartData);
            const lineChartCategories = @json($lineChartCategories);
        </script>

        <!-- Table Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Table Placeholder 1 -->
            <div class="bg-white p-4 rounded-lg">
                <h2 class="text-xl mb-4">Table Permits</h2>
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="py-4 px-3">No</th>
                                    <th scope="col" class="px-4 py-3">Nama Kontraktor</th>
                                    <th scope="col" class="px-4 py-3">Nama Pemohon</th>
                                    <th scope="col" class="px-4 py-3">Aktivitas</th>
                                    <th scope="col" class="px-4 py-3">Lokasi Site</th>
                                    <th scope="col" class="px-4 py-3 text-center">Tanggal Permohonan (YYYY/MM/DD)
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permits as $permit)
                                    <tr class="border-b dark:border-gray-700">
                                        <th scope="row"
                                            class=" px-4 py-4 font-medium text-gray-900 whitespace-nowrap">
                                            {{ ($permits->currentPage() - 1) * $permits->perPage() + $loop->iteration }}
                                        </th>
                                        <th scope="row"
                                            class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $permit->nama_kontraktor }}</th>
                                        <td class="px-4 py-3">{{ $permit->nama_pemohon }}</td>
                                        <td class="px-4 py-3">{{ $permit->aktivitas }}</td>
                                        <td class="px-4 py-3">{{ $permit->lokasi_site }}</td>
                                        <td class="px-4 py-3 text-center">{{ $permit->tanggal_permohonan }}</td>
                                        <td class="px-2 py-2 text-center ">
                                            <p
                                                class=" {{ $permit->status_permit == 0 ? 'bg-yellow-400' : ($permit->status_permit == 1 ? 'bg-green-600' : 'bg-red-600') }} text-white px-2 py-3 rounded">
                                                {{ $permit->status_permit == 0 ? 'Pending' : ($permit->status_permit == 1 ? 'Approved' : 'Rejected') }}
                                            </p>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                        aria-label="Table navigation">
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            Menampilkan
                            <span
                                class="font-semibold text-gray-900 dark:text-white">{{ $permits->firstItem() }}</span>
                            -
                            <span
                                class="font-semibold text-gray-900 dark:text-white">{{ $permits->lastItem() }}</span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $permits->total() }}</span>
                        </span>
                        <ul class="inline-flex items-stretch -space-x-px">
                            <!-- Previous Page Link -->
                            @if ($permits->onFirstPage())
                                <li>
                                    <span
                                        class="flex items-center justify-center h-full py-1.5 px-3 ml-0 text-gray-400 bg-white rounded-l-lg border border-gray-300 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-600">
                                        <span class="sr-only">Previous</span>
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </li>
                            @else
                                <li>
                                    <a href="{{ $permits->previousPageUrl() }}"
                                        class="flex items-center justify-center h-full py-1.5 px-3 ml-0 text-gray-500 bg-white rounded-l-lg border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                        <span class="sr-only">Previous</span>
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </li>
                            @endif

                            <!-- Pagination Links -->
                            @foreach ($permits->links()->elements[0] as $page => $url)
                                @if ($page == $permits->currentPage())
                                    <li>
                                        <span
                                            class="flex items-center justify-center text-sm z-10 py-2 px-3 leading-tight text-primary-600 bg-primary-50 border border-primary-300 hover:bg-primary-100 hover:text-primary-700 dark:border-gray-700 dark:bg-gray-700 dark:text-white">
                                            {{ $page }}
                                        </span>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ $url }}"
                                            class="flex items-center justify-center text-sm py-2 px-3 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                            {{ $page }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach

                            <!-- Next Page Link -->
                            @if ($permits->hasMorePages())
                                <li>
                                    <a href="{{ $permits->nextPageUrl() }}"
                                        class="flex items-center justify-center h-full py-1.5 px-3 leading-tight text-gray-500 bg-white rounded-r-lg border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                        <span class="sr-only">Next</span>
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4-4a1 1 0 01-1.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </li>
                            @else
                                <li>
                                    <span
                                        class="flex items-center justify-center h-full py-1.5 px-3 leading-tight text-gray-400 bg-white rounded-r-lg border border-gray-300 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-600">
                                        <span class="sr-only">Next</span>
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4-4a1 1 0 01-1.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>

                </div>
            </div>

            <!-- Table Placeholder 2 -->
            <div class="bg-white p-4 rounded-lg">
                <h2 class="text-xl mb-4">Table On-Progress</h2>
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="py-4 px-3">No</th>
                                    <th scope="col" class="px-4 py-3">Nama Kontraktor</th>
                                    <th scope="col" class="px-4 py-3">Nama Pemohon</th>
                                    <th scope="col" class="px-4 py-3">Aktivitas</th>
                                    <th scope="col" class="px-4 py-3">Lokasi Site</th>
                                    <th scope="col" class="px-4 py-3 text-center">Tanggal Pekerjaan Mulai
                                        (YYYY/MM/DD)
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-center">Tanggal Pekerjaan Selesai
                                        (YYYY/MM/DD)
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-center">Status Permit</th>
                                    <th scope="col" class="px-4 py-3 text-center">Status Pekerjaan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($onProgressPermits as $permit)
                                    <tr class="border-b dark:border-gray-700">
                                        <th scope="row"
                                            class=" px-4 py-4 font-medium text-gray-900 whitespace-nowrap">
                                            {{ ($onProgressPermits->currentPage() - 1) * $onProgressPermits->perPage() + $loop->iteration }}
                                        </th>
                                        <th scope="row"
                                            class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $permit->nama_kontraktor }}</th>
                                        <td class="px-4 py-3">{{ $permit->nama_pemohon }}</td>
                                        <td class="px-4 py-3">{{ $permit->aktivitas }}</td>
                                        <td class="px-4 py-3">{{ $permit->lokasi_site }}</td>
                                        <td class="px-4 py-3 text-center">{{ $permit->tanggal_pekerjaan_mulai }}</td>
                                        <td class="px-4 py-3 text-center">{{ $permit->tanggal_pekerjaan_selesai }}
                                        </td>
                                        <td class="px-2 py-2 text-center ">
                                            <p
                                                class=" {{ $permit->status_permit == 0 ? 'bg-yellow-400' : ($permit->status_permit == 1 ? 'bg-green-600' : 'bg-red-600') }} text-white px-2 py-3 rounded">
                                                {{ $permit->status_permit == 0 ? 'Pending' : ($permit->status_permit == 1 ? 'Approved' : 'Rejected') }}
                                            </p>
                                        </td>
                                        <td class=" px-2 py-2">
                                            <p
                                                class=" font-semibold bg-yellow-400 text-white rounded text-center px-2 py-3 whitespace-nowrap">
                                                On-Progress</p>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                        aria-label="Table navigation">
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            Menampilkan
                            <span
                                class="font-semibold text-gray-900 dark:text-white">{{ $onProgressPermits->firstItem() }}</span>
                            -
                            <span
                                class="font-semibold text-gray-900 dark:text-white">{{ $onProgressPermits->lastItem() }}</span>
                            dari
                            <span
                                class="font-semibold text-gray-900 dark:text-white">{{ $onProgressPermits->total() }}</span>
                        </span>
                        <ul class="inline-flex items-stretch -space-x-px">
                            <!-- Previous Page Link -->
                            @if ($onProgressPermits->onFirstPage())
                                <li>
                                    <span
                                        class="flex items-center justify-center h-full py-1.5 px-3 ml-0 text-gray-400 bg-white rounded-l-lg border border-gray-300 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-600">
                                        <span class="sr-only">Previous</span>
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </li>
                            @else
                                <li>
                                    <a href="{{ $onProgressPermits->previousPageUrl() }}"
                                        class="flex items-center justify-center h-full py-1.5 px-3 ml-0 text-gray-500 bg-white rounded-l-lg border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                        <span class="sr-only">Previous</span>
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </li>
                            @endif

                            <!-- Pagination Links -->
                            @foreach ($onProgressPermits->links()->elements[0] as $page => $url)
                                @if ($page == $onProgressPermits->currentPage())
                                    <li>
                                        <span
                                            class="flex items-center justify-center text-sm z-10 py-2 px-3 leading-tight text-primary-600 bg-primary-50 border border-primary-300 hover:bg-primary-100 hover:text-primary-700 dark:border-gray-700 dark:bg-gray-700 dark:text-white">
                                            {{ $page }}
                                        </span>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ $url }}"
                                            class="flex items-center justify-center text-sm py-2 px-3 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                            {{ $page }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach

                            <!-- Next Page Link -->
                            @if ($onProgressPermits->hasMorePages())
                                <li>
                                    <a href="{{ $onProgressPermits->nextPageUrl() }}"
                                        class="flex items-center justify-center h-full py-1.5 px-3 leading-tight text-gray-500 bg-white rounded-r-lg border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                        <span class="sr-only">Next</span>
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4-4a1 1 0 01-1.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </li>
                            @else
                                <li>
                                    <span
                                        class="flex items-center justify-center h-full py-1.5 px-3 leading-tight text-gray-400 bg-white rounded-r-lg border border-gray-300 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-600">
                                        <span class="sr-only">Next</span>
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4-4a1 1 0 01-1.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>

                </div>
            </div>
        </div>
    </div>

</body>
<x-copyright />
</html>
