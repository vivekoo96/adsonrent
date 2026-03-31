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
                'name' => 'Pro',
                'slug' => 'pro',
                'description' => 'For growing businesses',
                'price' => 299.00,
                'duration_days' => 30,
                'is_lifetime' => false,
                'features' => [
                    '5 Listings',
                    'No Expiry date',
                    'Featured Profile',
                    'Priority Support',
                    'WhatsApp Integration'
                ],
                'max_listings' => 5,
                'sort_order' => 2,
            ],
            [
                'name' => 'Elite',
                'slug' => 'elite',
                'description' => 'Maximum visibility & leads',
                'price' => 999.00,
                'duration_days' => 30,
                'is_lifetime' => false,
                'features' => [
                    'Unlimited Listings',
                    'No Expiry date',
                    'Top Search Placement',
                    'Dedicated Account Manager',
                    'Verified Badge',
                    'WhatsApp Integration'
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
