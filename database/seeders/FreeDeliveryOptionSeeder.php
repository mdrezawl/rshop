<?php

namespace Database\Seeders;

use App\Models\DeliveryOption;
use Illuminate\Database\Seeder;

class FreeDeliveryOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DeliveryOption::firstOrCreate(
            ['title' => 'Free Delivery'],
            [
                'inside_price' => 0,
                'outside_price' => 0,
                'is_active' => true,
                'logo' => null,
            ]
        );
    }
}
