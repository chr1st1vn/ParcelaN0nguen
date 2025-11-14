@props([])

<header x-data="{ open: false, scrolled: false }" x-init="window.addEventListener('scroll', () => {
    scrolled = window.scrollY > 10;
});"
    :class="scrolled
        ?
        'fixed inset-x-0 top-0 z-40 bg-white/95 shadow-sm backdrop-blur' :
        'fixed inset-x-0 top-0 z-40 bg-transparent'">
    <nav class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between transition-colors duration-300">
        {{-- Logo / Nombre --}}
        <a href="#top" class="flex items-center gap-2">
            {{-- Si luego tienes logo, va aquí --}}
            <div
                class="h-9 w-9 rounded-full bg-[color:var(--color-cafe)] flex items-center justify-center text-white font-semibold">
                B
            </div>
            <div class="flex flex-col leading-tight">
                <span class="font-semibold tracking-wide text-[color:var(--color-cafe)]">
                    Parcela Nonguen
                </span>
                <span class="text-xs text-[color:var(--color-verde)]">
                    Sabores & momentos
                </span>
            </div>
        </a>

        {{-- Navegación desktop --}}
        <div class="hidden md:flex items-center gap-6 text-sm font-medium">
            <a href="#about" class="hover:text-[color:var(--color-verde)] text-slate-700">Nosotros</a>
            <a href="#portfolio" class="hover:text-[color:var(--color-verde)] text-slate-700">Portafolio</a>
            <a href="#testimonials" class="hover:text-[color:var(--color-verde)] text-slate-700">Testimonios</a>
            <a href="#faq" class="hover:text-[color:var(--color-verde)] text-slate-700">FAQ</a>
            <a href="#contact"
                class="inline-flex items-center rounded-full px-4 py-1.5 text-sm font-semibold text-white bg-[color:var(--color-verde)] hover:bg-[color:var(--color-verde-suave)] hover:text-[color:var(--color-cafe-oscuro)] transition-colors">
                Cotizar evento
            </a>
        </div>

        {{-- Botón mobile --}}
        <button type="button"
            class="md:hidden inline-flex items-center justify-center rounded-full p-2 border border-slate-300/70 bg-white/70"
            @click="open = ! open">
            <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </nav>

    {{-- Menú mobile desplegable --}}
    <div x-show="open" x-transition class="md:hidden bg-white/95 backdrop-blur border-t border-slate-200">
        <nav class="max-w-6xl mx-auto px-4 py-4 flex flex-col gap-3 text-sm font-medium">
            <a href="#about" class="text-slate-700 hover:text-[color:var(--color-verde)]"
                @click="open = false">Nosotros</a>
            <a href="#portfolio" class="text-slate-700 hover:text-[color:var(--color-verde)]"
                @click="open = false">Portafolio</a>
            <a href="#testimonials" class="text-slate-700 hover:text-[color:var(--color-verde)]"
                @click="open = false">Testimonios</a>
            <a href="#faq" class="text-slate-700 hover:text-[color:var(--color-verde)]" @click="open = false">FAQ</a>
            <a href="#contact"
                class="mt-2 inline-flex items-center justify-center rounded-full px-4 py-2 text-sm font-semibold text-white bg-[color:var(--color-verde)] hover:bg-[color:var(--color-verde-suave)] hover:text-[color:var(--color-cafe-oscuro)] transition-colors"
                @click="open = false">
                Cotizar evento
            </a>
        </nav>
    </div>
</header>

{{-- Espaciador para que el contenido no quede bajo la navbar fija --}}
<div class="h-16 md:h-20"></div>
