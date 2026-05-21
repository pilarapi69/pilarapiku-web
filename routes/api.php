<?php

use App\Http\Controllers\AnimeController;
use App\Models\Anime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/anime/latest', function () {
    return Anime::with('genres')->latest('updated_at')->limit(20)->get();
});

Route::get('/anime/popular', function () {
    return Anime::orderByDesc('views')->limit(20)->get();
});

Route::get('/anime/{anime:slug}', function (Anime $anime) {
    return $anime->load('genres', 'studio', 'episodes');
});

Route::get('/search', [AnimeController::class, 'searchAjax']);

Route::middleware('auth:sanctum')->get('/me', fn (Request $r) => $r->user());
