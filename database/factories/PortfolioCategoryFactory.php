<?php

namespace Database\Factories;

use App\Models\PortfolioCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class PortfolioCategoryFactory extends Factory
{
    protected $model = PortfolioCategory::class;

    public function definition()
    {
        return [
            'name' => ucfirst($this->faker->words(2, true)),
            'slug' => $this->faker->slug(),
            'description' => $this->faker->sentence(),
            'sort_order' => rand(1, 10),
            'is_active' => true,
        ];
    }
}
