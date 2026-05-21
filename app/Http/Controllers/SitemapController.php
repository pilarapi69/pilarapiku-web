<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Genre;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('sitemap.xml', 3600, function () {
            $urls = [
                ['loc' => url('/'), 'priority' => '1.0', 'lastmod' => now()->toIso8601String()],
                ['loc' => route('anime.index'), 'priority' => '0.9'],
                ['loc' => route('anime.schedule'), 'priority' => '0.8'],
                ['loc' => route('premium.plans'), 'priority' => '0.7'],
            ];
            foreach (Anime::query()->select(['slug', 'updated_at'])->cursor() as $anime) {
                $urls[] = [
                    'loc' => route('anime.show', $anime->slug),
                    'priority' => '0.8',
                    'lastmod' => $anime->updated_at?->toIso8601String(),
                ];
            }
            foreach (Episode::query()->with('anime:id,slug')->select(['id', 'anime_id', 'slug', 'updated_at'])->cursor() as $ep) {
                if (!$ep->anime) continue;
                $urls[] = [
                    'loc' => route('episode.show', ['anime' => $ep->anime->slug, 'episode' => $ep->slug]),
                    'priority' => '0.7',
                    'lastmod' => $ep->updated_at?->toIso8601String(),
                ];
            }
            foreach (Genre::query()->select(['slug'])->cursor() as $genre) {
                $urls[] = ['loc' => route('genre.show', $genre->slug), 'priority' => '0.6'];
            }
            $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
            foreach ($urls as $u) {
                $xml .= "  <url>\n    <loc>" . htmlspecialchars($u['loc']) . "</loc>\n";
                if (!empty($u['lastmod'])) $xml .= "    <lastmod>{$u['lastmod']}</lastmod>\n";
                if (!empty($u['priority'])) $xml .= "    <priority>{$u['priority']}</priority>\n";
                $xml .= "  </url>\n";
            }
            $xml .= '</urlset>';
            return $xml;
        });
        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /profile\nDisallow: /api\nSitemap: " . url('/sitemap.xml') . "\n";
        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
