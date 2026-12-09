<?php

use App\Jobs\ModerationNotifierJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new ModerationNotifierJob)->everyThirtyMinutes();

Schedule::command('queue:work --stop-when-empty --max-time=50')
    ->everyMinute()
    ->withoutOverlapping(5);

Schedule::command('promotions:sync-featured-progress')->everyThirtyMinutes();

Schedule::command('payments:verify-pending')->everyFiveMinutes();
