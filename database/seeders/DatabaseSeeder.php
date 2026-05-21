<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            GenreSeeder::class,
            StudioSeeder::class,
            PlanSeeder::class,
            SettingSeeder::class,
            AnimeSeeder::class,
            SliderSeeder::class,
        ]);
    }
}
