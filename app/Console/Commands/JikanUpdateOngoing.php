<?php

namespace App\Console\Commands;

use App\Models\Anime;
use App\Services\Jikan\JikanService;
use Illuminate\Console\Command;

class JikanUpdateOngoing extends Command
{
    protected $signature = 'jikan:update-ongoing';

    protected $description = 'Refresh metadata for ongoing anime from Jikan';

    public function handle(JikanService $jikan): int
    {
        $animes = Anime::query()->where('status', 'ongoing')->whereNotNull('mal_id')->get();
        $count = 0;
        foreach ($animes as $anime) {
            $full = $jikan->getAnimeFull($anime->mal_id);
            if (!empty($full)) {
                $jikan->importAnime($full, $anime->source);
                $count++;
                $this->line(" - updated {$anime->title}");
            }
            usleep(450000);
        }
        $this->info("Updated {$count} ongoing entries.");
        return self::SUCCESS;
    }
}
