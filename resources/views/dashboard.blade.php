<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <!-- Flowbite -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    @vite('resources/js/donutChart.js')
    @vite('resources/js/lineChart.js')
    <title>Welcome to E-Permit</title>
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


    <div class=" sm:ms-64 mt-20 p-4">
        <!-- Header -->
        <header
            class="flex justify-between items-center mb-4 bg-white py-3 px-6 rounded-lg shadow-md border border-gray-200">
            <h1 class="text-lg md:text-xl lg:text-2xl font-semibold text-gray-700 tracking-wide">
                Welcome to <span class="font-bold text-gray-900">E-Permit Bintang Toedjoe !</span>
            </h1>
            <div class="text-sm md:text-base font-medium text-gray-600">
                {{ Auth::user()->nama_depan }} {{ Auth::user()->nama_belakang }}
            </div>
        </header>

        <div
            class="flex justify-center items-center text-center mb-4 bg-white p-4 rounded-xl shadow-md border border-gray-200">
            <h1 class="text-xl md:text-2xl lg:text-3xl font-semibold text-gray-700 tracking-wide">
                <span class="font-bold text-gray-900">{{ date('Y') }}</span> Data Card
            </h1>
        </div>

        <!-- Filter -->
        <div class=" md:flex gap-2">
            <div class=" flex-auto bg-white mb-4 px-4 pt-2 pb-4 rounded flex flex-wrap justify-center">
                <form method="GET" action="{{ route('dashboard') }}"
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
            </div>


            <div class="flex flex-wrap gap-2 md:flex-col justify-center mb-4">
                <div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md me-4 w-full">
                        Apply Filters
                    </button>
                </div>
                <div>
                    <button type="button" onclick="window.location.href='/welcome'"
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
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-12">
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


    </div>

</body>
<x-copyright />
</html>
