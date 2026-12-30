<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'All Commodities',
                'slug' => 'all-commodities',
                'description' => 'Overall Wholesale Price Index.'
            ],
            [
                'name' => 'Primary Articles',
                'slug' => 'primary-articles',
                'description' => 'WPI for primary articles.'
            ],
            [
                'name' => 'Fuel and Power',
                'slug' => 'fuel-and-power',
                'description' => 'WPI for fuel and power.'
            ],
            [
                'name' => 'Manufactured Products',
                'slug' => 'manufactured-products',
                'description' => 'WPI for manufactured products.'
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}

