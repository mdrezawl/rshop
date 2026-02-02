<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            "Clothing, shoes & accessories",
            "Baby & kids",
            "Home, garden & tools",
            "Electronics",
            "Games",
            "Personal Care",
            "Health, Wellness & Beauty",
            "Household Essentials",
            "Toys and outdoor play",
            "Hand bags & purse",
            "School, Office & Art Supplies",
            "Sports & Outdoors",
            "Books,Movies & Music",
            "Pet Supplies",
            "Grocery",
            "Kitchen",
            "Pharmacy",
            "Auto",
            "Party items",
            "Phones & Accessories",
        ];

        foreach ($categories as $categoryName) {
            $slug = Str::slug($categoryName);

            // Check if exists to avoid duplicates if re-run
            if (DB::table('categories')->where('slug', $slug)->exists()) {
                continue;
            }

            DB::table('categories')->insert([
                'name' => $categoryName,
                'slug' => $slug,
                'is_menu' => 1, // Defaulting to show in menu
                'is_header' => 0,
                'is_under_slider' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
