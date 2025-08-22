<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Access Denied</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
</head>
<body>
    <section class="bg-white min-h-screen">
        <div class="py-8 px-4 mx-auto my-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto items-center max-w-screen-sm text-center">
                <img src="{{ asset('assets/security.png') }}" class="mb-4 mx-auto w-full h-auto">
                <p class="mb-4 text-3xl tracking-tight font-bold text-gray-900 md:text-4xl ">Akses Ditolak!</p>
                <p class="mb-4 text-lg font-light text-gray-500 ">Maaf, Sepertinya anda mengakses halaman yang salah. </p>
            </div>   
        </div>
    </section>
</body>

<x-footer/>

</html>