e# Notification System - Code Reference

## NotificationService.php - Duplicate Prevention

### 1. Low Stock Check (Most Likely Source of 46 Notifications)
```php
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
            // Check if notification already exists for this product and user
            $exists = Notification::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->where('type', 'low_stock')
                ->where('is_read', false)  // ← LIMITATION: Only checks unread
                ->exists();

            if (!$exists) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'low_stock',
                    'product_id' => $product->id,
                    'batch_stock_id' => null,
                    'title' => 'Low Stock Warning',
                    'message' => "{$product->name} (SKU: {$product->sku}) is running low with only {$product->quantity} remaining",
                ]);
            }
        }
    }

    Log::info('Checked low stock products. Found ' . $lowStockProducts->count() . ' low stock products');
}
```

### 2. Expiring Products Check
```php
public static function checkExpiringProducts()
{
    $expiringBatches = BatchStock::expiringSoon()
        ->with('product')
        ->get();

    $notifiableUsers = User::whereHas('roles', function($q) {
        $q->whereIn('name', ['admin', 'cashier']);
    })->get();

    foreach ($expiringBatches as $batch) {
        foreach ($notifiableUsers as $user) {
            // Dedupe: user_id + batch_stock_id + type + is_read
            $exists = Notification::where('user_id', $user->id)
                ->where('batch_stock_id', $batch->id)
                ->where('type', 'expiring')
                ->where('is_read', false)
                ->exists();

            if (!$exists) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'expiring',
                    'product_id' => $batch->product_id,
                    'batch_stock_id' => $batch->id,
                    'title' => 'Product Expiring Soon',
                    'message' => "{$batch->product->name} (Batch: {$batch->batch_number}) is expiring on {$batch->expire_date->format('M d, Y')}",
                ]);
            }
        }
    }

    Log::info('Checked expiring products. Found ' . $expiringBatches->count() . ' expiring batches');
}
```

### 3. Out of Stock Check
```php
public static function checkOutOfStockProducts()
{
    $outOfStockProducts = Product::where('quantity', 0)->get();

    $notifiableUsers = User::whereHas('roles', function($q) {
        $q->whereIn('name', ['admin', 'cashier']);
    })->get();

    foreach ($outOfStockProducts as $product) {
        foreach ($notifiableUsers as $user) {
            // Dedupe: user_id + product_id + type + is_read
            $exists = Notification::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->where('type', 'out_of_stock')
                ->where('is_read', false)
                ->exists();

            if (!$exists) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'out_of_stock',
                    'product_id' => $product->id,
                    'batch_stock_id' => null,
                    'title' => 'Product Out of Stock',
                    'message' => "{$product->name} (SKU: {$product->sku}) is currently out of stock.",
                ]);
            }
        }
    }

    Log::info('Checked out of stock products. Found ' . $outOfStockProducts->count() . ' out of stock products');
}
```

### 4. Purchase Approval Check
```php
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
        ->where('status', PurchaseStatus::DELIVERED)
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
                // Dedupe: user_id + purchase_id + type + is_read
                $exists = Notification::where('user_id', $user->id)
                    ->where('purchase_id', $purchase->id)
                    ->where('type', 'purchase_approval')
                    ->where('is_read', false)
                    ->exists();

                if (!$exists) {
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'purchase_approval',
                        'product_id' => null,
                        'batch_stock_id' => null,
                        'purchase_id' => $purchase->id,
                        'title' => 'Purchase Order Awaiting Approval',
                        'message' => "Purchase order {$purchase->invoice_number} from {$purchase->supplier->name} has been delivered and has {$pendingBatchCount} batch stock(s) awaiting approval.",
                    ]);
                }
            }
        }
    }

    Log::info('Checked pending purchase approvals. Found ' . $pendingPurchases->count() . ' purchases with pending approvals');
}
```

---

## Frontend - NotificationBell.jsx

### Unread Count Fetch
```jsx
// Fetch unread count every 2 minutes
const fetchUnreadCount = async () => {
    try {
        const response = await axios.get('/admin/api/notifications/unread-count');
        setUnreadCount(response.data.count);
    } catch (error) {
        console.error('Error fetching unread count:', error);
    }
};

// Initial load
useEffect(() => {
    fetchUnreadCount();
    // Refresh unread count every 2 minutes instead of 30 seconds
    const interval = setInterval(fetchUnreadCount, 120000);
    return () => clearInterval(interval);
}, []);
```

### Unread Notifications Fetch
```jsx
const fetchUnreadNotifications = async () => {
    setIsLoading(true);
    try {
        const response = await axios.get('/admin/api/notifications/unread?per_page=5');
        setNotifications(response.data.data);
    } catch (error) {
        console.error('Error fetching notifications:', error);
    } finally {
        setIsLoading(false);
    }
};

// Fetch when dropdown opens
useEffect(() => {
    if (showDropdown) {
        fetchUnreadNotifications();
    }
}, [showDropdown]);
```

---

## Backend API - NotificationController.php

### Get Unread Count Endpoint
```php
public function unreadCount()
{
    try {
        // ⚠️ No caching - always fresh query
        $count = \DB::table('notifications')
            ->where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();
        
        return response()->json(['count' => $count]);
    } catch (\Exception $e) {
        \Log::error('Unread count error: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage(), 'count' => 0], 500);
    }
}
```

### Get Unread Notifications Endpoint
```php
public function unread(Request $request)
{
    try {
        $perPage = (int)$request->input('per_page', 10);
        $page = (int)$request->input('page', 1);
        $offset = ($page - 1) * $perPage;
        
        // Get total count
        $totalCount = \DB::table('notifications')
            ->where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();
        
        // Get paginated data
        $notifications = \DB::table('notifications')
            ->where('user_id', auth()->id())
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->offset($offset)
            ->limit($perPage)
            ->get();

        return response()->json([
            'data' => $notifications,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $totalCount,
            'last_page' => ceil($totalCount / $perPage),
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $totalCount),
        ]);
    } catch (\Exception $e) {
        \Log::error('Notification unread error: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage(), 'data' => []], 500);
    }
}
```

### Mark as Read - Cache Clearing
```php
public function markAsRead($id)
{
    $notification = Notification::findOrFail($id);
    
    abort_if($notification->user_id !== auth()->id(), 403);
    
    $notification->markAsRead();
    
    // ⚠️ Clears cache but endpoint doesn't use cache
    \Illuminate\Support\Facades\Cache::forget(
        'notifications_unread_count_' . auth()->id()
    );

    return response()->json([
        'message' => 'Notification marked as read',
        'notification' => $notification,
    ]);
}
```

---

## Summary of Duplicate Prevention

| Check | Dedupe Key | Only Prevents |
|-------|-----------|---------------|
| Low Stock | `user_id + product_id + type:low_stock + is_read:false` | Multiple unread for same product |
| Expiring | `user_id + batch_stock_id + type:expiring + is_read:false` | Multiple unread for same batch |
| Out of Stock | `user_id + product_id + type:out_of_stock + is_read:false` | Multiple unread for same product |
| Purchase Approval | `user_id + purchase_id + type:purchase_approval + is_read:false` | Multiple unread for same purchase |

**Problem**: Once a notification is **read**, the check is bypassed and a new duplicate can be created if the condition still exists.
