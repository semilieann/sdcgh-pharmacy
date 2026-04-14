<?php

namespace App\Notifications;

use App\Models\Purchase;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BatchStockAwaitingApprovalNotification extends Notification
{
    use Queueable;

    protected $purchase;
    protected $pendingBatchCount;

    public function __construct(Purchase $purchase, int $pendingBatchCount)
    {
        $this->purchase = $purchase;
        $this->pendingBatchCount = $pendingBatchCount;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Batch Stock Approval Required',
            'message' => "Purchase #{$this->purchase->id} (Invoice: {$this->purchase->invoice_number}) has {$this->pendingBatchCount} batch(es) awaiting approval",
            'purchase_id' => $this->purchase->id,
            'type' => 'batch_stock_approval',
            'action_url' => route('backend.admin.batch-stocks.approvals.index'),
        ];
    }
}
