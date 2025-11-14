<!DOCTYPE html>
<html lang="es-CL">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Parcela Nonguen')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --color-cafe: #4A3520;     /* café principal */
            --color-cafe-oscuro: #2F2116;
            --color-verde: #3F7C4E;    /* verde del logo */
            --color-verde-suave: #8FC29A;
            --color-rosa-suave: #FCE7EF; /* rosa pastel muy tenue */
        }
    </style>
</head>
<body class="bg-[#fffaf7] text-slate-800 antialiased">

    <div class="min-h-screen flex flex-col">
        {{-- Navbar fija arriba --}}
        <x-navbar />

        {{-- Contenido principal --}}
        <main class="flex-1">
            @yield('content')
        </main>

        {{-- Footer simple por ahora --}}
        <footer class="mt-16 border-t border-slate-200 bg-white/70 backdrop-blur">
            <div class="max-w-6xl mx-auto px-4 py-6 text-sm text-slate-500 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                <p>&copy; {{ date('Y') }} Parcela Nonguen. Todos los derechos reservados.</p>
                <p class="text-xs">
                    Sitio desarrollado por mi.
                </p>
            </div>
        </footer>
    </div>

</body>
</html>
