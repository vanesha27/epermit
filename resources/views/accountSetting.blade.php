<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Account Setting</title>
    <!-- Flowbite -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/js/repeatPassword.js')
    @vite('resources/js/ubahPassword.js')

</head>

<body class=" bg-gray-300">

    <x-header />

    <div class="bg-gray-100 shadow-xl p-8 mt-24 mx-4 md:mx-12 lg:mx-24 xl:mx-48 rounded-lg text-white">
        <h1 class="font-bold text-3xl flex items-center gap-3 text-black ms-4">
            <svg class="w-8 h-8 text-yellow-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A10.001 10.001 0 0112 2a10 10 0 0110 10 10.001 10.001 0 01-6.879 9.804M9 10h6m-3 3v6" />
            </svg>
            Account Setting
        </h1>
        <hr class="w-full mt-4 border-yellow-300">
    
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-6">
            <!-- Data User -->
            <div class="bg-white p-6 rounded-lg shadow-md text-gray-800">
                <h2 class="font-semibold text-lg text-gray-700 mb-4">Profil Pengguna</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-600 font-medium">Nama Depan</p>
                        <p class="text-gray-900 font-bold">{{ Auth::user()->nama_depan }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 font-medium">Nama Belakang</p>
                        <p class="text-gray-900 font-bold">{{ Auth::user()->nama_belakang }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 font-medium">Username</p>
                        <p class="text-gray-900 font-bold">{{ Auth::user()->username }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 font-medium">Email</p>
                        <p class="text-gray-900 font-bold break-words max-w-full">{{ Auth::user()->email }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-600 font-medium">Role</p>
                        <p class="text-gray-900 font-bold">{{ Auth::user()->role }}</p>
                    </div>
                </div>
            </div>
    
            <!-- Ubah Password -->
            <div class="bg-white shadow-md p-6 rounded-lg text-gray-800">
                <h2 class="mb-4 text-center font-bold text-gray-700">Ubah Password</h2>
                <form action="{{ route('profile.updatePassword') }}" method="POST" id="form">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700" for="password">Password Baru</label>
                        <input class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-green-300" id="password" type="password" name="password" placeholder="Masukkan Password Baru" required />
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700" for="repeat_password">Ulangi Password Baru</label>
                        <input class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-green-300" id="repeat_password" type="password" name="repeat_password" placeholder="Ulangi Password Baru" required />
                    </div>
                    <div id="password-error" class="text-red-500 text-sm hidden mb-4">Password tidak sama!</div>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-400 text-white px-4 py-2 rounded-lg transition">Simpan</button>
                    </div>
                    @if (session('success'))
                        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mt-2 mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                </form>
            </div>
        </div>
    
        <div class="mt-10 text-end">
            <a href="/welcome" class="bg-gray-900 hover:bg-gray-700 px-6 py-3 rounded-lg text-white text-sm transition">
                Kembali ke Halaman Utama
            </a>
        </div>
    </div>
    
</body>

</html>
