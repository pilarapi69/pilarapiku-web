<?php

namespace Database\Seeders;

use App\Models\Studio;
use Illuminate\Database\Seeder;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        $studios = [
            'MAPPA','Ufotable','Kyoto Animation','Bones','Madhouse','Wit Studio',
            'Toei Animation','A-1 Pictures','Production I.G','Trigger','CloverWorks',
            'Bilibili','Tencent Animation','Haoliners Animation','Studio Ghibli',
            'P.A. Works','Sunrise','Pierrot','J.C.Staff','David Production'
        ];
        foreach ($studios as $s) {
            Studio::firstOrCreate(['name' => $s]);
        }
    }
}
