<?php

namespace App\Http\Controllers;

use App\Models\CrmNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Notification par click karne par use Read mark karein aur direct Project/Task page kholein.
     */
    public function open($id)
    {
        $notification = CrmNotification::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!$notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        if (!empty($notification->url)) {
            return redirect($notification->url);
        }

        return redirect()->route('dashboard');
    }

    /**
     * Sabhi unread notifications ko Read mark karein.
     */
    public function markAllRead()
    {
        CrmNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Read notifications delete karein.
     */
    public function clearRead()
    {
        CrmNotification::where('user_id', Auth::id())
            ->where('is_read', true)
            ->delete();

        return back()->with('success', 'Read notifications cleared.');
    }
}