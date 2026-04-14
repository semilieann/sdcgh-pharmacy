<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Purchase;
use App\Models\PurchaseItem;

class TestBatchNumber extends Command
{
    protected $signature = 'test:batch';
    protected $description = 'Test batch number generation';

    public function handle()
    {
        $this->info('====== BATCH NUMBER GENERATION TEST ======');
        $this->info('Time: ' . date('Y-m-d H:i:s'));
        $this->newLine();

        // Test 1: Generate 5 batch numbers
        $this->info('TEST 1: Generate 5 Batch Numbers');
        $this->line(str_repeat('=', 40));
        
        for ($i = 0; $i < 5; $i++) {
            $batch = Purchase::generateBatchNumber();
            $this->line(($i + 1) . '. ' . $batch);
        }

        $this->newLine();
        $this->info('TEST 2: Last 10 Batch Numbers in Database');
        $this->line(str_repeat('=', 40));

        $items = PurchaseItem::select('batch_number', 'product_id', 'created_at')
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        if ($items->count() > 0) {
            foreach ($items as $item) {
                $this->line('Batch: ' . $item->batch_number . ' | Product: ' . $item->product_id . ' | Created: ' . $item->created_at);
            }
        } else {
            $this->warn('No purchase items found in database.');
        }

        $this->newLine();
        $this->info('DONE!');
    }
}
