<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Account Request Failed</title>
    @vite('resources/css/app.css')
    @vite('resources/css/animationFailed.css')
</head>
<body class="bg-gray-300">
    
    {{-- INI JIKA AKUN REQUEST GAGAL --}}
    <div class="flex justify-center items-center mx-auto min-h-screen">
        <div class="relative p-8 w-full max-w-xl top-1/2 md:top-1/4 transform -translate-y-1/2 md:-translate-y-1/4">
            <!-- Modal content -->
            <div class="relative p-4 text-center bg-white rounded-lg shadow">
                <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900 p-2 flex items-center justify-center mx-auto mb-3.5">
                    <svg
                        class="w-8 h-8 text-red-500 dark:text-red-400 animate-cross"
                        fill="none"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <circle
                            cx="12"
                            cy="12"
                            r="10"
                            stroke="currentColor"
                            stroke-width="2"
                            class="circle"
                        ></circle>
                        <path
                            d="M9 9l6 6M15 9l-6 6"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="cross"
                        ></path>
                    </svg>
                    <span class="sr-only">Error</span>
                </div>
                <p class="text-lg font-semibold text-gray-900 dark:text-white">
                    Pembuatan akun gagal.
                </p>
                <p class="text-sm text-gray-900 dark:text-white">
                    Username atau Email telah terdaftar, silakan periksa kembali data Anda.
                </p>
                <p class="text-sm text-gray-900 dark:text-white">
                    Atau hubungi HSE.
                </p>
                <p class="mb-8 text-sm text-gray-900 dark:text-white">
                    Terima Kasih
                </p>
                <a
                    href="createAccount"
                    class="py-2 px-3 text-sm font-medium text-center text-white rounded-lg bg-red-500 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-900"
                >
                    Retry
                </a>
            </div>
        </div>
    </div>
</body>

</html>