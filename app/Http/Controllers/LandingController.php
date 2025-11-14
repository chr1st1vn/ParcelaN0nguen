<?php

namespace App\Http\Controllers;

use App\Models\SliderItem;
use App\Models\PortfolioItem;
use App\Models\Testimonial;
use App\Models\FaqCategory;

class LandingController extends Controller
{
    public function index()
    {
        $sliderItems = SliderItem::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $portfolioItems = PortfolioItem::query()
            ->where('is_active', true)
            ->with('category')
            ->latest('event_date')
            ->take(6)
            ->get();

        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $faqCategories = FaqCategory::query()
            ->where('is_active', true)
            ->with(['faqs' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        return view('landing.index', compact(
            'sliderItems',
            'portfolioItems',
            'testimonials',
            'faqCategories',
        ));
    }
}
