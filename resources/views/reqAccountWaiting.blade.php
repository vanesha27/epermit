<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Account Request Is On Proccess</title>
    @vite('resources/css/app.css')
    @vite('resources/css/animationWaiting.css')
</head>
<body class="bg-gray-300">

    {{-- INI JIKA AKUN REQUEST SUDAH ADA --}}
    <div class="flex justify-center items-center mx-auto min-h-screen">
        <div class="relative p-8 w-full max-w-xl top-1/2 md:top-1/4 transform -translate-y-1/2 md:-translate-y-1/4">
            <!-- Modal content -->
            <div class="relative p-4 text-center bg-white rounded-lg shadow">
                <div class="w-12 h-12 rounded-full bg-yellow-100 dark:bg-yellow-900 p-2 flex items-center justify-center mx-auto mb-3.5">
                    <svg
                        class="w-8 h-8 text-yellow-500 dark:text-yellow-400 animate-spin"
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
                            d="M12 6v6h6"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="hour-hand"
                        ></path>
                        <path
                            d="M12 12l-4 4"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="minute-hand"
                        ></path>
                    </svg>
                    <span class="sr-only">Loading</span>
                </div>
                <p class="text-lg font-semibold text-gray-900 dark:text-white">
                    Pembuatan akun Anda sedang menunggu konfirmasi.
                </p>
                <p class="text-sm text-gray-900 dark:text-white">
                    Harap tunggu HSE mengkonfirmasi akun anda untuk akses lebih lanjut.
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