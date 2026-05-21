<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Download;
use App\Models\Episode;
use App\Models\Subtitle;
use App\Models\VideoSource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EpisodeAdminController extends Controller
{
    public function index(Anime $anime): View
    {
        $episodes = $anime->episodes()->orderBy('number')->paginate(50);
        return view('admin.episode.index', compact('anime', 'episodes'));
    }

    public function create(Anime $anime): View
    {
        return view('admin.episode.form', [
            'anime' => $anime,
            'episode' => new Episode(['anime_id' => $anime->id]),
        ]);
    }

    public function edit(Anime $anime, Episode $episode): View
    {
        abort_unless($episode->anime_id === $anime->id, 404);
        $episode->load('sources', 'subtitles', 'downloads');
        return view('admin.episode.form', compact('anime', 'episode'));
    }

    public function store(Request $request, Anime $anime): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['anime_id'] = $anime->id;
        $data['slug'] = $data['slug'] ?? 'episode-' . rtrim(rtrim((string) $data['number'], '0'), '.');
        if ($request->hasFile('thumbnail_file')) {
            $data['thumbnail'] = $request->file('thumbnail_file')->store('episodes', 'public');
        } elseif (!empty($data['thumbnail_url'])) {
            $data['thumbnail'] = $data['thumbnail_url'];
        }
        unset($data['thumbnail_file'], $data['thumbnail_url']);

        $episode = Episode::create($data);
        $this->syncRelations($request, $episode);
        $anime->update(['total_episodes' => max($anime->total_episodes, $anime->episodes()->count())]);

        return redirect()->route('admin.anime.episode.index', $anime)->with('success', 'Episode disimpan.');
    }

    public function update(Request $request, Anime $anime, Episode $episode): RedirectResponse
    {
        abort_unless($episode->anime_id === $anime->id, 404);
        $data = $this->validateData($request, $episode);
        if ($request->hasFile('thumbnail_file')) {
            if ($episode->thumbnail && !Str::startsWith($episode->thumbnail, ['http://','https://'])) Storage::disk('public')->delete($episode->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail_file')->store('episodes', 'public');
        } elseif (!empty($data['thumbnail_url'])) {
            $data['thumbnail'] = $data['thumbnail_url'];
        }
        unset($data['thumbnail_file'], $data['thumbnail_url']);
        $episode->update($data);
        $this->syncRelations($request, $episode);
        return redirect()->route('admin.anime.episode.index', $anime)->with('success', 'Episode diperbarui.');
    }

    public function destroy(Anime $anime, Episode $episode): RedirectResponse
    {
        abort_unless($episode->anime_id === $anime->id, 404);
        $episode->delete();
        return back()->with('success', 'Episode dihapus.');
    }

    public function batchCreate(Request $request, Anime $anime): RedirectResponse
    {
        $data = $request->validate([
            'from' => 'required|integer|min:1',
            'to' => 'required|integer|gte:from',
            'is_premium' => 'nullable|boolean',
        ]);
        for ($i = (int) $data['from']; $i <= (int) $data['to']; $i++) {
            Episode::firstOrCreate(
                ['anime_id' => $anime->id, 'number' => $i],
                [
                    'slug' => 'episode-' . $i,
                    'title' => 'Episode ' . $i,
                    'is_premium' => (bool) ($data['is_premium'] ?? false),
                ],
            );
        }
        $anime->update(['total_episodes' => $anime->episodes()->count()]);
        return back()->with('success', 'Episode batch dibuat.');
    }

    private function validateData(Request $request, ?Episode $episode = null): array
    {
        return $request->validate([
            'number' => 'required|numeric|min:0',
            'title' => 'nullable|string|max:200',
            'slug' => 'nullable|string|max:120',
            'duration' => 'nullable|integer|min:0',
            'is_premium' => 'nullable|boolean',
            'air_date' => 'nullable|date',
            'description' => 'nullable|string',
            'thumbnail_file' => 'nullable|image|max:4096',
            'thumbnail_url' => 'nullable|url',
            'sources' => 'nullable|array',
            'sources.*.server_name' => 'nullable|string|max:64',
            'sources.*.type' => 'nullable|in:mp4,m3u8,embed',
            'sources.*.url' => 'nullable|string|max:1000',
            'sources.*.quality' => 'nullable|string|max:32',
            'sources.*.language' => 'nullable|string|max:32',
            'subtitles' => 'nullable|array',
            'subtitles.*.language' => 'nullable|string|max:16',
            'subtitles.*.label' => 'nullable|string|max:64',
            'subtitles.*.url' => 'nullable|string|max:1000',
            'downloads' => 'nullable|array',
            'downloads.*.quality' => 'nullable|string|max:32',
            'downloads.*.label' => 'nullable|string|max:64',
            'downloads.*.url' => 'nullable|string|max:1000',
        ]);
    }

    private function syncRelations(Request $request, Episode $episode): void
    {
        VideoSource::where('episode_id', $episode->id)->delete();
        foreach ((array) $request->input('sources', []) as $i => $row) {
            if (empty($row['url'])) continue;
            VideoSource::create([
                'episode_id' => $episode->id,
                'server_name' => $row['server_name'] ?: 'Server ' . ($i + 1),
                'type' => $row['type'] ?: 'mp4',
                'url' => $row['url'],
                'quality' => $row['quality'] ?: '720p',
                'language' => $row['language'] ?: 'sub',
                'sort_order' => $i,
            ]);
        }
        Subtitle::where('episode_id', $episode->id)->delete();
        foreach ((array) $request->input('subtitles', []) as $row) {
            if (empty($row['url'])) continue;
            Subtitle::create([
                'episode_id' => $episode->id,
                'language' => $row['language'] ?: 'id',
                'label' => $row['label'] ?: ($row['language'] ?: 'Indonesia'),
                'url' => $row['url'],
            ]);
        }
        Download::where('episode_id', $episode->id)->delete();
        foreach ((array) $request->input('downloads', []) as $i => $row) {
            if (empty($row['url'])) continue;
            Download::create([
                'episode_id' => $episode->id,
                'quality' => $row['quality'] ?: '720p',
                'label' => $row['label'] ?: $row['quality'] ?: 'Download',
                'url' => $row['url'],
                'sort_order' => $i,
            ]);
        }
    }
}
