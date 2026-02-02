<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
                // AdminSeeder::class, // Created via Installer
            SellerSeeder::class,
            CategorySeeder::class,
            WithdrawalMethodSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
