@props(['items'])

<section id="top" class="relative bg-[color:var(--color-cafe-oscuro)] text-white" x-data="{
    current: 0,
    total: {{ $items->count() }},
    intervalId: null,
    start() {
        if (this.total <= 1) return;
        this.intervalId = setInterval(() => {
            this.next();
        }, 6000);
    },
    stop() {
        if (this.intervalId) clearInterval(this.intervalId);
    },
    next() {
        this.current = (this.current + 1) % this.total;
    },
    prev() {
        this.current = (this.current - 1 + this.total) % this.total;
    },
}"
    x-init="start()">
    {{-- Fondo con degradado + overlay rosa muy tenue --}}
    <div class="absolute inset-0">
        <div
            class="w-full h-full bg-gradient-to-br from-[color:var(--color-cafe)] via-[color:var(--color-verde)]/80 to-[color:var(--color-rosa-suave)]/60">
        </div>
    </div>

    <div
        class="relative max-w-6xl mx-auto px-4 py-16 md:py-24 lg:py-28 flex flex-col md:flex-row md:items-center gap-10">
        {{-- Texto principal del slide --}}
        <div class="md:w-1/2 space-y-5">
            @forelse($items as $index => $item)
                <div x-show="current === {{ $index }}" x-transition.opacity.duration.600ms class="space-y-5">
                    @if ($item->subtitle)
                        <p
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[color:var(--color-rosa-suave)]/90 text-[color:var(--color-cafe-oscuro)]">
                            {{ $item->subtitle }}
                        </p>
                    @endif

                    @if ($item->title)
                        <h1 class="text-3xl md:text-4xl lg:text-5xl font-semibold leading-tight">
                            {{ $item->title }}
                        </h1>
                    @endif

                    @if ($item->button_label && $item->button_url)
                        <div class="pt-2">
                            <a href="{{ $item->button_url }}"
                                class="inline-flex items-center rounded-full px-6 py-2.5 text-sm font-semibold bg-white text-[color:var(--color-cafe)] hover:bg-[color:var(--color-rosa-suave)] hover:text-[color:var(--color-cafe-oscuro)] transition-colors shadow-sm">
                                {{ $item->button_label }}
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div>
                    <p
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[color:var(--color-rosa-suave)]/90 text-[color:var(--color-cafe-oscuro)]">
                        Parcela Nonguen
                    </p>
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-semibold leading-tight mt-3">
                        Sabores que celebran tus momentos
                    </h1>
                    <p class="mt-4 text-sm md:text-base text-rose-50/90 max-w-md">
                        Configura tus slides desde el panel de administración para mostrar aquí tus eventos y
                        propuestas.
                    </p>
                </div>
            @endforelse
        </div>

        {{-- Imagen del slide --}}
        <div class="md:w-1/2">
            <div
                class="relative aspect-[4/3] md:aspect-[5/4] rounded-3xl overflow-hidden shadow-xl border border-white/10 bg-black/20">
                @foreach ($items as $index => $item)
                    @if ($item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}"
                            alt="{{ $item->title ?? 'Slide ' . ($index + 1) }}"
                            class="absolute inset-0 w-full h-full object-cover" x-show="current === {{ $index }}"
                            x-transition.opacity.duration.600ms>
                    @endif
                @endforeach

                {{-- Overlay suave para lectura --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
            </div>
        </div>
    </div>

    {{-- Controles / bullets --}}
    @if ($items->count() > 1)
        <div class="relative max-w-6xl mx-auto px-4 pb-10 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button type="button"
                    class="h-9 w-9 rounded-full bg-white/90 text-[color:var(--color-cafe)] flex items-center justify-center shadow hover:bg-[color:var(--color-rosa-suave)]"
                    @click="stop(); prev(); start();">
                    ‹
                </button>
                <button type="button"
                    class="h-9 w-9 rounded-full bg-white/90 text-[color:var(--color-cafe)] flex items-center justify-center shadow hover:bg-[color:var(--color-rosa-suave)]"
                    @click="stop(); next(); start();">
                    ›
                </button>
            </div>

            <div class="flex items-center gap-2">
                @foreach ($items as $index => $item)
                    <button type="button" class="h-2.5 rounded-full transition-all"
                        :class="current === {{ $index }} ?
                            'w-6 bg-white' :
                            'w-2.5 bg-white/50'"
                        @click="stop(); current = {{ $index }}; start();"></button>
                @endforeach
            </div>
        </div>
    @endif
</section>
