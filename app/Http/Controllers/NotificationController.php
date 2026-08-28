<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->systemNotifications();

        if ($request->get('type') === 'unread') {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(20);
        $unreadCount = Auth::user()->unreadSystemNotifications()->count();
        $totalCount = Auth::user()->systemNotifications()->count();

        return view('notifications.index', compact('notifications', 'unreadCount', 'totalCount'));
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->systemNotifications()->findOrFail($id);
        $notification->markAsRead();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notification marquée comme lue.');
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadSystemNotifications()->update(['read_at' => now()]);

        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    public function destroy($id)
    {
        $notification = Auth::user()->systemNotifications()->findOrFail($id);
        $notification->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notification supprimée.');
    }

    public function destroyAll()
    {
        Auth::user()->systemNotifications()->delete();

        return redirect()->back()->with('success', 'Toutes les notifications ont été supprimées.');
    }
}