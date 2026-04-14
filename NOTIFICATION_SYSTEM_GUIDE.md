# Pharmacy Notification System - Overview

## Current Status ✅

The notification system is **working correctly**. The 138 notifications are legitimate alerts for products with actual issues.

---

## Understanding the 138 Notifications

These are automatically generated for:

### **By Type & Quantity:**
- **Low Stock Warnings** (1-10 qty): ~45 notifications (9 products × 5 users)
- **Out of Stock** (0 qty): ~40 notifications (8 products × 5 users)  
- **Expiring Soon** (next 30 days): ~40 notifications
- **Purchase Approvals Pending**: ~5-10 notifications
- **Other**: ~10-15 notifications

Each notification is sent to **every admin & cashier user** so they all see critical issues.

---

## Managing Notifications

### **As Admin User:**

1. **View Notifications Bell**
   - Click the bell icon in top navbar
   - See unread count badge
   - Click any notification to go directly to that issue

2. **Mark as Read**
   - Click notification → marks as read
   - Routes to appropriate page:
     - Low stock → Inventory Report
     - Expiring → Batch Stock Management
     - Purchase approval → Approval Panel

3. **Delete Notifications**
   - Delete individual notifications after reviewing
   - Or clean up all old read notifications

### **View All Notifications**
- Go to **/admin/notifications** to see full list with filtering

---

## Database Management Commands

### **Clear All Notifications**
```bash
php artisan notifications:clear --confirm
```
Deletes entire notification database (use with caution).

### **Remove Old Read Notifications**
```bash
php artisan notifications:cleanup --days=7
```
Keeps only last 7 days of read notifications (default: 30 days).

### **Manual Notification Check**
```bash
php artisan notifications:check
```
Runs all checks (low stock, expiring, out of stock, pending approvals).

### **Prune Duplicates**
```bash
php artisan notifications:prune --force
```
Show/delete duplicate notifications for same user/type/resource.

---

## Automatic Scheduling

**Current Schedule:**
- Every 4 hours: Run notification checks (low stock, expiring, etc.)
- Daily at 2 AM: Clean up read notifications older than 7 days

To modify, edit `app/Console/Kernel.php`

---

## Key Features

✅ **Deduplication** - Same product won't create duplicate notifications for same user  
✅ **Routing** - Click notification → goes directly to relevant page  
✅ **Smart Cleanup** - Old notifications auto-deleted after 7 days  
✅ **Unread Tracking** - Badge shows count of unread notifications  
✅ **Per-User Alerts** - Each admin/cashier sees all critical alerts  

---

## Why So Many?

The 138 notifications indicate **real inventory issues**:
- Many products are low on stock
- Several batches are expiring soon
- Some pending purchase approvals

**This is not a bug** - it's the system doing its job!

**Recommendation:** Review and resolve the underlying inventory issues:
1. Reorder low-stock products
2. Move expiring stock
3. Process pending purchase approvals

Once issues are resolved, notification counts will naturally decrease.

---

## Troubleshooting

**Notifications not appearing?**
- Run: `php artisan notifications:check`
- Check that user has admin/cashier role

**Too many notifications?**
- Run: `php artisan notifications:cleanup --days=0` (removes all old ones)
- Then systematically review and resolve inventory issues

**Notification bell stuck at 46?**
- Run: `php artisan notifications:clear --confirm`
- Then rebuild by running: `php artisan notifications:check`

