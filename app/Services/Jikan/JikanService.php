<?php

namespace App\Services\Jikan;

use App\Models\Anime;
use App\Models\Genre;
use App\Models\Studio;
use GuzzleHttp\Client;
use Illuminate\Support\Str;
use Throwable;

/**
 * Jikan v4 API client (https://docs.api.jikan.moe/).
 * No API key required. Public, rate-limited to ~3 req/sec.
 */
class JikanService
{
    private const BASE_URL = 'https://api.jikan.moe/v4';

    private Client $http;

    public function __construct(?Client $http = null)
    {
        $this->http = $http ?? new Client([
            'base_uri' => self::BASE_URL . '/',
            'timeout' => 20,
            'headers' => ['Accept' => 'application/json'],
        ]);
    }

    public function get(string $path, array $query = []): array
    {
        try {
            $res = $this->http->get(ltrim($path, '/'), ['query' => $query]);
            $payload = json_decode((string) $res->getBody(), true);
            return is_array($payload) ? $payload : [];
        } catch (Throwable $e) {
            report($e);
            return [];
        }
    }

    public function topAnime(int $page = 1, int $limit = 25): array
    {
        return $this->get('top/anime', ['page' => $page, 'limit' => $limit])['data'] ?? [];
    }

    public function seasonNow(int $page = 1, int $limit = 25): array
    {
        return $this->get('seasons/now', ['page' => $page, 'limit' => $limit])['data'] ?? [];
    }

    public function seasonUpcoming(int $page = 1, int $limit = 25): array
    {
        return $this->get('seasons/upcoming', ['page' => $page, 'limit' => $limit])['data'] ?? [];
    }

    public function schedule(string $day): array
    {
        return $this->get('schedules', ['filter' => $day])['data'] ?? [];
    }

    public function searchAnime(string $query, int $limit = 25): array
    {
        return $this->get('anime', ['q' => $query, 'limit' => $limit])['data'] ?? [];
    }

    public function getAnimeFull(int $malId): array
    {
        return $this->get("anime/{$malId}/full")['data'] ?? [];
    }

    public function getEpisodes(int $malId, int $page = 1): array
    {
        return $this->get("anime/{$malId}/episodes", ['page' => $page])['data'] ?? [];
    }

    /**
     * Import a single Jikan anime payload into the local database.
     * Returns the saved Anime model.
     */
    public function importAnime(array $payload, string $source = 'anime'): ?Anime
    {
        if (empty($payload['mal_id']) || empty($payload['title'])) {
            return null;
        }

        $studio = null;
        if (!empty($payload['studios'][0]['name'])) {
            $studio = Studio::firstOrCreate(
                ['name' => $payload['studios'][0]['name']],
                ['slug' => Str::slug($payload['studios'][0]['name'])],
            );
        }

        $status = match (strtolower($payload['status'] ?? '')) {
            'currently airing', 'airing', 'ongoing' => 'ongoing',
            'finished airing', 'finished', 'completed' => 'completed',
            default => 'upcoming',
        };

        $type = $payload['type'] ?? 'TV';
        if (!in_array($type, ['TV', 'Movie', 'OVA', 'ONA', 'Special', 'Donghua'], true)) {
            $type = 'TV';
        }
        if ($source === 'donghua') {
            $type = 'Donghua';
        }

        $animeData = [
            'title' => $payload['title'],
            'alt_title' => $payload['title_english'] ?? $payload['title_japanese'] ?? null,
            'slug' => Anime::uniqueSlug($payload['title']),
            'synopsis' => $payload['synopsis'] ?? null,
            'poster' => $payload['images']['jpg']['large_image_url'] ?? $payload['images']['jpg']['image_url'] ?? null,
            'banner' => $payload['trailer']['images']['maximum_image_url'] ?? null,
            'trailer_url' => $payload['trailer']['url'] ?? null,
            'type' => $type,
            'source' => $source,
            'status' => $status,
            'country' => $source === 'donghua' ? 'China' : 'Japan',
            'year' => $payload['year'] ?? (isset($payload['aired']['from']) ? (int) substr($payload['aired']['from'], 0, 4) : null),
            'season' => $payload['season'] ?? null,
            'total_episodes' => (int) ($payload['episodes'] ?? 0),
            'rating' => (float) ($payload['score'] ?? 0),
            'duration' => $this->parseDuration($payload['duration'] ?? ''),
            'studio_id' => $studio?->id,
            'mal_id' => $payload['mal_id'],
            'released_at' => !empty($payload['aired']['from']) ? substr($payload['aired']['from'], 0, 10) : null,
            'release_day' => $payload['broadcast']['day'] ?? null,
            'meta_title' => $payload['title'] . ' - Streaming ' . ($source === 'donghua' ? 'Donghua' : 'Anime'),
            'meta_description' => Str::limit(strip_tags((string) ($payload['synopsis'] ?? '')), 160),
        ];

        $anime = Anime::updateOrCreate(['mal_id' => $payload['mal_id']], $animeData);

        // Genres
        $genreIds = [];
        foreach (($payload['genres'] ?? []) as $g) {
            if (empty($g['name'])) continue;
            $genre = Genre::firstOrCreate(['name' => $g['name']], ['slug' => Str::slug($g['name'])]);
            $genreIds[] = $genre->id;
        }
        foreach (($payload['themes'] ?? []) as $g) {
            if (empty($g['name'])) continue;
            $genre = Genre::firstOrCreate(['name' => $g['name']], ['slug' => Str::slug($g['name'])]);
            $genreIds[] = $genre->id;
        }
        if (!empty($genreIds)) {
            $anime->genres()->sync(array_unique($genreIds));
        }

        return $anime;
    }

    private function parseDuration(string $duration): int
    {
        if (preg_match('/(\d+)\s*min/', $duration, $m)) {
            return (int) $m[1];
        }
        return 0;
    }
}
