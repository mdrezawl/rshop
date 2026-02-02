<?php

namespace Database\Seeders;

use App\Models\WithdrawalMethod;
use Illuminate\Database\Seeder;

class WithdrawalMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Bank Transfer',
                'code' => 'bank_transfer',
                'description' => 'Direct bank transfer to your account',
                'required_fields' => [
                    'bank_name' => 'Bank Name',
                    'account_holder' => 'Account Holder Name',
                    'account_number' => 'Account Number',
                    'routing_number' => 'Routing Number (Optional)',
                ],
                'min_amount' => 50.00,
                'max_amount' => 10000.00,
                'fee_percentage' => 0.00,
                'fee_fixed' => 0.00,
                'is_active' => true,
                'processing_days' => 3,
            ],
            [
                'name' => 'PayPal',
                'code' => 'paypal',
                'description' => 'Receive payment via PayPal',
                'required_fields' => [
                    'paypal_email' => 'PayPal Email Address',
                ],
                'min_amount' => 10.00,
                'max_amount' => 5000.00,
                'fee_percentage' => 2.50,
                'fee_fixed' => 0.30,
                'is_active' => true,
                'processing_days' => 1,
            ],
            [
                'name' => 'Stripe',
                'code' => 'stripe',
                'description' => 'Receive payment via Stripe',
                'required_fields' => [
                    'stripe_account_id' => 'Stripe Account ID',
                ],
                'min_amount' => 25.00,
                'max_amount' => 15000.00,
                'fee_percentage' => 2.00,
                'fee_fixed' => 0.00,
                'is_active' => true,
                'processing_days' => 2,
            ],
        ];

        foreach ($methods as $method) {
            WithdrawalMethod::create($method);
        }

        echo "✅ Withdrawal methods created successfully!\n";
    }
}
