<header x-data="{ open: false, scrolled: false }" x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 10)"
    class="fixed inset-x-0 top-0 z-50 transition-all duration-300 border-b"
        :class="scrolled
            ?
            'bg-white/80 shadow-sm border-slate-200/60 backdrop-blur-sm' :
            'bg-[rgba(255,252,205,0.4)] border-transparent backdrop-blur-sm'">

    <nav class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">

        {{-- LOGO + NOMBRE --}}
        <a href="#top" class="flex items-center gap-3">
            <img src="{{ asset('images/logo-parcela.png') }}" alt="Parcela Nonguen" class="h-10 w-auto">

            <div class="leading-tight">
                <span class="font-semibold text-(var(--color-cafe) text-base tracking-wide">
                    Parcela Nonguen
                </span>
                <span class="text-xs text-(var(--color-verde) uppercase tracking-widest">
                    Eventos & Recreación
                </span>
            </div>
        </a>

        {{-- DESKTOP NAV --}}
        <div class="hidden md:flex items-center gap-6 text-sm font-medium">
            <a href="#about" class="hover:text-[var(--color-verde)] text-slate-700">Nosotros</a>
            <a href="#portfolio" class="hover:text-[var(--color-verde)] text-slate-700">Portafolio</a>
            <a href="#testimonials" class="hover:text-[var(--color-verde)] text-slate-700">Testimonios</a>
            <a href="#faq" class="hover:text-[var(--color-verde)] text-slate-700">FAQ</a>

            <a href="#contact"
                class="inline-flex items-center rounded-full px-4 py-1.5 text-sm font-semibold
                       text-white bg-[var(--color-verde)]
                       hover:bg-[var(--color-verde-suave)] transition-colors">
                Cotizar evento
            </a>
        </div>

        {{-- MOBILE TOGGLE --}}
        <button @click="open = !open"
            class="md:hidden p-2 rounded-lg border border-slate-300 bg-white/80 backdrop-blur-sm">
            <svg x-show="!open" class="h-5 w-5" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg x-show="open" class="h-5 w-5" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </nav>

    {{-- MOBILE MENU --}}
    <div x-show="open" x-transition class="md:hidden bg-white/95 border-t border-slate-200 backdrop-blur-md">
        <nav class="max-w-6xl mx-auto px-4 py-4 flex flex-col gap-3 text-sm font-medium">
            <a href="#about" @click="open = false" class="hover:text-[var(--color-verde)]">Nosotros</a>
            <a href="#portfolio" @click="open = false" class="hover:text-[var(--color-verde)]">Portafolio</a>
            <a href="#testimonials" @click="open = false" class="hover:text-[var(--color-verde)]">Testimonios</a>
            <a href="#faq" @click="open = false" class="hover:text-[var(--color-verde)]">FAQ</a>

            <a href="#contact" @click="open = false"
                class="mt-2 inline-flex justify-center rounded-full px-4 py-2 text-white
                       bg-[var(--color-verde)] hover:bg-[var(--color-verde-suave)]">
                Cotizar evento
            </a>
        </nav>
    </div>
</header>
