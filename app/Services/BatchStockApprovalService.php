<?php

namespace App\Services;

use App\Models\BatchStock;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\User;
use App\Models\Notification;
use App\Enums\PurchaseStatus;
use App\Notifications\BatchStockAwaitingApprovalNotification;
use App\Notifications\BatchStockApprovedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class BatchStockApprovalService
{
    /**
     * Create pending batch stocks from a delivered purchase
     */
    public function createPendingBatchStocksFromPurchase(Purchase $purchase): void
    {
        if ($purchase->status !== PurchaseStatus::DELIVERED) {
            return;
        }

        DB::beginTransaction();
        try {
            $batchCount = 0;
            $purchase->items()->each(function (PurchaseItem $item) use ($purchase, &$batchCount) {
                // Only create batch stock if batch_number is provided
                if (empty($item->batch_number)) {
                    return;
                }

                // Update existing batch stock or create new one
                // NOTE: Unique constraint is on [product_id, batch_number] only
                BatchStock::updateOrCreate(
                    [
                        'product_id' => $item->product_id,
                        'batch_number' => $item->batch_number,
                    ],
                    [
                        'purchase_id' => $purchase->id,
                        'quantity' => $item->quantity,
                        'expire_date' => $item->expiry_date,
                        'status' => 1, // Active status
                        'approval_status' => 0, // Pending approval
                        'approved_by' => null,
                        'approved_at' => null,
                    ]
                );
                $batchCount++;
            });

            // Create notifications for all admins
            if ($batchCount > 0) {
                $admins = User::whereHas('roles', function ($query) {
                    $query->where('name', 'admin');
                })->get();

                \Log::info('Purchase approval: Found ' . $admins->count() . ' admins to notify');

                foreach ($admins as $admin) {
                    try {
                        Notification::create([
                            'user_id' => $admin->id,
                            'type' => 'purchase_approval',
                            'purchase_id' => $purchase->id,
                            'title' => 'Batch Stock Approval Required',
                            'message' => "Purchase #{$purchase->id} (Invoice: {$purchase->invoice_number}) has {$batchCount} batch(es) awaiting approval",
                            'is_read' => false,
                        ]);
                        \Log::info("Created approval notification for admin user {$admin->id}");
                    } catch (\Exception $e) {
                        \Log::error("Failed to create approval notification: " . $e->getMessage());
                    }
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Approve pending batch stock(s) from a purchase
     */
    public function approveBatchStocks(array $batchStockIds, int $userId): void
    {
        DB::beginTransaction();
        try {
            // Get purchases affected by these batch stocks
            $purchases = BatchStock::whereIn('id', $batchStockIds)
                ->where('approval_status', 0)
                ->distinct()
                ->pluck('purchase_id')
                ->unique();

            // Update batch stocks
            $approvedCount = BatchStock::whereIn('id', $batchStockIds)
                ->where('approval_status', 0) // Only approve pending
                ->update([
                    'approval_status' => 1, // Approved
                    'approved_by' => $userId,
                    'approved_at' => now(),
                ]);

            // Create notifications for all users for each affected purchase
            if ($approvedCount > 0) {
                $users = User::all();
                foreach ($purchases as $purchaseId) {
                    $purchase = Purchase::findOrFail($purchaseId);
                    foreach ($users as $user) {
                        Notification::create([
                            'user_id' => $user->id,
                            'type' => 'batch_approval_completed',
                            'purchase_id' => $purchase->id,
                            'title' => 'Batch Stock Approved',
                            'message' => "Purchase #{$purchase->id} (Invoice: {$purchase->invoice_number}) has been approved with {$approvedCount} batch(es)",
                            'is_read' => false,
                        ]);
                    }
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Reject pending batch stock(s)
     */
    public function rejectBatchStocks(array $batchStockIds): void
    {
        DB::beginTransaction();
        try {
            BatchStock::whereIn('id', $batchStockIds)
                ->where('approval_status', 0) // Only reject pending
                ->delete(); // Remove rejected batches

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get pending batch stocks by purchase
     */
    public function getPendingBatchStocksByPurchase(Purchase $purchase)
    {
        return BatchStock::where('purchase_id', $purchase->id)
            ->where('approval_status', 0) // Only pending
            ->with(['product', 'approvedBy'])
            ->get();
    }

    /**
     * Get all pending batch stocks (admin view)
     */
    public function getAllPendingBatchStocks()
    {
        return BatchStock::where('approval_status', 0) // Pending approval
            ->with(['product', 'purchase.supplier'])
            ->latest()
            ->get();
    }
}
