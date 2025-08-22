<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Edit User</title>
    <!-- Flowbite -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/js/userEdit.js')

</head>

<body class=" bg-gray-300">

    <x-header />

    <x-sidebar />

    <!-- Modal Loading -->
    <div id="loading-modal" tabindex="-1" aria-hidden="true"
        class="opacity-0 pointer-events-none z-[9999] flex fixed top-0 left-0 right-0 bottom-0 justify-center items-center w-full h-full bg-gray-500 bg-opacity-50">
        <div class="relative p-4 w-full max-w-md h-auto bg-white rounded-lg shadow-lg">
            <!-- Modal content -->
            <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                <!-- Animasi Loading -->
                <div class="flex justify-center space-x-2 mb-3.5">
                    <span class="w-3 h-3 bg-yellow-300 rounded-full animate-bounce [animation-delay:-0.3s]"></span>
                    <span class="w-3 h-3 bg-yellow-300 rounded-full animate-bounce [animation-delay:-0.15s]"></span>
                    <span class="w-3 h-3 bg-yellow-300 rounded-full animate-bounce"></span>
                    <span class="w-3 h-3 bg-yellow-300 rounded-full animate-bounce [animation-delay:0.15s]"></span>
                </div>
                <p class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    Menyimpan Perubahan, Harap Tunggu...</p>
            </div>
        </div>
    </div>

    <!-- Modal Sukses -->
    <div id="success-modal" tabindex="-1" aria-hidden="true"
        class="hidden fixed top-0 right-0 left-0 z-[9999] justify-center items-center w-full md:inset-0 h-modal md:h-full opacity-0 scale-90 transition-all duration-300">
        <div class="fixed inset-0 bg-black bg-opacity-50"></div>
        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
            <!-- Modal content -->
            <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                <div
                    class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900 p-2 flex items-center justify-center mx-auto mb-3.5">
                    <svg aria-hidden="true" class="w-8 h-8 text-green-500 dark:text-green-400" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Success</span>
                </div>
                <p class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    Perubahan User Berhasil Disimpan!</p>
            </div>
        </div>
    </div>

    <!-- Modal Error -->
    <div id="error-modal" tabindex="-1" aria-hidden="true"
        class="hidden fixed top-0 right-0 left-0 z-[9999] justify-center items-center w-full md:inset-0 h-modal md:h-full opacity-0 scale-90 transition-all duration-300">
        <div class="fixed inset-0 bg-black bg-opacity-50"></div>
        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
            <!-- Modal content -->
            <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                <div
                    class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900 p-2 flex items-center justify-center mx-auto mb-3.5">
                    <style>
                        @keyframes draw {
                            0% {
                                stroke-dashoffset: 24;
                            }

                            100% {
                                stroke-dashoffset: 0;
                            }
                        }

                        .animate-draw path {
                            animation: draw 0.5s ease-out forwards;
                        }
                    </style>
                    <svg class="w-12 h-12 text-red-500 dark:text-red-400 animate-draw" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 6L18 18" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="24"
                            stroke-dashoffset="24">
                        </path>
                        <path d="M18 6L6 18" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="24"
                            stroke-dashoffset="24">
                        </path>
                    </svg>
                    <span class="sr-only">Error</span>
                </div>
                <p class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    Gagal Menyimpan Data! Terjadi Kesalahan.</p>
            </div>
        </div>
    </div>



    {{-- USER DETAIL --}}
    <section
        class="relative overflow-x-auto shadow-md sm:rounded-lg xl:mt-24 mt-24 xl:ms-72 ms-2 xl:me-8 me-2 md:ms-72 md:me-8 mb-12 xl:mb-12 md:mb-12 rounded-lg">
        <div class="flex flex-col items-center justify-center bg-white rounded-lg shadow">
            <div class=" bg-yellow-300 p-2 w-full">
                <h2 class="text-2xl font-bold text-white text-center">Edit User</h>
            </div>
            <hr class="border-t border-gray-300 border-2 my-2 w-full">
            <div class="relative px-2 pb-4 w-full h-full md:h-auto">

                <div class="relative p-4 bg-gray-100 rounded-lg shadow sm:p-5">
                    <form id="user_edit_form" action="{{ route('user.update', $users->id) }}" method="POST">
                        @csrf
                        <div class="grid gap-4 mb-4 sm:grid-cols-2">
                            <div>
                                <input type="hidden" id="user_id" name="user_id" value="{{ $users->id }}">
                                <label for="nama_depan" class="block mb-2 text-sm font-medium text-gray-900 ">Nama
                                    Depan</label>
                                <input type="text" name="nama_depan" id="nama_depan" value="{{ $users->nama_depan }}"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400  dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            </div>
                            <div>
                                <label for="nama_belakang" class="block mb-2 text-sm font-medium text-gray-900 ">Nama
                                    Belakang</label>
                                <input type="text" name="nama_belakang" id="nama_belakang"
                                    value="{{ $users->nama_belakang }}"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400  dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            </div>
                            <div>
                                <label for="username"
                                    class="block mb-2 text-sm font-medium text-gray-900 ">Username</label>
                                <input type="text" name="username" id="username" value="{{ $users->username }}"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400  dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            </div>
                            <div>
                                <label for="role"
                                    class="block mb-2 text-sm font-medium text-gray-900 ">Role</label>
                                <select id="role" name="role"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400  dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                    <option value="{{ $users->role }}" selected>{{ $users->role }}</option>
                                    <option value="Supervisor Area">Supervisor Area</option>
                                    <option value="Manajer Area">Manajer Area</option>
                                    <option value="HSE">HSE</option>
                                    <option value="QS Manager">QS Manager</option>
                                </select>
                            </div>
                            <div>
                                <label for="email"
                                    class="block mb-2 text-sm font-medium text-gray-900 ">Email</label>
                                <input type="text" name="email" id="email" value="{{ $users->email }}"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400  dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            </div>
                        </div>
                        <div class="flex justify-between space-x-4">
                            <a href="/user"
                                class=" px-4 py-2 bg-red-500 text-white hover:bg-red-400 rounded-lg mt-4">
                                Kembali
                            </a>
                            <button type="submit" id="simpan_button"
                                class=" px-4 py-2 bg-green-500 text-white hover:bg-green-400 rounded-lg mt-4 cursor-not-allowed">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


</body>

</html>
