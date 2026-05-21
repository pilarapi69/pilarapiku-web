<?php

namespace App\Http\Middleware;

use App\Models\Ad;
use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        $settings = Setting::allSettings();

        $maintenance = filter_var($settings['maintenance_mode'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if ($maintenance && !$request->is('admin*') && !$request->is('login') && !$request->is('logout')) {
            $user = $request->user();
            if (!$user || !$user->isAdmin()) {
                return response()->view('errors.maintenance', ['settings' => $settings], 503);
            }
        }

        $ads = Cache::remember('active_ads', 600, function () {
            return Ad::query()
                ->where('is_active', true)
                ->get()
                ->filter(fn ($ad) => $ad->isCurrentlyActive())
                ->groupBy('slot')
                ->map(fn ($group) => $group->first());
        });

        View::share('siteSettings', $settings);
        View::share('siteAds', $ads);

        return $next($request);
    }
}
