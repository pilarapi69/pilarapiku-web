<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Action','Adventure','Comedy','Drama','Ecchi','Fantasy','Horror','Isekai',
            'Mecha','Mystery','Psychological','Romance','School','Sci-Fi','Seinen',
            'Shoujo','Shounen','Slice of Life','Sports','Supernatural','Thriller',
            'Cultivation','Wuxia','Xianxia','Historical','Magic','Demons','Vampire',
            'Music','Game'
        ];
        foreach ($genres as $g) {
            Genre::firstOrCreate(['name' => $g]);
        }
    }
}
