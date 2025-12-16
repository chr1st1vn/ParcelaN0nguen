@props(['services'])

@if ($services->isNotEmpty())
    <section id="services" class="py-20 bg-(var(--color-marfil-suave,#fdfaf5))">
        {{-- 🔁 ANTES: max-w-6xl mx-auto px-4  → ahora full width --}}
        <div class="w-full">

            {{-- Título --}}
            {{-- <div class="mb-14 text-center px-4">
                <h2 class="text-4xl font-semibold text-[var(--color-cafe)] tracking-tight">
                    Nuestra propuesta
                </h2>
                <p class="mt-4 text-base text-slate-600 max-w-xl mx-auto">
                    Servicios diseñados para distintos tipos de eventos, en un entorno natural y acogedor.
                </p>
            </div> --}}

            {{-- SLIDER PREMIUM FULL-WIDTH --}}
            <div x-data="{
                active: 0,
                total: {{ $services->count() }},
                interval: null,
            
                next() { this.active = (this.active + 1) % this.total },
                prev() { this.active = (this.active - 1 + this.total) % this.total },
                goTo(i) { this.active = i },
            
                start() {
                    if (this.total < 2) return;
                    this.interval = setInterval(() => this.next(), 6500);
                },
                stop() {
                    clearInterval(this.interval);
                    this.interval = null;
                },
            }" x-init="start()" @mouseenter="stop()" @mouseleave="start()"
                {{-- 🔁 ANTES: max-width implícito por el contenedor padre.
                     AHORA: w-full y sin bordes redondeados para que se vea como las otras secciones full-width --}}
                class="relative w-full overflow-hidden bg-white
                       shadow-[0_8px_40px_rgba(0,0,0,0.06)] border border-slate-200/60
                       min-h-[420px]">
                @foreach ($services as $index => $service)
                    @php
                        // true en slides pares (2, 4, 6...) para invertir layout
                        $reverse = $loop->iteration % 2 === 0;
                    @endphp

                    <div x-cloak style="display:none" x-show="active === {{ $index }}"
                        x-transition:enter="transition ease-out duration-600"
                        x-transition:enter-start="opacity-0 translate-x-6"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        x-transition:leave="transition ease-in duration-400"
                        x-transition:leave-start="opacity-100 translate-x-0"
                        x-transition:leave-end="opacity-0 translate-x-6" {{-- 🔁 un poco más de padding para que respire mejor en pantallas grandes --}}
                        class="absolute inset-0 grid md:grid-cols-2 gap-10 p-10 md:p-16">
                        {{-- TEXTO (siempre primero en el HTML; en desktop alterna con order) --}}
                        <div
                            class="flex flex-col justify-center space-y-6 tracking-tight
                                   {{ $reverse ? 'md:order-2' : 'md:order-1' }}">
                            <h3 class="text-3xl font-bold text-[var(--color-cafe)] leading-tight max-w-xl">
                                {{ $service->title }}
                            </h3>

                            @if ($service->subtitle)
                                <p
                                    class="text-sm uppercase font-semibold tracking-wider text-[var(--color-verde,#2f6b37)]">
                                    {{ $service->subtitle }}
                                </p>
                            @endif

                            @if ($service->description)
                                <p class="text-slate-700 leading-relaxed text-[1.05rem] max-w-xl">
                                    {{ $service->description }}
                                </p>
                            @endif

                            @if ($service->link_url && $service->link_label)
                                <a href="{{ $service->link_url }}"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 
                                          bg-[var(--color-verde)] text-white rounded-full
                                          font-semibold text-sm
                                          hover:bg-[var(--color-verde-suave)] transition">
                                    {{ $service->link_label }}
                                    <span>↗</span>
                                </a>
                            @endif
                        </div>

                        {{-- IMAGEN (alternando lado en desktop) --}}
                        <div class="relative {{ $reverse ? 'md:order-1' : 'md:order-2' }}">
                            {{-- 🔁 sin rounded-3xl para que el borde coincida con el full-width --}}
                            <img src="{{ Storage::url($service->image_path) }}" alt="{{ $service->title }}"
                                class="absolute inset-0 w-full h-full object-cover">

                            {{-- Degradado cambia según lado de la imagen --}}
                            <div
                                class="absolute inset-0
                                {{ $reverse
                                    ? 'bg-gradient-to-r from-black/12 via-transparent to-transparent'
                                    : 'bg-gradient-to-l from-black/12 via-transparent to-transparent' }}">
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- FLECHAS MODERNAS --}}
                <div class="absolute bottom-6 left-6 flex gap-3 z-20">
                    <button type="button" @click="stop(); prev(); start();"
                        class="h-11 w-11 flex items-center justify-center rounded-full
                               bg-white/90 backdrop-blur-sm border border-slate-300
                               shadow-sm text-slate-600 hover:bg-[var(--color-verde)]
                               hover:text-white transition-all duration-300">
                        ‹
                    </button>

                    <button type="button" @click="stop(); next(); start();"
                        class="h-11 w-11 flex items-center justify-center rounded-full
                               bg-white/90 backdrop-blur-sm border border-slate-300
                               shadow-sm text-slate-600 hover:bg-[var(--color-verde)]
                               hover:text-white transition-all duration-300">
                        ›
                    </button>
                </div>

                {{-- DOTS PREMIUM --}}
                <div class="absolute bottom-6 right-6 flex items-center gap-2 z-20">
                    @foreach ($services as $index => $service)
                        <button type="button" @click="stop(); goTo({{ $index }}); start();"
                            class="h-2.5 rounded-full transition-all duration-300"
                            :class="active === {{ $index }} ?
                                'w-6 bg-[var(--color-verde)]' :
                                'w-2.5 bg-slate-300'"></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
