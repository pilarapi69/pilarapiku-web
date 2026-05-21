<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Genre;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $sliders = Cache::remember('home.sliders', 600, function () {
            return Slider::with('anime')->where('is_active', true)->orderBy('sort_order')->get();
        });

        $trending = Cache::remember('home.trending', 300, function () {
            return Anime::with('genres')->trending()->limit(12)->get();
        });

        $ongoing = Cache::remember('home.ongoing', 300, function () {
            return Anime::with('genres')->ongoing()->latest('updated_at')->limit(12)->get();
        });

        $completed = Cache::remember('home.completed', 300, function () {
            return Anime::with('genres')->completed()->latest('updated_at')->limit(12)->get();
        });

        $donghua = Cache::remember('home.donghua', 300, function () {
            return Anime::with('genres')->donghua()->popular()->limit(12)->get();
        });

        $topViews = Cache::remember('home.topviews', 300, function () {
            return Anime::orderByDesc('views')->limit(10)->get();
        });

        $latestEpisodes = Cache::remember('home.latest_episodes', 180, function () {
            return Episode::with('anime')->orderByDesc('created_at')->limit(18)->get();
        });

        $recommendation = Cache::remember('home.recommendation', 600, function () {
            return Anime::with('genres')->inRandomOrder()->limit(8)->get();
        });

        $schedule = Cache::remember('home.schedule', 600, function () {
            $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
            $out = [];
            foreach ($days as $day) {
                $out[$day] = Anime::ongoing()->where('release_day', $day)->limit(8)->get();
            }
            return $out;
        });

        $genres = Cache::remember('home.genres', 3600, fn() => Genre::orderBy('name')->get());

        return view('home', compact(
            'sliders','trending','ongoing','completed','donghua',
            'topViews','latestEpisodes','recommendation','schedule','genres'
        ));
    }
}
