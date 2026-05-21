<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AnimeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\PremiumController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Public storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/anime', [AnimeController::class, 'index'])->name('anime.index');
Route::get('/donghua', function () {
    return app(AnimeController::class)->index(request()->merge(['source' => 'donghua']));
})->name('donghua.index');
Route::get('/search', [AnimeController::class, 'index'])->name('search');
Route::get('/schedule', [AnimeController::class, 'schedule'])->name('anime.schedule');
Route::get('/genre/{genre:slug}', [AnimeController::class, 'genre'])->name('genre.show');
Route::get('/studio/{studio:slug}', [AnimeController::class, 'studio'])->name('studio.show');
Route::get('/anime/{anime:slug}', [AnimeController::class, 'show'])->name('anime.show');
Route::get('/anime/{anime}/episode/{episode}', [EpisodeController::class, 'show'])->name('episode.show');

// AJAX search
Route::get('/api/search', [AnimeController::class, 'searchAjax'])->name('api.search');

// SEO
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// User area
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::get('/history', [ProfileController::class, 'history'])->name('profile.history');
    Route::get('/bookmarks', [ProfileController::class, 'bookmarks'])->name('profile.bookmarks');

    Route::post('/anime/{anime:slug}/bookmark', [InteractionController::class, 'toggleBookmark'])->name('anime.bookmark');
    Route::post('/anime/{anime:slug}/rate', [InteractionController::class, 'rate'])->name('anime.rate');
    Route::post('/anime/{anime:slug}/comment', [InteractionController::class, 'commentAnime'])->name('anime.comment');
    Route::post('/episode/{episode}/comment', [InteractionController::class, 'commentEpisode'])->name('episode.comment');
    Route::post('/comment/{comment}/like', [InteractionController::class, 'likeComment'])->name('comment.like');
    Route::post('/episode/{episode}/progress', [EpisodeController::class, 'trackProgress'])->name('episode.progress');
});

// Premium
Route::get('/premium', [PremiumController::class, 'plans'])->name('premium.plans');
Route::middleware('auth')->group(function () {
    Route::get('/premium/checkout/{plan:slug}', [PremiumController::class, 'checkout'])->name('premium.checkout');
    Route::post('/premium/pay/{plan:slug}', [PremiumController::class, 'pay'])->name('premium.pay');
    Route::get('/premium/success/{code}', [PremiumController::class, 'success'])->name('premium.success');
    Route::get('/premium/cancel/{code}', [PremiumController::class, 'cancel'])->name('premium.cancel');
});

// Payment webhooks (no CSRF). Use signed/host-protected gateway secrets to verify.
Route::post('/payment/webhook/{gateway}', [PremiumController::class, 'webhook'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('payment.webhook');

// Admin Panel
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/anime', [Admin\AnimeAdminController::class, 'index'])->name('anime.index');
    Route::get('/anime/create', [Admin\AnimeAdminController::class, 'create'])->name('anime.create');
    Route::post('/anime', [Admin\AnimeAdminController::class, 'store'])->name('anime.store');
    Route::get('/anime/{anime}/edit', [Admin\AnimeAdminController::class, 'edit'])->name('anime.edit');
    Route::patch('/anime/{anime}', [Admin\AnimeAdminController::class, 'update'])->name('anime.update');
    Route::delete('/anime/{anime}', [Admin\AnimeAdminController::class, 'destroy'])->name('anime.destroy');
    Route::post('/anime/bulk-import', [Admin\AnimeAdminController::class, 'bulkImport'])->name('anime.bulkImport');

    Route::get('/anime/{anime}/episodes', [Admin\EpisodeAdminController::class, 'index'])->name('anime.episode.index');
    Route::get('/anime/{anime}/episodes/create', [Admin\EpisodeAdminController::class, 'create'])->name('anime.episode.create');
    Route::post('/anime/{anime}/episodes', [Admin\EpisodeAdminController::class, 'store'])->name('anime.episode.store');
    Route::get('/anime/{anime}/episodes/{episode}/edit', [Admin\EpisodeAdminController::class, 'edit'])->name('anime.episode.edit');
    Route::patch('/anime/{anime}/episodes/{episode}', [Admin\EpisodeAdminController::class, 'update'])->name('anime.episode.update');
    Route::delete('/anime/{anime}/episodes/{episode}', [Admin\EpisodeAdminController::class, 'destroy'])->name('anime.episode.destroy');
    Route::post('/anime/{anime}/episodes/batch', [Admin\EpisodeAdminController::class, 'batchCreate'])->name('anime.episode.batch');

    Route::resource('users', Admin\UserAdminController::class)->only(['index', 'update', 'destroy']);
    Route::resource('genres', Admin\GenreAdminController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('studios', Admin\StudioAdminController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('plans', Admin\PlanAdminController::class)->except(['show']);
    Route::resource('coupons', Admin\CouponAdminController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/transactions', [Admin\TransactionAdminController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/{transaction}/mark-paid', [Admin\TransactionAdminController::class, 'markPaid'])->name('transactions.markPaid');

    Route::get('/settings', [Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::get('/settings/backup', [Admin\SettingsController::class, 'backup'])->name('settings.backup');

    Route::resource('ads', Admin\AdsController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('sliders', Admin\SliderAdminController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('comments', Admin\CommentAdminController::class)->only(['index', 'update', 'destroy']);
    Route::get('/import', [Admin\ImportController::class, 'index'])->name('import.index');
});
