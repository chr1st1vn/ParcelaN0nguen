@if ($categories->isNotEmpty())
    <section id="faq" class="py-20 bg-white">

        <div class="text-center px-4 mb-14">
            <h2 x-reveal.delay.200 class="text-4xl font-semibold text-[var(--color-cafe)] tracking-tight">
                Preguntas frecuentes
            </h2>
            <p x-reveal.delay.400 class="mt-4 text-base text-slate-600 max-w-xl mx-auto">
                Resolvemos las dudas más comunes para que planifiques tu evento con tranquilidad.
            </p>
        </div>

        <div class="w-full flex justify-center">
            <div class="max-w-6xl w-full px-4 space-y-8">

                @foreach ($categories as $category)
                    <div x-reveal.delay.{{ $loop->iteration * 200 }}>
                        <h3 class="text-xl font-semibold text-[var(--color-verde)] mb-3">
                            {{ $category->name }}
                        </h3>

                        @foreach ($category->faqs as $faq)
                            <div x-data="{ open: false }"
                                class="border border-slate-200 rounded-2xl bg-[var(--color-marfil-suave)] p-4 mb-3">
                                <button @click="open = !open"
                                    class="w-full flex justify-between items-center text-left transition-colors duration-300">
                                    <span class="font-semibold text-[var(--color-cafe)] text-lg">
                                        {{ $faq->question }}
                                    </span>
                                    <span class="text-[var(--color-verde)] text-xl transition duration-300"
                                        :class="open ? 'rotate-90' : ''">
                                        ›
                                    </span>
                                </button>

                                <div x-show="open" x-transition:enter="transition ease-out duration-400"
                                    x-transition:enter-start="opacity-0 -translate-y-2"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    x-transition:leave="transition ease-in duration-300"
                                    x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0 -translate-y-2"
                                    class="mt-3 text-slate-600 leading-relaxed pl-1">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach

            </div>
        </div>
    </section>
@endif
