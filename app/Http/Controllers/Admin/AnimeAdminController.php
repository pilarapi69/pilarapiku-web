<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Genre;
use App\Models\Studio;
use App\Services\Jikan\JikanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AnimeAdminController extends Controller
{
    public function index(Request $request): View
    {
        $query = Anime::query()->with('genres');
        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where('title', 'like', "%{$q}%");
        }
        if ($request->filled('source')) {
            $query->where('source', $request->string('source'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        $animes = $query->latest()->paginate(20)->withQueryString();
        return view('admin.anime.index', compact('animes'));
    }

    public function create(): View
    {
        return view('admin.anime.form', [
            'anime' => new Anime(),
            'genres' => Genre::orderBy('name')->get(),
            'studios' => Studio::orderBy('name')->get(),
        ]);
    }

    public function edit(Anime $anime): View
    {
        return view('admin.anime.form', [
            'anime' => $anime,
            'genres' => Genre::orderBy('name')->get(),
            'studios' => Studio::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAnime($request);
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Anime::uniqueSlug($data['title']);
        $this->handleImages($request, $data);
        $anime = Anime::create($data);
        $anime->genres()->sync($request->input('genres', []));
        return redirect()->route('admin.anime.index')->with('success', 'Anime ditambahkan.');
    }

    public function update(Request $request, Anime $anime): RedirectResponse
    {
        $data = $this->validateAnime($request, $anime);
        if (!empty($data['slug'])) {
            $data['slug'] = Str::slug($data['slug']);
        } else {
            $data['slug'] = $anime->slug;
        }
        $this->handleImages($request, $data, $anime);
        $anime->update($data);
        $anime->genres()->sync($request->input('genres', []));
        return redirect()->route('admin.anime.index')->with('success', 'Anime diperbarui.');
    }

    public function destroy(Anime $anime): RedirectResponse
    {
        $anime->delete();
        return back()->with('success', 'Anime dihapus.');
    }

    public function bulkImport(Request $request, JikanService $jikan): RedirectResponse
    {
        $request->validate([
            'mode' => 'required|in:top,season,upcoming,search',
            'query' => 'nullable|string|max:100',
            'pages' => 'nullable|integer|min:1|max:5',
            'source' => 'nullable|in:anime,donghua',
        ]);
        $source = $request->input('source', 'anime');
        $pages = (int) ($request->input('pages') ?? 1);
        $list = [];
        switch ($request->input('mode')) {
            case 'top':
                for ($p = 1; $p <= $pages; $p++) {
                    $list = array_merge($list, $jikan->topAnime($p, 25));
                    usleep(400000);
                }
                break;
            case 'season':
                $list = $jikan->seasonNow(1, 25);
                break;
            case 'upcoming':
                $list = $jikan->seasonUpcoming(1, 25);
                break;
            case 'search':
                $list = $jikan->searchAnime((string) $request->input('query', ''), 25);
                break;
        }
        $imported = 0;
        foreach ($list as $item) {
            if ($jikan->importAnime($item, $source)) $imported++;
            usleep(400000);
        }
        return back()->with('success', "Berhasil import {$imported} anime dari Jikan.");
    }

    private function validateAnime(Request $request, ?Anime $anime = null): array
    {
        $unique = $anime ? Str::slug($request->input('slug', '')) ?: $anime->slug : null;
        return $request->validate([
            'title' => 'required|string|max:200',
            'alt_title' => 'nullable|string|max:200',
            'slug' => $anime
                ? ['nullable', 'string', 'max:200', "unique:animes,slug,{$anime->id}"]
                : ['nullable', 'string', 'max:200', 'unique:animes,slug'],
            'synopsis' => 'nullable|string',
            'type' => 'required|in:TV,Movie,OVA,ONA,Special,Donghua',
            'source' => 'required|in:anime,donghua',
            'status' => 'required|in:ongoing,completed,upcoming',
            'country' => 'nullable|string|max:64',
            'year' => 'nullable|integer|min:1900|max:2100',
            'season' => 'nullable|string|max:32',
            'total_episodes' => 'nullable|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:10',
            'duration' => 'nullable|integer|min:0',
            'studio_id' => 'nullable|exists:studios,id',
            'trailer_url' => 'nullable|url',
            'is_featured' => 'nullable|boolean',
            'is_premium' => 'nullable|boolean',
            'released_at' => 'nullable|date',
            'release_day' => 'nullable|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'poster_file' => 'nullable|image|max:4096',
            'banner_file' => 'nullable|image|max:8192',
            'poster_url' => 'nullable|url',
            'banner_url' => 'nullable|url',
        ]);
    }

    private function handleImages(Request $request, array &$data, ?Anime $anime = null): void
    {
        if ($request->hasFile('poster_file')) {
            if ($anime && $anime->poster && !Str::startsWith($anime->poster, ['http://','https://'])) Storage::disk('public')->delete($anime->poster);
            $data['poster'] = $request->file('poster_file')->store('posters', 'public');
        } elseif (!empty($data['poster_url'])) {
            $data['poster'] = $data['poster_url'];
        }
        if ($request->hasFile('banner_file')) {
            if ($anime && $anime->banner && !Str::startsWith($anime->banner, ['http://','https://'])) Storage::disk('public')->delete($anime->banner);
            $data['banner'] = $request->file('banner_file')->store('banners', 'public');
        } elseif (!empty($data['banner_url'])) {
            $data['banner'] = $data['banner_url'];
        }
        unset($data['poster_file'], $data['banner_file'], $data['poster_url'], $data['banner_url']);
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['is_premium'] = (bool) ($data['is_premium'] ?? false);
    }
}
