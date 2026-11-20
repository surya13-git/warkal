<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Seed placeholder menu items for local development.
     */
    public function run(): void
    {
        $categories = Category::query()->pluck('id', 'slug');

        $menus = [
            [
                'category' => 'kopi',
                'name' => 'Kopi Susu Warkop Kali',
                'slug' => 'kopi-susu-warkop-kali',
                'short_description' => 'Espresso, susu segar, dan gula aren.',
                'description' => 'Kopi susu andalan Warkop Kali Majenang: espresso pekat, susu segar, dan manis gula aren yang tidak berlebihan.',
                'price' => 18000,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'kopi',
                'name' => 'Cafe Latte',
                'slug' => 'cafe-latte',
                'short_description' => 'Espresso dengan susu steamed.',
                'description' => 'Espresso dengan susu steamed dan lapisan mikrofoam tipis.',
                'price' => 22000,
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'category' => 'kopi',
                'name' => 'Americano',
                'slug' => 'americano',
                'short_description' => 'Espresso dan air, disajikan panas atau dingin.',
                'description' => 'Espresso dengan air panas, bersih dan ringan. Tersedia juga versi dingin.',
                'price' => 15000,
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'category' => 'kopi',
                'name' => 'Espresso',
                'slug' => 'espresso',
                'short_description' => 'Satu shot, pekat dan pendek.',
                'description' => 'Satu shot espresso dari biji pilihan, disajikan pendek.',
                'price' => 12000,
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'category' => 'non-kopi',
                'name' => 'Matcha Latte',
                'slug' => 'matcha-latte',
                'short_description' => 'Matcha dan susu segar.',
                'description' => 'Matcha berkualitas dengan susu segar, disajikan panas atau dingin.',
                'price' => 24000,
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'category' => 'non-kopi',
                'name' => 'Chocolate',
                'slug' => 'chocolate',
                'short_description' => 'Cokelat pekat dan susu.',
                'description' => 'Cokelat pekat yang diseduh dengan susu, hangat dan menenangkan.',
                'price' => 20000,
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'category' => 'camilan',
                'name' => 'Pisang Goreng',
                'slug' => 'pisang-goreng',
                'short_description' => 'Pisang goreng hangat, disajikan dengan topping manis.',
                'description' => 'Pisang goreng renyah di luar dan lembut di dalam.',
                'price' => 12000,
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'category' => 'camilan',
                'name' => 'Kentang Goreng',
                'slug' => 'kentang-goreng',
                'short_description' => 'Kentang goreng dengan saus.',
                'description' => 'Kentang goreng renyah dengan saus dan bumbu tabur.',
                'price' => 15000,
                'is_featured' => false,
                'sort_order' => 2,
            ],
        ];

        foreach ($menus as $menu) {
            $categoryId = $categories[$menu['category']] ?? null;

            if ($categoryId === null) {
                continue;
            }

            Menu::query()->updateOrCreate(
                ['slug' => $menu['slug']],
                [
                    'category_id' => $categoryId,
                    'name' => $menu['name'],
                    'short_description' => $menu['short_description'],
                    'description' => $menu['description'],
                    'price' => $menu['price'],
                    'is_available' => true,
                    'is_featured' => $menu['is_featured'],
                    'label' => null,
                    'sort_order' => $menu['sort_order'],
                ],
            );
        }
    }
}
