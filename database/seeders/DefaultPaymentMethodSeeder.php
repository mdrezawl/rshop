<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class DefaultPaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        PaymentMethod::firstOrCreate(
            ['name' => 'bkash_manual'],
            [
                'type' => 'manual',
                'label' => 'bKash (Manual)',
                'instructions' => "Send money to: 01XXXXXXXXX (Personal)\nReference: Subscription\nEnter the Transaction ID after payment.",
                'is_active' => true,
                'requires_transaction_details' => true,
            ]
        );

        PaymentMethod::firstOrCreate(
            ['name' => 'nagad_manual'],
            [
                'type' => 'manual',
                'label' => 'Nagad (Manual)',
                'instructions' => "Send money to: 01XXXXXXXXX (Personal)\nReference: Subscription\nEnter the Transaction ID after payment.",
                'is_active' => true,
                'requires_transaction_details' => true,
            ]
        );
    }
}
