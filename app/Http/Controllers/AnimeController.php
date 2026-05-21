<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Genre;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnimeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Anime::query()->with(['genres', 'studio']);

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('alt_title', 'like', "%{$q}%");
            });
        }

        if ($request->filled('genre')) {
            $slug = $request->string('genre');
            $query->whereHas('genres', fn($g) => $g->where('slug', $slug));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }
        if ($request->filled('source')) {
            $query->where('source', $request->string('source'));
        }
        if ($request->filled('year')) {
            $query->where('year', (int) $request->input('year'));
        }
        if ($request->filled('studio')) {
            $slug = $request->string('studio');
            $query->whereHas('studio', fn($s) => $s->where('slug', $slug));
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'popular' => $query->orderByDesc('views'),
            'rating' => $query->orderByDesc('rating'),
            'az' => $query->orderBy('title'),
            'za' => $query->orderByDesc('title'),
            default => $query->latest('updated_at'),
        };

        $animes = $query->paginate(24)->withQueryString();
        $genres = Genre::orderBy('name')->get();
        $studios = Studio::orderBy('name')->get();
        $years = Anime::query()->whereNotNull('year')->distinct()->orderByDesc('year')->pluck('year');

        return view('anime.index', compact('animes', 'genres', 'studios', 'years'));
    }

    public function show(Anime $anime): View
    {
        $anime->load(['genres', 'studio', 'episodes' => fn($q) => $q->orderBy('number')]);
        $anime->increment('views');

        $related = Anime::query()
            ->whereHas('genres', fn($g) => $g->whereIn('genres.id', $anime->genres->pluck('id')))
            ->where('id', '!=', $anime->id)
            ->limit(8)
            ->get();

        $rating = null;
        if (auth()->check()) {
            $rating = $anime->ratings()->where('user_id', auth()->id())->first();
        }

        $comments = $anime->comments()
            ->with(['user', 'replies.user'])
            ->whereNull('parent_id')
            ->where('status', 'visible')
            ->latest()
            ->limit(20)
            ->get();

        return view('anime.show', compact('anime', 'related', 'rating', 'comments'));
    }

    public function genre(Genre $genre): View
    {
        $animes = $genre->animes()->with('genres')->latest('updated_at')->paginate(24);
        return view('anime.genre', compact('genre', 'animes'));
    }

    public function studio(Studio $studio): View
    {
        $animes = $studio->animes()->with('genres')->latest('updated_at')->paginate(24);
        return view('anime.studio', compact('studio', 'animes'));
    }

    public function schedule(): View
    {
        $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
        $schedule = [];
        foreach ($days as $day) {
            $schedule[$day] = Anime::ongoing()->where('release_day', $day)->orderBy('title')->get();
        }
        return view('anime.schedule', compact('schedule'));
    }

    public function searchAjax(Request $request)
    {
        $q = trim((string) $request->input('q'));
        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }
        $results = Anime::query()
            ->where('title', 'like', "%{$q}%")
            ->orWhere('alt_title', 'like', "%{$q}%")
            ->limit(8)
            ->get(['id', 'slug', 'title', 'poster', 'year', 'type', 'rating'])
            ->map(fn($a) => [
                'title' => $a->title,
                'year' => $a->year,
                'type' => $a->type,
                'rating' => $a->rating,
                'poster' => $a->posterUrl(),
                'url' => route('anime.show', $a),
            ]);
        return response()->json(['results' => $results]);
    }
}
