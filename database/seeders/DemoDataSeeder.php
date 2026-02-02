<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\HeroMedia;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure an admin user exists
        if (Admin::where('email', 'admin@gmail.com')->doesntExist()) {
            Admin::create([
                'name' => 'Super Admin',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('@Freelancer#71%'),
            ]);
        }
        // categories already exist (6), let's ensure they have the right flags
        Category::query()->update([
            'is_menu' => true,
            'is_header' => true,
        ]);

        // Add some products
        $categories = Category::all();
        foreach ($categories as $category) {
            for ($i = 1; $i <= 5; $i++) {
                $name = $category->name . ' Product ' . $i;
                $product = Product::create([
                    'name' => $name,
                    'slug' => Str::slug($name) . '-' . uniqid(),
                    'price' => rand(1000, 50000),
                    'discount_price' => rand(0, 1) ? rand(500, 900) : null,
                    'stock' => rand(5, 100),
                    'brand' => 'Brand ' . rand(1, 5),
                ]);

                // Attach categories
                $product->categories()->attach($category->id);
            }
        }

        // Hero Media
        HeroMedia::create([
            'slot' => 'slider',
            'image' => 'slider1.jpg',
            'title' => 'Welcome to Rubbyn',
            'link_url' => '/products',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        HeroMedia::create([
            'slot' => 'left',
            'image' => 'left.jpg',
            'title' => 'Left Banner',
            'link_url' => '/products',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        HeroMedia::create([
            'slot' => 'center',
            'image' => 'center.jpg',
            'title' => 'Center Banner',
            'link_url' => '/products',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        HeroMedia::create([
            'slot' => 'right',
            'image' => 'right.jpg',
            'title' => 'Right Banner',
            'link_url' => '/products',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }
}
