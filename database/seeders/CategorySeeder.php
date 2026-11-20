<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the initial menu categories.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kopi',
                'slug' => 'kopi',
                'description' => 'Espresso, kopi susu, dan racikan berbasis kopi.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Non-Kopi',
                'slug' => 'non-kopi',
                'description' => 'Matcha, cokelat, dan minuman tanpa kopi.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Camilan',
                'slug' => 'camilan',
                'description' => 'Pendamping ngopi yang gurih dan hangat.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Makanan',
                'slug' => 'makanan',
                'description' => 'Hidangan utama untuk makan santai di kedai.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Dessert',
                'slug' => 'dessert',
                'description' => 'Manisan dan hidangan penutup untuk melengkapi ngopi.',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [...$category, 'is_active' => true],
            );
        }
    }
}
