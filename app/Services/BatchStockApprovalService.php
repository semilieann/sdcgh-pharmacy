<?php

namespace App\Services;

use App\Models\BatchStock;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Enums\PurchaseStatus;
use Illuminate\Support\Facades\DB;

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
            $purchase->items()->each(function (PurchaseItem $item) use ($purchase) {
                // Only create batch stock if batch_number is provided
                if (empty($item->batch_number)) {
                    return;
                }

                // Update existing batch stock or create new one
                // NOTE: Unique constraint is on [medicine_id, batch_number] only
                BatchStock::updateOrCreate(
                    [
                        'medicine_id' => $item->medicine_id,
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
            });

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        NotificationService::safely(NotificationService::checkPendingPurchaseApprovals(...));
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

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        NotificationService::safely(NotificationService::checkPendingPurchaseApprovals(...));

        foreach ($approvedCount > 0 ? Purchase::whereIn('id', $purchases)->get() : [] as $purchase) {
            NotificationService::notify('product_view', [
                'type' => 'batch_approval_completed',
                'purchase_id' => $purchase->id,
                'title' => 'Purchase approved',
                'message' => 'The batches from purchase ' . ($purchase->invoice_number ?: "#{$purchase->id}") . ' were approved.',
            ], $userId);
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

        NotificationService::safely(NotificationService::checkPendingPurchaseApprovals(...));
    }

    /**
     * Get pending batch stocks by purchase
     */
    public function getPendingBatchStocksByPurchase(Purchase $purchase)
    {
        return BatchStock::where('purchase_id', $purchase->id)
            ->where('approval_status', 0) // Only pending
            ->with(['medicine', 'approvedBy'])
            ->get();
    }

    /**
     * Get all pending batch stocks (admin view)
     */
    public function getAllPendingBatchStocks()
    {
        return BatchStock::where('approval_status', 0) // Pending approval
            ->with(['medicine', 'purchase.supplier'])
            ->latest()
            ->get();
    }
}
