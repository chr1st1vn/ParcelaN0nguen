<?php

namespace App\Livewire;

use App\Models\Testimonial;
use Livewire\Component;

class TestimonialsSection extends Component
{
    public function render()
    {
        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->latest()
            ->take(8) // 👈 menos es más (ajusta 6–10 si quieres)
            ->get()
            ->map(function ($t) {
                return [
                    'id' => $t->id,
                    'content' => $t->content,
                    'author_name' => $t->author_name,
                    'author_role' => $t->author_role,
                    'author_company' => $t->author_company,
                    'photo_url' => $t->photo_path ? \Storage::url($t->photo_path) : null,
                ];
            });

        return view('livewire.testimonials-section', compact('testimonials'));
    }
}
