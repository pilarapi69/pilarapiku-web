<?php

namespace Database\Seeders;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Genre;
use App\Models\Studio;
use App\Models\VideoSource;
use Illuminate\Database\Seeder;

class AnimeSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'title' => 'Attack on Titan',
                'alt_title' => 'Shingeki no Kyojin',
                'synopsis' => 'Beberapa ratus tahun yang lalu, manusia hampir dimusnahkan oleh raksasa. Sisa manusia tinggal di dalam tembok besar yang melindungi mereka...',
                'type' => 'TV', 'source' => 'anime', 'status' => 'completed',
                'year' => 2013, 'total_episodes' => 87, 'rating' => 9.0, 'duration' => 24,
                'studio' => 'MAPPA', 'release_day' => 'Sunday',
                'poster' => 'https://cdn.myanimelist.net/images/anime/10/47347.jpg',
                'banner' => 'https://images7.alphacoders.com/132/1326642.jpg',
                'is_featured' => true,
                'genres' => ['Action','Drama','Fantasy','Shounen'],
            ],
            [
                'title' => 'Demon Slayer',
                'alt_title' => 'Kimetsu no Yaiba',
                'synopsis' => 'Tanjiro Kamado adalah seorang remaja yang berusaha menghidupi keluarganya. Suatu hari, keluarganya dibantai iblis dan adiknya berubah menjadi iblis.',
                'type' => 'TV', 'source' => 'anime', 'status' => 'ongoing',
                'year' => 2019, 'total_episodes' => 55, 'rating' => 8.7, 'duration' => 24,
                'studio' => 'Ufotable', 'release_day' => 'Saturday',
                'poster' => 'https://cdn.myanimelist.net/images/anime/1286/99889.jpg',
                'banner' => 'https://wallpapercave.com/wp/wp6925090.jpg',
                'is_featured' => true,
                'genres' => ['Action','Supernatural','Shounen','Historical'],
            ],
            [
                'title' => 'Jujutsu Kaisen',
                'synopsis' => 'Yuji Itadori adalah remaja athletic biasa sampai ia menelan jari iblis dan menjadi inang dari Ryomen Sukuna, raja kutukan.',
                'type' => 'TV', 'source' => 'anime', 'status' => 'ongoing',
                'year' => 2020, 'total_episodes' => 47, 'rating' => 8.6, 'duration' => 24,
                'studio' => 'MAPPA', 'release_day' => 'Thursday',
                'poster' => 'https://cdn.myanimelist.net/images/anime/1171/109222.jpg',
                'banner' => 'https://wallpapers.com/images/featured/jujutsu-kaisen-hd-uo8s7c0g4xj0d8gu.jpg',
                'genres' => ['Action','Supernatural','Shounen','School'],
            ],
            [
                'title' => 'One Piece',
                'synopsis' => 'Monkey D. Luffy bermimpi menjadi Raja Bajak Laut dengan menemukan harta karun terbesar di dunia, One Piece.',
                'type' => 'TV', 'source' => 'anime', 'status' => 'ongoing',
                'year' => 1999, 'total_episodes' => 1100, 'rating' => 9.0, 'duration' => 24,
                'studio' => 'Toei Animation', 'release_day' => 'Sunday',
                'poster' => 'https://cdn.myanimelist.net/images/anime/6/73245.jpg',
                'banner' => 'https://wallpapers.com/images/hd/one-piece-luffy-gear-5-d1zhqgw1q1zxw7eu.jpg',
                'genres' => ['Action','Adventure','Comedy','Shounen','Fantasy'],
            ],
            [
                'title' => 'Soul Land',
                'alt_title' => 'Doulou Dalu',
                'synopsis' => 'Tang San, seorang murid sekte luar Tang, melompat dari tebing setelah berhasil mendapatkan ilmu rahasia sekte. Ia bereinkarnasi di dunia Soul Land.',
                'type' => 'ONA', 'source' => 'donghua', 'status' => 'ongoing',
                'year' => 2018, 'total_episodes' => 400, 'rating' => 8.5, 'duration' => 20,
                'studio' => 'Tencent Animation', 'release_day' => 'Friday',
                'poster' => 'https://cdn.myanimelist.net/images/anime/1067/118014.jpg',
                'banner' => 'https://wallpapers.com/images/featured/soul-land-3lr5yhcs4lq1zwbm.jpg',
                'genres' => ['Action','Adventure','Fantasy','Cultivation','Xianxia'],
            ],
            [
                'title' => 'Battle Through the Heavens',
                'alt_title' => 'Doupo Cangqiong',
                'synopsis' => 'Xiao Yan adalah seorang jenius yang kehilangan kekuatannya saat berusia 11 tahun. Ia berlatih keras untuk membalaskan dendam keluarganya.',
                'type' => 'ONA', 'source' => 'donghua', 'status' => 'ongoing',
                'year' => 2017, 'total_episodes' => 100, 'rating' => 8.3, 'duration' => 22,
                'studio' => 'Bilibili', 'release_day' => 'Saturday',
                'poster' => 'https://cdn.myanimelist.net/images/anime/1820/124389.jpg',
                'banner' => 'https://wallpapers.com/images/featured/battle-through-the-heavens-tlh2kpwy7uh1bxpx.jpg',
                'genres' => ['Action','Adventure','Fantasy','Cultivation','Xianxia'],
            ],
            [
                'title' => 'Spy x Family',
                'synopsis' => 'Seorang spy harus membentuk keluarga palsu untuk misi rahasia. Tanpa sepengetahuannya, anak adopsinya bisa membaca pikiran dan istrinya seorang assassin.',
                'type' => 'TV', 'source' => 'anime', 'status' => 'ongoing',
                'year' => 2022, 'total_episodes' => 37, 'rating' => 8.5, 'duration' => 24,
                'studio' => 'CloverWorks', 'release_day' => 'Saturday',
                'poster' => 'https://cdn.myanimelist.net/images/anime/1441/122795.jpg',
                'banner' => 'https://wallpapers.com/images/featured/spy-x-family-9bz3l1lz0prrlk46.jpg',
                'genres' => ['Action','Comedy','Slice of Life'],
            ],
            [
                'title' => 'Frieren: Beyond Journey\'s End',
                'alt_title' => 'Sousou no Frieren',
                'synopsis' => 'Setelah party pahlawan mengalahkan Raja Iblis, peri Frieren memulai perjalanan baru memahami arti kehidupan dan manusia.',
                'type' => 'TV', 'source' => 'anime', 'status' => 'completed',
                'year' => 2023, 'total_episodes' => 28, 'rating' => 9.3, 'duration' => 24,
                'studio' => 'Madhouse', 'release_day' => 'Friday',
                'poster' => 'https://cdn.myanimelist.net/images/anime/1015/138006.jpg',
                'banner' => 'https://wallpapers.com/images/featured/frieren-iqi7zfmtw6kew6e5.jpg',
                'is_featured' => true,
                'genres' => ['Adventure','Drama','Fantasy'],
            ],
        ];

        foreach ($samples as $row) {
            $studio = Studio::firstOrCreate(['name' => $row['studio']]);
            $genres = collect($row['genres'])->map(fn ($name) => Genre::firstOrCreate(['name' => $name]))->pluck('id')->toArray();

            $anime = Anime::updateOrCreate(
                ['title' => $row['title']],
                array_filter([
                    'alt_title' => $row['alt_title'] ?? null,
                    'synopsis' => $row['synopsis'],
                    'type' => $row['type'],
                    'source' => $row['source'],
                    'status' => $row['status'],
                    'year' => $row['year'],
                    'total_episodes' => $row['total_episodes'],
                    'rating' => $row['rating'],
                    'duration' => $row['duration'],
                    'studio_id' => $studio->id,
                    'release_day' => $row['release_day'],
                    'poster' => $row['poster'],
                    'banner' => $row['banner'],
                    'is_featured' => $row['is_featured'] ?? false,
                    'views' => rand(5000, 200000),
                ], fn($v) => $v !== null && $v !== ''),
            );

            $anime->genres()->sync($genres);

            // Create 3 sample episodes with public Big Buck Bunny video sources
            for ($i = 1; $i <= 3; $i++) {
                $ep = Episode::firstOrCreate(
                    ['anime_id' => $anime->id, 'number' => $i],
                    [
                        'title' => 'Episode ' . $i,
                        'slug' => 'episode-' . $i,
                        'duration' => $row['duration'] * 60,
                        'views' => rand(100, 5000),
                    ],
                );
                if (!$ep->sources()->exists()) {
                    VideoSource::create([
                        'episode_id' => $ep->id,
                        'server_name' => 'Server Demo',
                        'type' => 'mp4',
                        'url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
                        'quality' => '720p',
                        'language' => 'sub',
                        'sort_order' => 0,
                    ]);
                    VideoSource::create([
                        'episode_id' => $ep->id,
                        'server_name' => 'Server HLS',
                        'type' => 'm3u8',
                        'url' => 'https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8',
                        'quality' => '1080p',
                        'language' => 'sub',
                        'sort_order' => 1,
                    ]);
                }
            }
        }
    }
}
