@extends('layouts.landing')

@section('content')
    <section class="bg-white">
        <div class="max-w-6xl mx-auto px-4 py-12">
            <div class="grid lg:grid-cols-12 gap-10"@extends('layouts.landing')
                @section('title', $item->title . ' | Parcela Nonguén')

@section('content')
    <section class="bg-white">
        <div class="max-w-6xl mx-auto px-4 py-12">
            {{-- Breadcrumb simple --}}
            <div class="text-sm text-slate-500 mb-6">
                <a href="{{ url('/#portfolio') }}" class="hover:text-slate-700">← Volver al portafolio</a>
            </div>

            <div class="grid lg:grid-cols-12 gap-10">
                {{-- Columna izquierda --}}
                <div class="lg:col-span-7">
                    <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                        <img
                            src="{{ Storage::url($item->cover_image_path) }}"
                            alt="{{ $item->title }}"
                            class="w-full h-[380px] sm:h-[420px] object-cover"
                        >
                    </div>

                    @if ($item->description)
                        <div class="mt-6 prose prose-slate max-w-none">
                            {!! nl2br(e($item->description)) !!}
                        </div>
                    @endif
                </div>

                {{-- Columna derecha --}}
                <aside class="lg:col-span-5">
                    <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight text-[var(--color-cafe)]">
                        {{ $item->title }}
                    </h1>

                    <div class="mt-4 space-y-2 text-slate-600">
                        @if ($item->category)
                            <div><span class="font-medium text-slate-800">Categoría:</span> {{ $item->category->name }}</div>
                        @endif

                        @if ($item->event_date)
                            <div>
                                <span class="font-medium text-slate-800">Fecha:</span>
                                {{ \Carbon\Carbon::parse($item->event_date)->translatedFormat('d \\d\\e F \\d\\e Y') }}
                            </div>
                        @endif

                        @if ($item->location)
                            <div><span class="font-medium text-slate-800">Lugar:</span> {{ $item->location }}</div>
                        @endif
                    </div>

                    @if ($item->short_description)
                        <div class="mt-6 rounded-2xl border border-slate-200 bg-[var(--color-marfil-suave,#fdfaf5)] p-5 text-slate-700">
                            {{ $item->short_description }}
                        </div>
                    @endif
                </aside>
            </div>

            {{-- Galería --}}
            @if ($item->images->isNotEmpty())
                <div class="mt-12">
                    <h2 class="text-2xl font-semibold text-slate-900">Galería</h2>

                    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($item->images as $img)
                            <figure class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm">
                                <img
                                    src="{{ Storage::url($img->image_path) }}"
                                    alt="{{ $img->caption ?? $item->title }}"
                                    class="w-full h-60 object-cover hover:scale-105 transition duration-700"
                                    loading="lazy"
                                >
                                @if ($img->caption)
                                    <figcaption class="p-3 text-sm text-slate-600">
                                        {{ $img->caption }}
                                    </figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection>
                {{-- Columna izquierda --}}
                <div class="lg:col-span-7">
                    <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                        <img src="{{ Storage::url($item->cover_image_path) }}" alt="{{ $item->title }}"
                            class="w-full h-[420px] object-cover">
                    </div>

                    @if ($item->description)
                        <div class="mt-6 prose prose-slate max-w-none">
                            {!! nl2br(e($item->description)) !!}
                        </div>
                    @endif
                </div>

                {{-- Columna derecha --}}
                <aside class="lg:col-span-5">
                    <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight text-[var(--color-cafe)]">
                        {{ $item->title }}
                    </h1>

                    <div class="mt-4 space-y-2 text-slate-600">
                        @if ($item->category)
                            <div><span class="font-medium text-slate-800">Categoría:</span> {{ $item->category->name }}
                            </div>
                        @endif

                        @if ($item->event_date)
                            <div><span class="font-medium text-slate-800">Fecha:</span>
                                {{ \Carbon\Carbon::parse($item->event_date)->translatedFormat('d \\d\\e F \\d\\e Y') }}
                            </div>
                        @endif

                        @if ($item->location)
                            <div><span class="font-medium text-slate-800">Lugar:</span> {{ $item->location }}</div>
                        @endif
                    </div>

                    @if ($item->short_description)
                        <div
                            class="mt-6 rounded-2xl border border-slate-200 bg-[var(--color-marfil-suave,#fdfaf5)] p-5 text-slate-700">
                            {{ $item->short_description }}
                        </div>
                    @endif
                </aside>
            </div>

            {{-- Galería --}}
            @if ($item->images->isNotEmpty())
                <div class="mt-12">
                    <h2 class="text-2xl font-semibold text-slate-900">Galería</h2>

                    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($item->images as $img)
                            <figure class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm">
                                <img src="{{ Storage::url($img->image_path) }}" alt="{{ $img->caption ?? $item->title }}"
                                    class="w-full h-60 object-cover hover:scale-105 transition duration-700">
                                @if ($img->caption)
                                    <figcaption class="p-3 text-sm text-slate-600">
                                        {{ $img->caption }}
                                    </figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
