# Notification System Analysis

## Overview
The pharmaancy has a notification system that triggers on inventory conditions and purchase approvals. The current issue is users seeing 46 unread notifications.

---

## 1. DUPLICATE PREVENTION LOGIC ✅

**Status**: Deduplication logic IS implemented but has limitations.

### How It Works
Each notification check uses a WHERE clause to prevent duplicates:

```php
// Pattern used in NotificationService.php
$exists = Notification::query()
    ->where('user_id', $user->id)
    ->where('product_id', $product->id)
    ->where('type', 'low_stock')
    ->where('is_read', false)  // ← KEY LIMITATION
    ->exists();

if (!$exists) {
    Notification::create([...]);
}
```

### The Problem
**Only prevents duplicates for UNREAD notifications** (`is_read = false`).  
Once a notification is read, a new one will be created if the condition still exists.

---

## 2. NOTIFICATIONSERVICE METHODS

### checkExpiringProducts()
- **Condition**: Batch stocks expiring within 30 days
- **Notifies**: admin, cashier roles
- **Dedupe Key**: `user_id + batch_stock_id + type:expiring + is_read:false`
- **Database Query**: `BatchStock::expiringSoon()->with('product)->get()`

### checkOutOfStockProducts()
- **Condition**: Products with quantity = 0
- **Notifies**: admin, cashier roles  
- **Dedupe Key**: `user_id + product_id + type:out_of_stock + is_read:false`
- **Database Query**: `Product::where('quantity', 0)->get()`

### checkLowStockProducts() ← Most Likely Source of 46 Notifications
- **Condition**: Products with quantity between 1-10
- **Notifies**: admin, cashier roles
- **Dedupe Key**: `user_id + product_id + type:low_stock + is_read:false`
- **Database Query**: `Product::whereBetween('quantity', [1, 10])->get()`

### checkPendingPurchaseApprovals()
- **Condition**: Purchases with DELIVERED status + pending batch stocks (approval_status = 0)
- **Notifies**: admin role only
- **Dedupe Key**: `user_id + purchase_id + type:purchase_approval + is_read:false`
- **Database Query**: Gets distinct purchase IDs with pending batch stocks

### runAllChecks()
Calls all 4 methods above in sequence.

---

## 3. WHERE THE 46 NOTIFICATIONS ARE COMING FROM

### Most Likely Scenario
**9 low stock products × 5 admin/cashier users = 45 notifications + 1 pending purchase = 46**

### Example Breakdown
```
Low Stock Notifications:
- Product SKU-001 (5 units) → 5 notifications (one per user)
- Product SKU-002 (8 units) → 5 notifications  
- Product SKU-003 (3 units) → 5 notifications
- Product SKU-004 (2 units) → 5 notifications
- Product SKU-005 (6 units) → 5 notifications
- Product SKU-006 (4 units) → 5 notifications
- Product SKU-007 (7 units) → 5 notifications
- Product SKU-008 (1 unit)→ 5 notifications
- Product SKU-009 (9 units) → 5 notifications
Subtotal: 45 notifications

Purchase Approval Notification:
- Purchase INV-12345 pending approval → 1 notification
Total: 46 notifications
```

### Other Possible Contributions
- **Expiring products**: If 10 batches expiring in 30 days × 5 users = 50 possible
- **Out of stock**: If 9 products out of stock × 5 users = 45 possible
- **Multiple types**: A product could trigger multiple notification types

---

## 4. FRONTEND NOTIFICATION BELL

### React Component
**File**: `resources/js/components/NotificationBell.jsx`

```jsx
// Fetches unread count every 2 minutes
const fetchUnreadCount = async () => {
    const response = await axios.get('/admin/api/notifications/unread-count');
    setUnreadCount(response.data.count);
};

// Refresh interval: 120 seconds (2 minutes)
useEffect(() => {
    const interval = setInterval(fetchUnreadCount, 120000);
    return () => clearInterval(interval);
}, []);
```

### API Endpoints Called
1. **GET `/admin/api/notifications/unread-count`** - Gets badge count
2. **GET `/admin/api/notifications/unread?per_page=5`** - Gets dropdown list
3. **POST `/admin/api/notifications/{id}/mark-as-read`** - Marks single as read
4. **POST `/admin/api/notifications/mark-all-read`** - Marks all as read

---

## 5. UNREAD COUNT CALCULATION

### NotificationController::unreadCount()
```php
$count = DB::table('notifications')
    ->where('user_id', auth()->id())
    ->where('is_read', false)
    ->count();
    
return response()->json(['count' => $count]);
```

### Cache Behavior
- **No active caching on the count endpoint** - Always does a fresh database count
- Cache is **cleared** when:
  - `markAsRead()` called
  - `markAllAsRead()` called  
  - `delete()` called
- Cache key pattern: `notifications_unread_count_{user_id}`
- **Issue**: Cache is cleared but never actually stored/retrieved in this endpoint

---

## 6. POTENTIAL ISSUES

### Issue #1: Duplicate Notifications After Reading
Once user reads a notification, the deduplication check passes and a new one can be created.
- **Example**: Low stock for product A → Notification created → User reads → Product still low stock → New notification created
- **Fix**: Remove `is_read = false` from dedupe checks, OR mark old notifications for deletion after reading

### Issue #2: Multiple Notification Types for Same Product
A product can trigger multiple notifications if it meets multiple conditions:
- A product that's low stock (1-10) AND expiring soon = 2 notifications
- A product that's out of stock AND expiring = 2 notifications

### Issue #3: Stale Cache
Cache mechanism exists but isn't being utilized properly in the fetch operations.

### Issue #4: No Limit on Notification Creation
The system creates notifications for ALL users in the role, with no batching or throttling.

---

## 7. SUMMARY TABLE

| Method | Checks | Dedupes | Users | Example |
|--------|--------|---------|-------|---------|
| checkExpiringProducts() | Expiring in 30 days | user+batch+type+unread | admin, cashier | See 1 batch expiring = 2 notifications |
| checkOutOfStockProducts() | Qty = 0 | user+product+type+unread | admin, cashier | See 9 products OOS = 45 notifications |
| checkLowStockProducts() | Qty 1-10 | user+product+type+unread | admin, cashier | See 9 products low = 45 notifications |
| checkPendingPurchaseApprovals() | Delivered + pending approval | user+purchase+type+unread | admin only | See 1 purchase pending = 1 notification |

---

## Recommendations

1. **Fix duplicate prevention**: Remove `is_read = false` constraint
2. **Batch similar notifications**: Instead of 5 notifications for 5 users, send 1 aggregated notification
3. **Add notification cleanup**: Archive old read notifications
4. **Implement proper caching**: Cache the count for 60 seconds
5. **Add throttling**: Don't run checks more than once per hour (unless triggered by events)
