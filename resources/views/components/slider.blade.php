<section id="top" x-data="{
    total: {{ max($items->count(), 1) }},
    active: 0,
    interval: null,

    next() {
        if (this.total < 2) return;
        this.active = (this.active + 1) % this.total;
    },

    start() {
        if (this.total < 2 || this.interval) return;
        this.interval = setInterval(() => this.next(), 2000); // tiempo entre fotos
    },

    stop() {
        if (!this.interval) return;
        clearInterval(this.interval);
        this.interval = null;
    },
}" x-init="start()" @mouseenter="stop()" @mouseleave="start()"
    class="w-full">

    <div class="relative w-full h-[55vh] sm:h-[65vh] lg:h-[85vh] overflow-hidden">

        @forelse ($items as $index => $slide)
            {{-- SLIDE --}}
            <div x-show="active === {{ $index }}" x-transition.opacity.duration.1400ms class="absolute inset-0">

                {{-- Imagen --}}
                <img src="{{ Storage::url($slide->image_path) }}" alt="{{ $slide->title }}"
                    class="w-full h-full object-cover">

                {{-- Overlay suave --}}
                <div
                    class="absolute inset-0 bg-gradient-to-r
                            from-black/55 via-black/30 to-black/10">
                </div>

                {{-- TEXTO --}}
                <div class="absolute inset-0 flex flex-col justify-center pl-8 sm:pl-12 lg:pl-20 z-20">

                    {{-- TÍTULO --}}
                    @if ($slide->title)
                        <h2 class="text-white font-bold text-3xl sm:text-4xl lg:text-6xl leading-tight
                                   opacity-0 translate-y-6 transition-all duration-1000"
                            :class="active === {{ $index }} ? 'opacity-100 translate-y-0' : ''">
                            {{ $slide->title }}
                        </h2>
                    @endif

                    {{-- SUBTÍTULO --}}
                    @if ($slide->subtitle)
                        <p class="text-white/90 text-lg sm:text-xl lg:text-2xl mt-4 max-w-xl
                                   opacity-0 translate-y-6 transition-all duration-1000 delay-150"
                            :class="active === {{ $index }} ? 'opacity-100 translate-y-0' : ''">
                            {{ $slide->subtitle }}
                        </p>
                    @endif

                    {{-- BOTÓN --}}
                    {{-- @if ($slide->button_url)
                        <a href="{{ $slide->button_url }}"
                            class="mt-6 inline-flex items-center rounded-full px-6 py-2 text-lg font-semibold
                                  text-white bg-[var(--color-verde)]
                                  hover:bg-[var(--color-verde-suave)] transition-colors
                                  opacity-0 translate-y-6 transition-all duration-1000 delay-300"
                            :class="active === {{ $index }} ? 'opacity-100 translate-y-0' : ''">
                            {{ $slide->button_label }}
                        </a>
                    @endif --}}
                </div>
            </div>

        @empty
            {{-- SLIDE DEFAULT --}}
            <div class="absolute inset-0 bg-[var(--color-verde)] flex items-center justify-center text-white">
                Sin imágenes configuradas.
            </div>
        @endforelse

        {{-- SIN flechas --}}
        {{-- SIN dots --}}
        {{-- SIN barra verde --}}
    </div>
</section>
