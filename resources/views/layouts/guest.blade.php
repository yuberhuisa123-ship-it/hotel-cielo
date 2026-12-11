
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Hotel Cielo | Sistema de Gestión</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen flex items-center justify-center p-4 sm:p-8"
         style="background: #f4f1f8;">

        <div class="w-full max-w-5xl grid grid-cols-1 md:grid-cols-2 overflow-hidden rounded-3xl shadow-2xl bg-white">

            <!-- Panel de identidad -->
            <section class="relative flex flex-col justify-between p-10 sm:p-14 text-white"
                     style="background: linear-gradient(145deg, #321052, #581c87, #7e22ce); min-height: 550px;">

                <div>
                    <p class="text-sm uppercase tracking-widest"
                       style="color: #d8b4fe;">
                        Bienvenido a
                    </p>

                    <h1 class="mt-4 text-4xl sm:text-5xl font-bold tracking-wide">
                        HOTEL<br>CIELO
                    </h1>

                    <div class="mt-6 w-16 h-1 rounded-full"
                         style="background: #d8b4fe;"></div>

                    <p class="mt-6 text-base leading-7"
                       style="color: #ede9fe;">
                        Administración, organización y control de los servicios hoteleros en un solo lugar.
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium">
                        Sistema de Gestión Hotelera
                    </p>

                    <p class="mt-2 text-xs"
                       style="color: #d8b4fe;">
                        Espinar · Cusco · Perú
                    </p>
                </div>

            </section>

            <!-- Panel del formulario -->
            <main class="flex flex-col justify-center px-7 py-12 sm:px-12 md:px-14">

                {{ $slot }}

            </main>

        </div>

    </div>

</body>
</html>
