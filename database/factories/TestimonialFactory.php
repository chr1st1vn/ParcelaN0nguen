<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    public function definition()
    {
        return [
            'author_name' => $this->faker->name(),
            'author_role' => $this->faker->jobTitle(),
            'author_company' => $this->faker->company(),
            'content' => $this->faker->paragraph(3),
            'rating' => rand(4, 5),
            'photo_path' => null,
            'is_featured' => $this->faker->boolean(30),
            'is_active' => true,
        ];
    }
}
