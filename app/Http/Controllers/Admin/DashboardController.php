<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Episode;
use App\Models\Transaction;
use App\Models\User;
use App\Models\WatchHistory;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'premium' => User::where('is_premium', true)->count(),
            'animes' => Anime::count(),
            'episodes' => Episode::count(),
            'views' => Anime::sum('views'),
            'streamings_today' => WatchHistory::whereDate('updated_at', today())->count(),
            'revenue' => (float) Transaction::where('status', 'paid')->sum('amount'),
            'transactions_today' => Transaction::where('status', 'paid')->whereDate('paid_at', today())->count(),
        ];

        $latestUsers = User::latest()->limit(8)->get();
        $latestTransactions = Transaction::with('user', 'plan')->latest()->limit(8)->get();
        $topAnimes = Anime::orderByDesc('views')->limit(8)->get();

        $userChart = User::query()
            ->selectRaw("DATE(created_at) as d, COUNT(*) as c")
            ->where('created_at', '>=', now()->subDays(14))
            ->groupBy('d')
            ->orderBy('d')
            ->get();

        return view('admin.dashboard', compact('stats', 'latestUsers', 'latestTransactions', 'topAnimes', 'userChart'));
    }
}
