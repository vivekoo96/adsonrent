<?php

namespace Database\Seeders;

use App\Models\Ad;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create admin user
        $admin = User::where('is_admin', true)->first() ?? User::factory()->create(['is_admin' => true]);

        // Create 5 homepage promoted ads
        Ad::factory(5)
            ->homepagePromoted()
            ->active()
            ->create([
                'approved_by' => $admin->id,
            ]);

        // Create 3 featured listing ads
        Ad::factory(3)
            ->featured()
            ->active()
            ->create([
                'approved_by' => $admin->id,
            ]);

        // Create 3 category promoted ads
        Ad::factory(3)
            ->active()
            ->create([
                'ad_type' => 'category_promoted',
                'approved_by' => $admin->id,
            ]);
    }
}
