<?php

namespace App\View\Components;

use App\Models\PortfolioItem;
use Illuminate\View\Component;
use Illuminate\View\View;

class PortfolioSection extends Component
{
    /** @var \Illuminate\Support\Collection */
    public $items;

    public function __construct()
    {
        // Puedes ajustar los filtros a tu gusto
        $this->items = PortfolioItem::with(['category', 'images'])
            ->where('is_active', true)
            ->orderByDesc('event_date')
            ->take(6)
            ->get();
    }

    public function render(): View
    {
        // IMPORTANTE: pasar $items explícitamente a la vista
        return view('components.portfolio-section', [
            'items' => $this->items,
        ]);
    }
}
