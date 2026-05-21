<?php

namespace App\Console\Commands;

use App\Services\Jikan\JikanService;
use Illuminate\Console\Command;

class JikanImportTop extends Command
{
    protected $signature = 'jikan:import-top {--pages=2} {--source=anime}';

    protected $description = 'Import top anime from Jikan API';

    public function handle(JikanService $jikan): int
    {
        $pages = (int) $this->option('pages');
        $source = (string) $this->option('source');

        $count = 0;
        for ($p = 1; $p <= $pages; $p++) {
            $this->info("Fetching page {$p}...");
            $list = $jikan->topAnime($p, 25);
            foreach ($list as $item) {
                $imported = $jikan->importAnime($item, $source);
                if ($imported) {
                    $count++;
                    $this->line(" - imported #{$imported->id} {$imported->title}");
                }
                usleep(400000); // respect rate limit ~2.5 req/sec
            }
        }

        $this->info("Done. Imported {$count} entries.");
        return self::SUCCESS;
    }
}
