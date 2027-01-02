<?php

namespace App\Console\Commands;

use App\Models\Notification;
use Illuminate\Console\Command;

class PruneNotifications extends Command
{
    protected $signature = 'notifications:prune {--force : Actually delete notifications}';

    protected $description = 'Remove duplicate notifications, keeping only the most recent one per type+resource';

    public function handle()
    {
        $force = $this->option('force');
        
        // Get all notifications grouped by user + type + resource
        $duplicates = Notification::whereIn('type', Notification::ONGOING_TYPES)->get()
            ->groupBy(function ($notification) {
                return $notification->user_id . '_' . $notification->type . '_' . 
                       ($notification->product_id ?? 'null') . '_' . 
                       ($notification->batch_stock_id ?? 'null') . '_' . 
                       ($notification->purchase_id ?? 'null');
            });

        $deletedCount = 0;
        
        foreach ($duplicates as $group) {
            if ($group->count() > 1) {
                // Keep only the most recent, delete others
                $sorted = $group->sortByDesc('created_at');
                $toDelete = $sorted->skip(1)->pluck('id');
                
                if ($force) {
                    Notification::whereIn('id', $toDelete)->delete();
                    $deletedCount += $toDelete->count();
                } else {
                    $deletedCount += $toDelete->count();
                }
            }
        }

        if ($force) {
            $this->info("Deleted {$deletedCount} duplicate notifications.");
        } else {
            $this->info("Would delete {$deletedCount} duplicate notifications. Run with --force to actually delete.");
        }
        
        $remaining = Notification::count();
        $this->info("Total notifications remaining: {$remaining}");
    }
}
