<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    /**
     * The notifications page: everything, or only the new ones with ?tab=new
     */
    public function showNotifications(Request $request)
    {
        NotificationService::runChecksIfDue();

        $tab = $request->query('tab') === 'new' ? 'new' : 'all';
        $mine = fn () => auth()->user()->notifications()->visible();

        $notifications = $mine()
            ->when($tab === 'new', fn ($query) => $query->unread())
            ->orderBy('is_read')
            ->latest()
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.notifications.index', [
            'tab' => $tab,
            'notifications' => $notifications,
            'allCount' => $mine()->count(),
            'newCount' => $mine()->unread()->count(),
            // The deploy may not have run the newest migration yet
            'needsUpdate' => Schema::getColumnType('notifications', 'type') === 'enum'
                && auth()->user()->can('appointment_view'),
        ]);
    }

    /**
     * Number of new notifications, for the bell
     */
    public function unreadCount()
    {
        NotificationService::runChecksIfDue();

        return response()->json(['count' => auth()->user()->notifications()->unread()->count()]);
    }

    /**
     * The newest unread notifications, for the bell
     */
    public function unread()
    {
        return response()->json([
            'data' => auth()->user()->notifications()->unread()->latest()->orderByDesc('id')->limit(5)->get(),
        ]);
    }

    public function markAsRead(Request $request, $id)
    {
        $this->find($id)->markAsRead();

        return $this->done($request, 'Marked as read.');
    }

    public function markAllAsRead(Request $request)
    {
        auth()->user()->notifications()->unread()->update(['is_read' => true, 'read_at' => now()]);

        return $this->done($request, 'All notifications marked as read.');
    }

    public function delete(Request $request, $id)
    {
        $this->find($id)->dismiss();

        return $this->done($request, 'Notification deleted.');
    }

    public function deleteAllRead(Request $request)
    {
        auth()->user()->notifications()->visible()->read()->get()->each->dismiss();

        return $this->done($request, 'Read notifications deleted.');
    }

    /**
     * Mark as read and go to the page where it can be dealt with
     */
    public function handleNotificationClick(Request $request, $id)
    {
        $notification = $this->find($id);
        $notification->markAsRead();
        $url = $notification->urlFor(auth()->user());

        return $request->expectsJson() ? response()->json(['redirect_url' => $url]) : redirect()->to($url);
    }

    /**
     * Only the user's own notifications
     */
    private function find($id): Notification
    {
        return auth()->user()->notifications()->findOrFail($id);
    }

    private function done(Request $request, string $message)
    {
        return $request->expectsJson() ? response()->json(['message' => $message]) : back()->with('success', $message);
    }
}
