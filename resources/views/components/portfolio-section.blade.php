@foreach ($items as $item)
    <a href="{{ route('portfolio.show', $item->slug) }}" target="_blank" rel="noopener"
        class="group relative overflow-hidden rounded-2xl shadow-lg bg-white block">
        <img src="{{ Storage::url($item->cover_image_path) }}" alt="{{ $item->title }}"
            class="w-full h-72 object-cover transition-transform duration-700 group-hover:scale-105">

        <div class="absolute inset-0 bg-black/10 group-hover:bg-black/25 transition"></div>

        <div class="absolute bottom-0 p-4">
            <h3 class="text-white font-semibold text-lg drop-shadow-md">
                {{ $item->title }}
            </h3>

            @if ($item->short_description)
                <p class="text-white/90 text-sm mt-1 drop-shadow">
                    {{ $item->short_description }}
                </p>
            @endif
        </div>
    </a>
@endforeach
