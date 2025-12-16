<?php

namespace Database\Factories;

use App\Models\PortfolioItem;
use App\Models\PortfolioCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class PortfolioItemFactory extends Factory
{
    protected $model = PortfolioItem::class;

    public function definition()
    {
        return [
            'portfolio_category_id' => PortfolioCategory::factory(),
            'title' => ucfirst($this->faker->words(3, true)),
            'slug' => $this->faker->slug(),
            'short_description' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(3),
            'event_date' => $this->faker->date(),
            'location' => $this->faker->city(),
            'cover_image_path' => 'portfolio/default.jpg', // te recomiendo subir uno
            'is_featured' => $this->faker->boolean(20),
            'is_active' => true,
        ];
    }
}
