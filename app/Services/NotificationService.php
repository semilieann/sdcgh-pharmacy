<?php

namespace App\Services;

use App\Models\BatchStock;
use App\Models\Notification;
use App\Models\Product;
use App\Models\User;
use App\Models\Purchase;
use App\Enums\PurchaseStatus;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Check and create notifications for nearly expiring batches
     */
    public static function checkExpiringProducts()
    {
        // Get all batch stocks expiring in the next 30 days
        
        $expiringBatches = BatchStock::expiringSoon()
            ->with('product')
            ->get();

        // Get all admin and cashier users
        $notifiableUsers = User::whereHas('roles', function($q) {
            $q->whereIn('name', ['admin', 'cashier']);
        })->get();

        foreach ($expiringBatches as $batch) {
            foreach ($notifiableUsers as $user) {
                // Check if notification already exists (regardless of read status)
                $notification = Notification::where('user_id', $user->id)
                    ->where('batch_stock_id', $batch->id)
                    ->where('type', 'expiring')
                    ->first();

                if (!$notification) {
                    // Create new notification only if it doesn't exist
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'expiring',
                        'product_id' => $batch->product_id,
                        'batch_stock_id' => $batch->id,
                        'title' => 'Product Expiring Soon',
                        'message' => "{$batch->product->name} (Batch: {$batch->batch_number}) is expiring on {$batch->expire_date->format('M d, Y')}",
                    ]);
                } elseif ($notification->is_read) {
                    // If it exists but is read, mark it as unread again
                    $notification->update(['is_read' => false, 'read_at' => null]);
                }
            }
        }

        Log::info('Checked expiring products. Found ' . $expiringBatches->count() . ' expiring batches');
    }

    /**
     * Check and create notifications for out of stock products
     */
    public static function checkOutOfStockProducts()
    {
        // Get all products with zero quantity
        $outOfStockProducts = Product::where('quantity', 0)->get();

        // Get all admin and cashier users
        $notifiableUsers = User::whereHas('roles', function($q) {
            $q->whereIn('name', ['admin', 'cashier']);
        })->get();

        foreach ($outOfStockProducts as $product) {
            foreach ($notifiableUsers as $user) {
                // Check if notification already exists (regardless of read status)
                $notification = Notification::where('user_id', $user->id)
                    ->where('product_id', $product->id)
                    ->where('type', 'out_of_stock')
                    ->first();

                if (!$notification) {
                    // Create new notification only if it doesn't exist
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'out_of_stock',
                        'product_id' => $product->id,
                        'batch_stock_id' => null,
                        'title' => 'Product Out of Stock',
                        'message' => "{$product->name} (SKU: {$product->sku}) is currently out of stock.",
                    ]);
                } elseif ($notification->is_read) {
                    // If it exists but is read, mark it as unread again
                    $notification->update(['is_read' => false, 'read_at' => null]);
                }
            }
        }

        Log::info('Checked out of stock products. Found ' . $outOfStockProducts->count() . ' out of stock products');
    }

    /**
     * Check and create notifications for low stock products
     */
    public static function checkLowStockProducts()
    {
        // Get all products with low stock (10 or less)
        $lowStockProducts = Product::whereBetween('quantity', [1, 10])->get();

        // Get all admin and cashier users
        $notifiableUsers = User::whereHas('roles', function($q) {
            $q->whereIn('name', ['admin', 'cashier']);
        })->get();

        foreach ($lowStockProducts as $product) {
            foreach ($notifiableUsers as $user) {
                // Check if notification already exists (regardless of read status)
                $notification = Notification::where('user_id', $user->id)
                    ->where('product_id', $product->id)
                    ->where('type', 'low_stock')
                    ->first();

                if (!$notification) {
                    // Create new notification only if it doesn't exist
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'low_stock',
                        'product_id' => $product->id,
                        'batch_stock_id' => null,
                        'title' => 'Low Stock Warning',
                        'message' => "{$product->name} (SKU: {$product->sku}) is running low with only {$product->quantity} remaining",
                    ]);
                } elseif ($notification->is_read) {
                    // If it exists but is read, mark it as unread again
                    $notification->update(['is_read' => false, 'read_at' => null]);
                }
            }
        }

        Log::info('Checked low stock products. Found ' . $lowStockProducts->count() . ' low stock products');
    }

    /**
     * Check and create notifications for delivered purchases awaiting admin approval
     */
    public static function checkPendingPurchaseApprovals()
    {
        // Get distinct purchases that have pending batch stock approvals
        $purchaseIds = BatchStock::where('approval_status', 0)
            ->distinct()
            ->pluck('purchase_id')
            ->toArray();

        if (empty($purchaseIds)) {
            Log::info('Checked pending purchase approvals. No purchases with pending approvals found.');
            return;
        }

        $pendingPurchases = Purchase::whereIn('id', $purchaseIds)
            ->where('status', PurchaseStatus::DELIVERED->value)  // Use ->value to get the integer
            ->with('supplier')
            ->get();

        // Get all admin users
        $adminUsers = User::whereHas('roles', function ($q) {
            $q->where('name', 'admin');
        })->get();

        foreach ($pendingPurchases as $purchase) {
            // Get count of pending batch stocks for this purchase
            $pendingBatchCount = BatchStock::where('purchase_id', $purchase->id)
                ->where('approval_status', 0)
                ->count();

            if ($pendingBatchCount > 0) {
                foreach ($adminUsers as $user) {
                    // Check if notification already exists (regardless of read status)
                    $notification = Notification::where('user_id', $user->id)
                        ->where('purchase_id', $purchase->id)
                        ->where('type', 'purchase_approval')
                        ->first();

                    if (!$notification) {
                        // Create new notification only if it doesn't exist
                        Notification::create([
                            'user_id' => $user->id,
                            'type' => 'purchase_approval',
                            'product_id' => null,
                            'batch_stock_id' => null,
                            'purchase_id' => $purchase->id,
                            'title' => 'Purchase Order Awaiting Approval',
                            'message' => "Purchase order {$purchase->invoice_number} from {$purchase->supplier->name} has been delivered and has {$pendingBatchCount} batch stock(s) awaiting approval.",
                        ]);
                    } elseif ($notification->is_read) {
                        // If it exists but is read, mark it as unread again
                        $notification->update(['is_read' => false, 'read_at' => null]);
                    }
                }
            }
        }

        Log::info('Checked pending purchase approvals. Found ' . $pendingPurchases->count() . ' purchases with pending approvals');
    }

    /**
     * Run all notification checks
     */
    public static function runAllChecks()
    {
        self::checkExpiringProducts();
        self::checkOutOfStockProducts();
        self::checkLowStockProducts();
        self::checkPendingPurchaseApprovals();
    }
}
