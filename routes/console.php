<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Auto-fetch latest seasonal anime once a day.
Schedule::command('jikan:import-season')->dailyAt('03:00')->withoutOverlapping();
// Refresh ongoing anime metadata every 6 hours.
Schedule::command('jikan:update-ongoing')->everySixHours()->withoutOverlapping();
// Daily storage cleanup of unverified transactions older than 24h.
Schedule::command('app:cleanup-transactions')->daily();
