<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SellerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Seller::create([
            'shop_name' => 'Demo Seller Shop',
            'email' => 'seller@example.com',
            'phone' => '+1234567890',
            'password' => Hash::make('password'),
            'address' => '123 Business Street, City, Country',
            'description' => 'This is a demo seller account for testing purposes.',
            'status' => 'approved', // Pre-approved for testing
        ]);

        echo "✅ Test seller account created:\n";
        echo "   Email: seller@example.com\n";
        echo "   Password: password\n";
        echo "   Status: approved\n";
    }
}
