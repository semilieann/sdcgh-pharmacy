<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Run notification checks every 4 hours to detect low stock, expiring batches, etc.
        // (Runs frequently enough to catch issues, but not so often that users get overwhelmed)
        $schedule->command('notifications:check')->cron('0 */4 * * *');
        
        // Cleanup old read notifications daily at 2 AM (keeps only last 7 days of read notifications)
        $schedule->command('notifications:cleanup --days=7')->dailyAt('02:00');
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
