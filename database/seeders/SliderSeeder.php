<?php

namespace Database\Seeders;

use App\Models\Anime;
use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $featured = Anime::where('is_featured', true)->take(5)->get();
        $sort = 1;
        foreach ($featured as $anime) {
            Slider::updateOrCreate(
                ['title' => $anime->title],
                [
                    'anime_id' => $anime->id,
                    'subtitle' => \Illuminate\Support\Str::limit($anime->synopsis, 140),
                    'image' => $anime->banner ?: $anime->poster,
                    'sort_order' => $sort++,
                    'is_active' => true,
                ],
            );
        }
    }
}
