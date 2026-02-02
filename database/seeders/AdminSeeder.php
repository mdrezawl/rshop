<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD');

        // If no password is set in .env, check if we need to generate one
        if (!$password) {
            // Only generate and print if the admin doesn't exist yet
            if (!Admin::where('email', $email)->exists()) {
                $password = Str::random(20);
                $this->command->info("\n--------------------------------------------------");
                $this->command->info("Creating Default Admin Account");
                $this->command->info("Email:    " . $email);
                $this->command->info("Password: " . $password);
                $this->command->warn("SAVE THIS PASSWORD! It will not be shown again.");
                $this->command->info("--------------------------------------------------\n");
            } else {
                // Admin exists and no env password provided, so we leave it alone
                return;
            }
        }

        // Create user with the determined password
        Admin::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Super Admin',
                'password' => $password,
                'role' => 'super_admin',
                'is_super_admin' => true,
            ]
        );
    }
}
