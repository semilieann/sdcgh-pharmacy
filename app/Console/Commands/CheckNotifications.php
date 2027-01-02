<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use Illuminate\Console\Command;

class CheckNotifications extends Command
{
    protected $signature = 'notifications:check';

    protected $description = 'Run all notification checks (low stock, expiring, etc.)';

    public function handle()
    {
        $this->info('Running notification checks...');
        
        try {
            if (!NotificationService::runAllChecks()) {
                throw new \RuntimeException('some checks failed, see the log');
            }
            $this->info('✓ Notification checks completed successfully.');
        } catch (\Exception $e) {
            $this->error('Error running notification checks: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
