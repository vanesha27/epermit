<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Account Request Success</title>
    @vite('resources/css/app.css')
    @vite('resources/css/animationSuccess.css')
    @vite('resources/css/animationFailed.css')
    @vite('resources/css/animationWaiting.css')
</head>
<body class="bg-gray-300">

    {{-- INI JIKA AKUN REQUEST BERHASIL --}}
    <div class="flex justify-center items-center mx-auto min-h-screen">
        <div class="relative p-8 w-full max-w-xl top-1/2 md:top-1/4 transform -translate-y-1/2 md:-translate-y-1/4">
            <!-- Modal content -->
            <div class="relative p-4 text-center bg-white rounded-lg shadow">
                <div class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900 p-2 flex items-center justify-center mx-auto mb-3.5">
                    <svg
                        class="w-8 h-8 text-green-500 dark:text-green-400 animate-check"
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
                            d="M9 12l2 2 4-4"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="check"
                        ></path>
                    </svg>
                    <span class="sr-only">Success</span>
                </div>
                <p class="text-lg font-semibold text-gray-900 dark:text-white">
                    Pembuatan permintaan akun berhasil.
                </p>
                <p class="text-sm text-gray-900 dark:text-white">
                    Harap konfirmasi ke HSE dan tunggu untuk mendapatkan akses ke
                    sistem.
                </p>
                <p class="mb-8 text-sm text-gray-900 dark:text-white">
                    Terima Kasih
                </p>
                <a
                    href="login"
                    class="py-2 px-3 text-sm font-medium text-center text-white rounded-lg bg-blue-500 hover:bg-primary-700 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:focus:ring-primary-900"
                >
                    Continue
                </a>
            </div>
        </div>
    </div>
</body>

</html>