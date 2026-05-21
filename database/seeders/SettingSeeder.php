<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_name' => 'AnimeStream',
            'site_tagline' => 'Streaming Anime & Donghua Sub Indo',
            'site_description' => 'Nonton anime dan donghua subtitle Indonesia online gratis. Terbaru, ongoing, completed dengan kualitas HD.',
            'site_keywords' => 'anime, donghua, streaming, sub indo, nonton anime, ongoing, completed',
            'theme_color' => '#7c3aed',
            'maintenance_mode' => '0',
            'comment_moderation' => '0',
            'footer_text' => '© ' . date('Y') . ' AnimeStream. All rights reserved. Streaming Anime &amp; Donghua Sub Indo.',
        ];
        foreach ($defaults as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v, 'group' => 'general']);
        }
    }
}
