@if ($paginator->hasPages())
    <nav class="inline-flex items-center gap-3" aria-label="Paginación">
        {{-- Prev --}}
        @if ($paginator->onFirstPage())
            <span
                class="h-11 w-11 inline-flex items-center justify-center rounded-full border border-slate-200 text-slate-300 cursor-not-allowed">
                ←
            </span>
        @else
            <button type="button" wire:click="previousPage" wire:loading.attr="disabled"
                class="h-11 w-11 inline-flex items-center justify-center rounded-full border border-slate-200 text-slate-700 hover:bg-white hover:shadow-sm transition"
                aria-label="Anterior">
                ←
            </button>
        @endif

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <button type="button" wire:click="nextPage" wire:loading.attr="disabled"
                class="h-11 w-11 inline-flex items-center justify-center rounded-full border border-slate-200 text-slate-700 hover:bg-white hover:shadow-sm transition"
                aria-label="Siguiente">
                →
            </button>
        @else
            <span
                class="h-11 w-11 inline-flex items-center justify-center rounded-full border border-slate-200 text-slate-300 cursor-not-allowed">
                →
            </span>
        @endif
    </nav>
@endif
