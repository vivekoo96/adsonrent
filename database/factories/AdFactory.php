<?php

namespace Database\Factories;

use App\Models\Ad;
use App\Models\User;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdFactory extends Factory
{
    protected $model = Ad::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'listing_id' => null,
            'ad_type' => $this->faker->randomElement(['featured_listing', 'banner', 'homepage_promoted', 'category_promoted']),
            'title' => $this->faker->catchPhrase(),
            'image' => null,
            'target_url' => $this->faker->url(),
            'location_targeting' => null,
            'impressions_count' => $this->faker->numberBetween(0, 1000),
            'clicks_count' => $this->faker->numberBetween(0, 100),
            'status' => 'active',
            'starts_at' => now()->subDays(5),
            'expires_at' => now()->addDays(30),
            'approved_at' => now(),
            'approved_by' => 1, // Admin user
            'rejection_reason' => null,
        ];
    }

    public function homepagePromoted(): self
    {
        return $this->state([
            'ad_type' => 'homepage_promoted',
            'status' => 'active',
        ]);
    }

    public function featured(): self
    {
        return $this->state([
            'ad_type' => 'featured_listing',
            'status' => 'active',
        ]);
    }

    public function active(): self
    {
        return $this->state([
            'status' => 'active',
            'starts_at' => now()->subDays(5),
            'expires_at' => now()->addDays(30),
            'approved_at' => now(),
        ]);
    }
}
