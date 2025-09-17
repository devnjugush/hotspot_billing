<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackagesTableSeeder extends Seeder
{
    public function run(): void
    {
        Package::create([
            'name' => 'Basic 1 Hour',
            'description' => 'Access for 1 hour',
            'price_kes' => 10,
            'duration_minutes' => 60,
            'data_limit_mb' => null,
            'is_featured' => false,
            'is_active' => true,
        ]);

        Package::create([
            'name' => 'Standard 2 Hours',
            'description' => 'Access for 2 hours',
            'price_kes' => 20,
            'duration_minutes' => 120,
            'data_limit_mb' => null,
            'is_featured' => true,
            'is_active' => true,
        ]);

        Package::create([
            'name' => 'Daily Unlimited',
            'description' => 'Unlimited access for 24 hours',
            'price_kes' => 100,
            'duration_minutes' => 1440,
            'data_limit_mb' => null,
            'is_featured' => false,
            'is_active' => true,
        ]);
    }
}
