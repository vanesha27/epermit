<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    @vite('resources/css/loginDivAnimation.css')
    <title>Login</title>
    <!-- Flowbite -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
    @vite('resources/js/login.js')

    @if (session('status'))
        <meta name="login-status" content="{{ session('status') }}">
    @endif

    <style>
        @keyframes modalPop {
            0% { opacity: 0; transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }
        
        .animate-modal-pop {
            animation: modalPop 0.3s ease-out forwards;
        }
    
        .modal-backdrop-enter {
            animation: fadeIn 0.2s ease-out forwards;
        }
    
        .modal-backdrop-leave {
            animation: fadeOut 0.2s ease-out forwards;
        }
    
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    
        /* Tambahkan transisi untuk modal */
        #successModal, #errorModal {
            transition: opacity 0.2s ease-out;
        }
    </style>
</head>

<!-- component -->

<body class=" bg-gray-300 h-full flex flex-col min-h-screen">
    <!-- Container -->
    <div class="container flex-grow mx-auto">
        <div class="flex justify-center px-6 mb-32">
            <!-- Row -->
            <div id="loginDiv" class="w-full xl:w-3/4 lg:w-11/12 flex div-animasi">
                <!-- Col -->
                <div
                    class="w-full h-auto bg-gray-400 hidden lg:block lg:w-5/12 bg-cover rounded-l-lg bg-[url('/public/assets/background.jpg')]">
                </div>
                <!-- Col -->
                <div class="w-full lg:w-7/12 bg-white lg:rounded-lg">
                    <h3 class=" text-gray-800 pt-4 text-2xl text-center">E-Permit Login</h3>
                    <form class="px-8 pt-6 pb-8 mb-4" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="block mb-2 text-sm font-bold text-gray-800" for="email">
                                Username
                            </label>
                            <input
                                class="w-full px-3 py-2 mb-3 text-sm leading-tight text-gray-700 border rounded-lg shadow appearance-none focus:outline-none focus:shadow-outline"
                                id="username" type="text" name="username" placeholder="username" required />
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 text-sm font-bold text-gray-800" for="password">
                                Password
                            </label>
                            <input
                                class="w-full px-3 py-2 mb-3 text-sm leading-tight text-gray-700 border rounded-lg shadow appearance-none focus:outline-none focus:shadow-outline"
                                id="password" type="password" name="password" placeholder="Password" required />
                        </div>



                        <br><br>

                        <div class="mb-6 text-center">
                            <a href="welcome">
                                <button id=" loginButton"
                                    class="w-full px-4 py-2 font-bold text-white bg-blue-500 rounded-full hover:bg-blue-700 focus:outline-none focus:shadow-outline"
                                    type="submit">
                                    Login
                                </button>
                            </a>
                        </div>
                        <hr class="mb-6 border-t" />
                        <div class="text-center">
                            <a class="inline-block text-sm text-blue-500 align-baseline hover:text-blue-800"
                                href="createAccount">
                                Belum punya akun? Buat akun baru disini.
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Success -->
<div id="successModal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50">
    <div class="grid place-items-center min-h-screen">
        <div class="relative w-full max-w-md px-4">
            <div class="relative bg-white rounded-lg shadow animate-modal-pop">
                <div class="p-6 text-center">
                    <div class="flex justify-center mb-4">
                        <svg class="w-20 h-20 text-green-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="mb-2 text-xl font-bold text-gray-900">Login Berhasil!</h3>
                    <p class="mb-4 text-gray-500">Anda akan dialihkan dalam beberapa detik...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Error -->
<div id="errorModal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50">
    <div class="grid place-items-center min-h-screen">
        <div class="relative w-full max-w-md px-4">
            <div class="relative bg-white rounded-lg shadow animate-modal-pop">
                <div class="p-6 text-center">
                    <div class="flex justify-center mb-4">
                        <svg class="w-20 h-20 text-red-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="mb-2 text-xl font-bold text-gray-900">Login Gagal!</h3>
                    <p class="mb-4 text-gray-500">Username atau Password salah!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Backdrop -->
<div id="modal-backdrop" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity"></div>
</body>

<x-footer />

</html>
