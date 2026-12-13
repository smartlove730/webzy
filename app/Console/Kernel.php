<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

/**
 * The console kernel handles Artisan command registration and
 * scheduling of tasks. Commands for generating AI content, sending
 * newsletters and cleanup tasks will be defined here in later phases.
 */
class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('instagram:sync-webzy')->hourly()->withoutOverlapping(10)
            ->when(fn () => filled(config('services.instagram_feed.facebook_page_token'))
                || filled(config('services.instagram_feed.token')));
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}