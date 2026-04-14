<?php

namespace App\Console\Commands;

use App\Models\Notification;
use Illuminate\Console\Command;

class CleanupNotifications extends Command
{
    protected $signature = 'notifications:cleanup {--days=30 : Delete read notifications older than X days}';

    protected $description = 'Remove old read notifications to clean up the database';

    public function handle()
    {
        $days = $this->option('days');
        $date = now()->subDays($days);

        $deleted = Notification::where('is_read', true)
            ->where('read_at', '<', $date)
            ->delete();

        $this->info("Deleted {$deleted} old read notifications (older than {$days} days).");
        
        // Show current unread count
        $unreadCount = Notification::where('is_read', false)->count();
        $this->info("Current unread notifications: {$unreadCount}");
    }
}
