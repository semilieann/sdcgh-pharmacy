<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use Illuminate\Console\Command;

class CheckInventoryNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:check-inventory';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Check inventory for expiring, out of stock, and low stock products and create notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting inventory notification checks...');

        try {
            if (!NotificationService::runAllChecks()) {
                throw new \RuntimeException('some checks failed, see the log');
            }
            $this->info('Inventory notification checks completed successfully!');
            return 0;
        } catch (\Exception $e) {
            $this->error('Error during inventory checks: ' . $e->getMessage());
            return 1;
        }
    }
}
