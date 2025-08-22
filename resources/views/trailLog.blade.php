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
    <title>Trail Log</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="flex flex-col bg-gray-300">

    <x-header />

    <x-sidebar />

    <div class="p-4 sm:ml-64 mt-16">
        <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg bg-white">
            <h2 class="text-2xl font-bold mb-4">Riwayat Aktivitas</h2>

            <!-- Form Search & Filter -->
            <form method="GET" action="{{ route('history.index') }}" class="flex flex-col sm:flex-row gap-4 mb-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari user atau deskripsi..."
                    class="w-full sm:w-1/3 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

                <select name="module"
                    class="w-full sm:w-1/4 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Modul</option>
                    @foreach ($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') == $mod ? 'selected' : '' }}>
                            {{ $mod }}
                        </option>
                    @endforeach
                </select>

                <!-- Filter Action -->
                <select name="action"
                    class="w-full sm:w-1/4 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Aksi</option>
                    @foreach ($actions as $act)
                        <option value="{{ $act }}" {{ request('action') == $act ? 'selected' : '' }}>
                            {{ $act }}
                        </option>
                    @endforeach
                </select>

                <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    <a href="/history" class=" whitespace-nowrap">Clear Filter</a></button>
                <button type="submit"
                    class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">Cari</button>
            </form>

            <!-- Table -->
            <div class="overflow-x-auto rounded-lg shadow">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">User</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Action</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Deskripsi</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Module</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($histories as $index => $history)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3">
                                    {{ ($histories->currentPage() - 1) * $histories->perPage() + $index + 1 }}</td>
                                <td class="px-4 py-3">{{ $history->user_name }}</td>
                                <td class="px-4 py-3">{{ $history->action }}</td>
                                <td class="px-4 py-3">{{ $history->description }}</td>
                                <td class="px-4 py-3">{{ $history->module }}</td>
                                <td class="px-4 py-3">{{ $history->created_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-3 text-center text-gray-500">Belum ada riwayat
                                    aktivitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $histories->appends(request()->query())->links() }}
            </div>
        </div>
    </div>


</body>

</html>
