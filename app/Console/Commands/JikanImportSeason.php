<?php

namespace App\Console\Commands;

use App\Services\Jikan\JikanService;
use Illuminate\Console\Command;

class JikanImportSeason extends Command
{
    protected $signature = 'jikan:import-season {--upcoming}';

    protected $description = 'Import current or upcoming season anime from Jikan API';

    public function handle(JikanService $jikan): int
    {
        $upcoming = (bool) $this->option('upcoming');
        $list = $upcoming ? $jikan->seasonUpcoming(1, 25) : $jikan->seasonNow(1, 25);

        $count = 0;
        foreach ($list as $item) {
            $imported = $jikan->importAnime($item, 'anime');
            if ($imported) {
                $count++;
                $this->line(" - imported #{$imported->id} {$imported->title}");
            }
            usleep(400000);
        }

        $this->info("Imported {$count} entries.");
        return self::SUCCESS;
    }
}
