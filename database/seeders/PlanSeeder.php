<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::updateOrCreate(
            ['slug' => 'monthly'],
            [
                'name' => 'Premium Bulanan',
                'price' => 39000,
                'currency' => 'IDR',
                'duration_days' => 30,
                'description' => 'Akses penuh selama 1 bulan',
                'features' => ['Tanpa iklan', 'Episode premium', 'Kualitas Full HD', 'Download prioritas'],
                'is_active' => true,
                'sort_order' => 1,
            ],
        );

        Plan::updateOrCreate(
            ['slug' => 'quarterly'],
            [
                'name' => 'Premium 3 Bulan',
                'price' => 99000,
                'currency' => 'IDR',
                'duration_days' => 90,
                'description' => 'Hemat 15% untuk 3 bulan',
                'features' => ['Tanpa iklan', 'Episode premium', 'Kualitas Full HD', 'Hemat 15%'],
                'is_active' => true,
                'sort_order' => 2,
            ],
        );

        Plan::updateOrCreate(
            ['slug' => 'yearly'],
            [
                'name' => 'Premium Tahunan',
                'price' => 349000,
                'currency' => 'IDR',
                'duration_days' => 365,
                'description' => 'Hemat 25% untuk 1 tahun penuh',
                'features' => ['Tanpa iklan', 'Episode premium', 'Kualitas 4K', 'Bonus merchandise digital', 'Hemat 25%'],
                'is_active' => true,
                'sort_order' => 3,
            ],
        );
    }
}
