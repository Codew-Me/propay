<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'description' => 'Perfect for small businesses',
                'transaction_fee_percentage' => 2.9,
                'transaction_fee_fixed' => 0.30,
                'monthly_limit' => 10000.00,
                'features' => [
                    'Up to $10K/month',
                    'Standard payment methods',
                    'Email support',
                    'Basic dashboard',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Standard',
                'slug' => 'standard',
                'description' => 'Ideal for growing businesses',
                'transaction_fee_percentage' => 2.5,
                'transaction_fee_fixed' => 0.30,
                'monthly_limit' => 100000.00,
                'features' => [
                    'Up to $100K/month',
                    'All payment methods',
                    'Priority support',
                    'Advanced analytics',
                    'Recurring payments',
                    'Multi-currency support',
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Premium',
                'slug' => 'premium',
                'description' => 'For enterprise businesses',
                'transaction_fee_percentage' => 0.00, // Custom pricing
                'transaction_fee_fixed' => 0.00,
                'monthly_limit' => null, // Unlimited
                'features' => [
                    'Unlimited volume',
                    'All features included',
                    'Dedicated account manager',
                    '24/7 phone support',
                    'Custom integrations',
                    'SLA guarantee',
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($packages as $package) {
            Package::updateOrCreate(
                ['slug' => $package['slug']],
                $package
            );
        }
    }
}
