<?php

namespace Database\Factories;

use App\Models\PortfolioImage;
use App\Models\PortfolioItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class PortfolioImageFactory extends Factory
{
    protected $model = PortfolioImage::class;

    public function definition()
    {
        return [
            'portfolio_item_id' => PortfolioItem::factory(),
            'image_path' => 'portfolio/gallery-default.jpg',
            'caption' => $this->faker->sentence(),
            'sort_order' => rand(1, 10),
        ];
    }
}
