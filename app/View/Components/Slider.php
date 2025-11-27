<?php

namespace App\View\Components;

use App\Models\SliderItem;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Slider extends Component
{
    public $items;

    public function __construct()
    {
        $this->items = SliderItem::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function render(): View|Closure|string
    {
        return view('components.slider');
    }
}
