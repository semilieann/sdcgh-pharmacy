<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Show the notifications page
     */
    public function showNotifications()
    {
        return view('backend.notifications.index');
    }

    /**
     * Test endpoint - returns mock data
     */
    public function testData()
    {
        return response()->json([
            'data' => [
                ['id' => 1, 'type' => 'out_of_stock', 'title' => 'Product Out of Stock', 'message' => 'Test message 1', 'is_read' => 0, 'created_at' => now(), 'user_id' => 1, 'product_id' => 1, 'batch_stock_id' => null],
                ['id' => 2, 'type' => 'expiring', 'title' => 'Product Expiring', 'message' => 'Test message 2', 'is_read' => 0, 'created_at' => now(), 'user_id' => 1, 'product_id' => 2, 'batch_stock_id' => 1],
            ],
            'current_page' => 1,
            'per_page' => 20,
            'total' => 2,
            'last_page' => 1,
        ]);
    }

    /**
     * Get all notifications for the current user
     */
    public function index(Request $request)
    {
        try {
            $perPage = (int)$request->input('per_page', 10);
            $page = (int)$request->input('page', 1);
            $offset = ($page - 1) * $perPage;
            
            \Log::info('Fetching notifications. Page: ' . $page . ', PerPage: ' . $perPage . ', User: ' . auth()->id());
            
            // Get total count
            $totalCount = \DB::table('notifications')
                ->where('user_id', auth()->id())
                ->count();
            
            \Log::info('Total count: ' . $totalCount);
            
            // Get paginated data
            $notifications = \DB::table('notifications')
                ->where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->offset($offset)
                ->limit($perPage)
                ->get();
            
            \Log::info('Query completed. Got ' . $notifications->count() . ' records');
            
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
            \Log::error('Notification index error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'data' => []
            ], 500);
        }
    }

    /**
     * Get unread notifications count for the current user
     */
    public function unreadCount()
    {
        try {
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

    /**
     * Get all unread notifications
     */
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

    /**
     * Mark a notification as read
     */
    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        
        // Ensure the notification belongs to the current user
        abort_if($notification->user_id !== auth()->id(), 403);
        
        $notification->markAsRead();
        
        // Clear the unread count cache
        \Illuminate\Support\Facades\Cache::forget('notifications_unread_count_' . auth()->id());

        return response()->json([
            'message' => 'Notification marked as read',
            'notification' => $notification,
        ]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        auth()->user()->notifications()->where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        
        // Clear the unread count cache
        \Illuminate\Support\Facades\Cache::forget('notifications_unread_count_' . auth()->id());

        return response()->json([
            'message' => 'All notifications marked as read',
        ]);
    }

    /**
     * Delete a notification
     */
    public function delete($id)
    {
        $notification = Notification::findOrFail($id);
        
        // Ensure the notification belongs to the current user
        abort_if($notification->user_id !== auth()->id(), 403);
        
        $notification->delete();
        
        // Clear the unread count cache
        \Illuminate\Support\Facades\Cache::forget('notifications_unread_count_' . auth()->id());

        return response()->json([
            'message' => 'Notification deleted',
        ]);
    }

    /**
     * Delete all read notifications
     */
    public function deleteAllRead()
    {
        auth()->user()->notifications()->where('is_read', true)->delete();

        return response()->json([
            'message' => 'All read notifications deleted',
        ]);
    }

    /**
     * Handle notification click - route to appropriate page and mark as read
     */
    public function handleNotificationClick($id)
    {
        $notification = Notification::findOrFail($id);
        
        // Ensure the notification belongs to the current user
        abort_if($notification->user_id !== auth()->id(), 403);
        
        // Mark as read
        $notification->markAsRead();
        
        // Route based on notification type
        $route = match($notification->type) {
            'purchase_approval' => route('backend.admin.batch-stocks.approvals.index'),
            'batch_approval_completed' => route('backend.admin.batch-stocks.approvals.index'),
            'low_stock' => route('backend.admin.inventory.report'),
            'expiring' => route('backend.admin.batch-stock.report'),
            'out_of_stock' => route('backend.admin.inventory.report'),
            default => route('backend.admin.dashboard'),
        };

        return response()->json([
            'message' => 'Notification processed',
            'redirect_url' => $route,
            'notification' => $notification,
        ]);
    }
}

