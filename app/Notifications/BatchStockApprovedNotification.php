<?php

namespace App\Notifications;

use App\Models\Purchase;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BatchStockApprovedNotification extends Notification
{
    use Queueable;

    protected $purchase;
    protected $approvedCount;

    public function __construct(Purchase $purchase, int $approvedCount)
    {
        $this->purchase = $purchase;
        $this->approvedCount = $approvedCount;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Batch Stock Approved',
            'message' => "{$this->approvedCount} batch(es) from Purchase #{$this->purchase->id} have been approved and added to inventory",
            'purchase_id' => $this->purchase->id,
            'type' => 'batch_stock_approved',
            'action_url' => route('backend.admin.batch-stocks.approvals.index'),
        ];
    }
}
