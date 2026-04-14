<?php

namespace App\Console\Commands;

use App\Models\Notification;
use Illuminate\Console\Command;

class ClearNotifications extends Command
{
    protected $signature = 'notifications:clear {--confirm : Skip confirmation prompt}';

    protected $description = 'Delete ALL notifications from the database';

    public function handle()
    {
        if (!$this->option('confirm')) {
            if (!$this->confirm('Warning: This will DELETE ALL notifications. Continue?')) {
                $this->info('Cancelled.');
                return;
            }
        }

        $count = Notification::count();
        Notification::truncate();

        $this->info("Deleted {$count} notifications. Database cleared.");
    }
}
