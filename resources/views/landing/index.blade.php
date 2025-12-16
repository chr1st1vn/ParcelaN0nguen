@extends('layouts.landing')

@section('title', 'Parcela Nonguen')

@section('content')
    {{-- HERO / SLIDER --}}
    <x-slider />
    <x-us />
    <x-services-section />
    <livewire:testimonials-section />
    <x-faq-section />
    <x-portfolio-section />
    <section id="about" class="py-16 bg-[#fffaf7]">
        <div class="max-w-5xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-semibold text-[color:var(--color-cafe)] mb-4">
                Nuestra propuesta
            </h2>
            <p class="text-lg text-slate-700 max-w-3xl">
                Texto de ejemplo: aquí puedes contar en pocas líneas quiénes son, su estilo de servicio,
                el tipo de eventos que más realizan (matrimonios, corporativos, etc.).
            </p>
        </div>
    </section>

    {{-- Placeholders para después --}}
    <section id="portfolio" class="py-16 bg-[color:var(--color-rosa-suave)]/70">
        <div class="max-w-5xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-semibold text-[color:var(--color-cafe)] mb-4">
                Portafolio
            </h2>
            {{-- más adelante: componente de grilla de eventos --}}
        </div>
    </section>

    <section id="testimonials" class="py-16 bg-white">
        <div class="max-w-5xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-semibold text-[color:var(--color-cafe)] mb-4">
                Testimonios
            </h2>
        </div>
    </section>

    <section id="faq" class="py-16 bg-[#fffaf7]">
        <div class="max-w-5xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-semibold text-[color:var(--color-cafe)] mb-4">
                Preguntas frecuentes
            </h2>
        </div>
    </section>

    <section id="contact" class="py-16 bg-[color:var(--color-verde)] text-white">
        <div class="max-w-5xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-semibold mb-4">
                Coordina tu evento
            </h2>
            {{-- después: formulario o CTA a WhatsApp --}}
        </div>
    </section>
@endsection
