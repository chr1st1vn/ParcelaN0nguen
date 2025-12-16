<?php

namespace App\View\Components;

use App\Models\FaqCategory;
use Illuminate\View\Component;
use Illuminate\View\View;

class FaqSection extends Component
{
    public $categories;

    public function __construct()
    {
        $this->categories = FaqCategory::with([
            'faqs' => function ($q) {
                $q->where('is_active', true)
                    ->orderBy('sort_order');
            }
        ])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function render(): View
    {
        return view('components.faq-section');
    }
}
