@if ($testimonials->isNotEmpty())
    <section id="testimonials" class="py-20 bg-[var(--color-marfil-suave,#fdfaf5)]" x-data="testimonialCarousel({{ \Illuminate\Support\Js::from($testimonials) }})"
        x-init="init()">
        <div class="text-center px-4 mb-12">
            <h2 class="text-4xl font-semibold text-[var(--color-cafe)] tracking-tight">
                Testimonios
            </h2>
            <p class="mt-4 text-base text-slate-600 max-w-xl mx-auto">
                Experiencias reales de quienes confiaron en Parcela Nonguén para sus celebraciones.
            </p>
        </div>

        <div class="max-w-5xl mx-auto px-4">
            <div class="relative">
                {{-- Card --}}
                <div class="bg-white/90 backdrop-blur rounded-2xl border border-slate-200 shadow-sm overflow-hidden"
                    @mouseenter="pause()" @mouseleave="resume()" @touchstart.passive="pause()">
                    <div class="p-8 sm:p-10">
                        <div class="flex items-start justify-center mb-6">
                            
                        </div>

                        <div class="relative min-h-[120px] sm:min-h-[140px]">
                            <template x-for="(t, i) in items" :key="t.id">
                                <div class="absolute inset-0 transition-opacity duration-500"
                                    :class="i === active ? 'opacity-100' : 'opacity-0 pointer-events-none'">
                                    <p
                                        class="text-slate-700 italic leading-relaxed text-base sm:text-lg text-center opacity-95 line-clamp-4">
                                        <span x-text="`“${t.content}”`"></span>
                                    </p>
                                </div>
                            </template>
                        </div>



                        {{-- Autor pegado abajo --}}
                        <div class="relative mt-6 pt-4 border-t border-slate-100 min-h-[56px]">
                            <template x-for="(t, i) in items" :key="`author-${t.id}`">
                                <div class="absolute inset-0 flex justify-center transition-opacity duration-400"
                                    :class="i === active ? 'opacity-100' : 'opacity-0 pointer-events-none'">
                                    <div class="flex items-center gap-3">
                                        <template x-if="t.photo_url">
                                            <img :src="t.photo_url" :alt="t.author_name"
                                                class="w-10 h-10 rounded-full object-cover border border-slate-200 shadow-sm"
                                                loading="lazy">
                                        </template>

                                        <template x-if="!t.photo_url">
                                            <div
                                                class="w-10 h-10 rounded-full border border-slate-200 bg-white shadow-sm flex items-center justify-center">
                                                <span class="text-slate-500 font-semibold text-sm"
                                                    x-text="initials(t.author_name)"></span>
                                            </div>
                                        </template>

                                        <div class="text-center">
                                            <div class="font-semibold text-[var(--color-cafe)]" x-text="t.author_name">
                                            </div>
                                            <div class="text-sm text-slate-500 mt-0.5 line-clamp-1"
                                                x-text="metaLine(t)"></div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>


                    </div>
                </div>

                {{-- Flechas --}}
                <button type="button"
                    class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-1/2 sm:-translate-x-1/3
                       h-12 w-12 rounded-full bg-white border border-slate-200 shadow-sm
                       hover:shadow-md transition flex items-center justify-center"
                    @click="prev()" aria-label="Anterior">
                    ←
                </button>

                <button type="button"
                    class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-1/2 sm:translate-x-1/3
                       h-12 w-12 rounded-full bg-white border border-slate-200 shadow-sm
                       hover:shadow-md transition flex items-center justify-center"
                    @click="next()" aria-label="Siguiente">
                    →
                </button>
            </div>

            {{-- Dots --}}
            <div class="mt-6 flex items-center justify-center gap-2">
                <template x-for="(t, i) in items" :key="`dot-${t.id}`">
                    <button type="button" class="h-2.5 rounded-full transition-all"
                        :class="i === active ? 'w-8 bg-slate-700/70' : 'w-2.5 bg-slate-300 hover:bg-slate-400'"
                        @click="go(i)" :aria-label="`Ir al testimonio ${i + 1}`"></button>
                </template>
            </div>
        </div>

        {{-- Script Alpine (puede ir aquí o en tu app.js) --}}
        <script>
            function testimonialCarousel(items) {
                return {
                    items: items ?? [],
                    active: 0,
                    timer: null,
                    started: false,

                    init() {
                        // inicia autoplay solo cuando la sección entra en viewport
                        const el = document.getElementById('testimonials');
                        const io = new IntersectionObserver((entries) => {
                            if (entries[0]?.isIntersecting && !this.started) {
                                this.started = true;
                                this.resume();
                            }
                        }, {
                            threshold: 0.25
                        });

                        if (el) io.observe(el);

                        // navegación con teclado (opcional)
                        window.addEventListener('keydown', (e) => {
                            if (!this.started) return;
                            if (e.key === 'ArrowLeft') this.prev();
                            if (e.key === 'ArrowRight') this.next();
                        });
                    },

                    go(i) {
                        this.active = i;
                        this.pause();
                        this.resume();
                    },

                    next() {
                        if (this.items.length < 2) return;
                        this.active = (this.active + 1) % this.items.length;
                        this.pause();
                        this.resume();
                    },

                    prev() {
                        if (this.items.length < 2) return;
                        this.active = (this.active - 1 + this.items.length) % this.items.length;
                        this.pause();
                        this.resume();
                    },

                    pause() {
                        if (this.timer) clearInterval(this.timer);
                        this.timer = null;
                    },

                    resume() {
                        if (this.items.length < 2) return;
                        if (this.timer) return;
                        this.timer = setInterval(() => this.next(), 6500);
                    },

                    metaLine(t) {
                        const a = (t.author_role || '').trim();
                        const b = (t.author_company || '').trim();
                        if (a && b) return `${a} · ${b}`;
                        return a || b || '';
                    },

                    initials(name) {
                        const parts = (name || '').trim().split(/\s+/).slice(0, 2);
                        return parts.map(p => p[0]?.toUpperCase()).join('') || '•';
                    },
                }
            }
        </script>
    </section>
@endif
