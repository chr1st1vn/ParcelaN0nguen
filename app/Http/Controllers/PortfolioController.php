<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;

class PortfolioController extends Controller
{
    public function index()
    {
        // Página "ver todo" (opcional, pero recomendable)
        $items = PortfolioItem::query()
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('event_date')
            ->paginate(12);

        return view('portfolio.index', compact('items'));
    }

    public function show(PortfolioItem $item)
    {
        abort_unless($item->is_active, 404);

        $item->load([
            'category',
            'images' => fn($q) => $q->orderBy('sort_order')->orderBy('id'),
        ]);

        return view('portfolio.show', compact('item'));
    }
}
