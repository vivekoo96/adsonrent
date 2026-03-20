<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Perfect for getting started',
                'price' => 0.00,
                'duration_days' => 30,
                'is_lifetime' => false,
                'features' => [
                    '1 Listing',
                    '30 Days Expiry',
                    'Basic Support',
                    'Standard Analytics'
                ],
                'max_listings' => 1,
                'sort_order' => 1,
            ],
            [
                'name' => 'Premium',
                'slug' => 'premium',
                'description' => 'For serious businesses',
                'price' => 29.99,
                'duration_days' => 30,
                'is_lifetime' => false,
                'features' => [
                    'Unlimited Listings',
                    'No Expiry date',
                    'Featured Profile',
                    'Priority Support',
                    'Advanced Analytics'
                ],
                'max_listings' => null, // Unlimited
                'sort_order' => 2,
            ],
            [
                'name' => 'Lifetime',
                'slug' => 'lifetime',
                'description' => 'Pay once, own it forever',
                'price' => 299.99,
                'duration_days' => null,
                'is_lifetime' => true,
                'features' => [
                    'All Premium Features',
                    'One-time Payment',
                    'Lifetime Access',
                    'Dedicated Manager',
                    'Verified Badge'
                ],
                'max_listings' => null, // Unlimited
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            MembershipPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
