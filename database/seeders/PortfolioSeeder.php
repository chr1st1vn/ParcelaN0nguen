<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\PortfolioImage;

class PortfolioSeeder extends Seeder
{
    public function run()
    {
        // 3 categorías principales
        $categories = PortfolioCategory::factory()->count(3)->create();

        foreach ($categories as $cat) {
            // 4 items por categoría
            $items = PortfolioItem::factory()->count(4)->create([
                'portfolio_category_id' => $cat->id,
            ]);

            foreach ($items as $item) {
                // 3 imágenes por item
                PortfolioImage::factory()->count(3)->create([
                    'portfolio_item_id' => $item->id,
                ]);
            }
        }
    }
}
