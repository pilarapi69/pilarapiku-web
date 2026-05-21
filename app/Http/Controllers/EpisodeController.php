<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\WatchHistory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EpisodeController extends Controller
{
    public function show(string $animeSlug, string $episodeSlug): View
    {
        $anime = Anime::where('slug', $animeSlug)->firstOrFail();
        $episode = $anime->episodes()->where('slug', $episodeSlug)->with(['sources', 'subtitles', 'downloads'])->firstOrFail();

        if (($episode->is_premium || $anime->is_premium) && (!auth()->check() || !auth()->user()->hasActivePremium())) {
            return view('episode.premium-locked', compact('anime', 'episode'));
        }

        $episode->increment('views');
        $anime->increment('views');

        $prev = $anime->episodes()->where('number', '<', $episode->number)->orderByDesc('number')->first();
        $next = $anime->episodes()->where('number', '>', $episode->number)->orderBy('number')->first();

        $allEpisodes = $anime->episodes()->orderBy('number')->get();

        $resume = null;
        if (auth()->check()) {
            $resume = WatchHistory::where([
                'user_id' => auth()->id(),
                'episode_id' => $episode->id,
            ])->first();
        }

        $comments = $episode->comments()
            ->with(['user', 'replies.user'])
            ->whereNull('parent_id')
            ->where('status', 'visible')
            ->latest()
            ->limit(20)
            ->get();

        return view('episode.show', compact('anime', 'episode', 'prev', 'next', 'allEpisodes', 'resume', 'comments'));
    }

    public function trackProgress(Request $request, Episode $episode)
    {
        if (!auth()->check()) return response()->json(['ok' => false], 401);
        $data = $request->validate([
            'current_time' => 'required|integer|min:0',
            'duration' => 'required|integer|min:0',
            'completed' => 'sometimes|boolean',
        ]);
        WatchHistory::updateOrCreate(
            ['user_id' => auth()->id(), 'episode_id' => $episode->id],
            [
                'anime_id' => $episode->anime_id,
                'current_time' => $data['current_time'],
                'duration' => $data['duration'],
                'completed' => $data['completed'] ?? false,
            ],
        );
        return response()->json(['ok' => true]);
    }
}
