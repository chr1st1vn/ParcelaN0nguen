<!DOCTYPE html>
<html lang="es-CL">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Parcela Nonguen')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --color-verde: #25572f;
            /* verde bosque similar aal logo */
            --color-verde-suave: #3a7a44;
            /* verde un poco más claro para hover */
            --color-cafe: #3f2a1d;
            /* café cálido, casi chocolate */
            --color-rosa-suave: #f7efe5;
            /* ya no rosa fuerte, sino marfil cálido */
            --color-cafe-oscuro: #23140d;
        }


        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-[#fbf7ff] text-slate-800 antialiased">

    <div class="min-h-screen flex flex-col">
        {{-- Navbar fija arriba --}}
        <x-navbar />
        {{-- Contenido principal --}}
        <main class="flex-1 ">
            @yield('content')
            
        </main>

        {{-- Footer simple por ahora --}}
        <footer class="mt-16 border-t border-slate-200 bg-white/70 backdrop-blur">
            <div
                class="max-w-6xl mx-auto px-4 py-6 text-sm text-slate-500 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                <p>&copy; {{ date('Y') }} Parcela Nonguen. Todos los derechos reservados.</p>
                <p class="text-xs">
                    Sitio desarrollado por mi.
                </p>
            </div>
        </footer>
    </div>

</body>

</html>
