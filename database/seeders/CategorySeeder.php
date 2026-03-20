<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // B2B Categories
            ['name' => 'Manufacturing', 'icon' => 'factory'],
            ['name' => 'Wholesale & Distribution', 'icon' => 'warehouse'],
            ['name' => 'Professional Services', 'icon' => 'briefcase'],
            ['name' => 'Technology & IT', 'icon' => 'laptop'],
            ['name' => 'Construction & Real Estate', 'icon' => 'building'],
            
            // B2C Categories
            ['name' => 'Retail & Shopping', 'icon' => 'shopping-cart'],
            ['name' => 'Food & Beverage', 'icon' => 'utensils'],
            ['name' => 'Health & Wellness', 'icon' => 'heart'],
            ['name' => 'Education & Training', 'icon' => 'graduation-cap'],
            ['name' => 'Home Services', 'icon' => 'home'],
            ['name' => 'Automotive', 'icon' => 'car'],
            ['name' => 'Beauty & Personal Care', 'icon' => 'spa'],
            ['name' => 'Entertainment & Events', 'icon' => 'music'],
            ['name' => 'Travel & Hospitality', 'icon' => 'plane'],
            ['name' => 'Finance & Insurance', 'icon' => 'dollar-sign'],
        ];

        foreach ($categories as $index => $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => 'Explore businesses in ' . $category['name'],
                'icon' => $category['icon'],
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Add some subcategories
        $manufacturing = Category::where('slug', 'manufacturing')->first();
        if ($manufacturing) {
            $subcategories = [
                'Textile Manufacturing',
                'Food Processing',
                'Electronics Manufacturing',
                'Chemical Manufacturing',
                'Metal Fabrication',
            ];

            foreach ($subcategories as $index => $subcat) {
                Category::create([
                    'parent_id' => $manufacturing->id,
                    'name' => $subcat,
                    'slug' => Str::slug($subcat),
                    'description' => $subcat . ' services and products',
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
