<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(protected NotificationService $notificationService)
    {
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        // جلب الإشعارات مع البحث والترقيم
        $notifications = $this->notificationService->getAdminNotifications(15, $search);

        return view('admin.apps.mailbox', [
            'catName'     => 'notifications',
            'title'       => 'Admin Notifications',
            'breadcrumbs' => ["Admin", "Notifications"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
            'notifications' => $notifications,
            'search'      => $search
        ]);
    }

    public function markRead(Request $request)
    {
        $request->validate(['id' => 'required|uuid']);

        $status = $this->notificationService->markAsRead($request->id);

        if ($request->ajax()) {
            return response()->json(['success' => $status]);
        }

        return back()->with('success', 'Notification marked as read');
    }

    public function markAllRead(Request $request)
    {
        $this->notificationService->markAllAsRead();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read'
            ]);
        }

        return back()->with('success', 'All notifications marked as read');
    }

    public function destroy(Request $request)
    {
        $request->validate(['id' => 'required|uuid']);

        $this->notificationService->deleteNotification($request->id);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notification deleted');
    }
}
