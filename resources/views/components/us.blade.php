@props([
    'image' => asset('images/us-parcela.webp'),
])

<section id="about" class="w-full mt-6" {{-- margen sutil para separar del slider --}} x-data="{ visible: false }" x-init="setTimeout(() => visible = true, 200)">
    <div class="relative w-full h-[60vh] sm:h-[65vh] lg:h-[80vh] overflow-hidden">

        {{-- IMAGEN FULL-WIDTH --}}
        <img src="{{ $image }}" alt="Parcela Nonguen" class="w-full h-full object-cover">

        {{-- OVERLAY PARA TEXTO (más sutil) --}}
        <div class="absolute inset-0 bg-gradient-to-r from-black/55 via-black/25 to-black/10"></div>

        {{-- CONTENEDOR DE TEXTO SOBRE LA IMAGEN --}}
        <div class="absolute inset-0 flex items-center px-4 sm:px-16 lg:px-28 xl:px-36">

            <div class="max-w-xl bg-black/30 md:bg-black/25 backdrop-blur-sm
                       text-white p-4 sm:p-6 md:p-8 rounded-2xl
                       transform transition-all duration-1000 ease-out"
                :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'">
                <h2 class="text-2xl sm:text-4xl lg:text-5xl font-semibold leading-tight mb-3 sm:mb-4">
                    Un lugar donde la naturaleza acompaña tus celebraciones
                </h2>

                <p class="text-sm sm:text-base md:text-lg leading-relaxed text-white/90">
                    Parcela Nonguen es un espacio de eventos situado en Concepción,
                    rodeado de bosque y pensado para matrimonios, celebraciones familiares
                    y encuentros corporativos. Nuestro equipo trabaja cada detalle con
                    dedicación, para que tu día especial se viva con tranquilidad, calidez
                    y profesionalismo.
                </p>
            </div>

        </div>

    </div>
</section>
