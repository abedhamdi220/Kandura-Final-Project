<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administration\SendNotificationRequest;
use App\Services\NotificationService;


class NotificationController extends Controller
{
    

    public function __construct(protected NotificationService $notificationService)
    {
    }

    public function index()
    {
        $notifications = $this->notificationService->getAdminNotifications(15);
           return view('admin.apps.mailbox', [
            'catName'     => 'notifications',
            'title'       => 'Admin Notifications',
            'breadcrumbs' => ["Admin", "Notifications"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
            'notifications' => $notifications,
            
        ]);
    }

    public function markRead(SendNotificationRequest $request)
    {
        $status = $this->notificationService->markAsRead($request->id);

        if ($request->ajax()) {
            return response()->json(['success' => $status]);
        }

        return back()->with('success', 'Notification marked as read');
    }

    public function markAllRead()
    {
        $this->notificationService->markAllAsRead();
        return back()->with('success', 'All notifications marked as read');
    }

    public function destroy(SendNotificationRequest $request)
    {
        $this->notificationService->deleteNotification($request->id);
        
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        
        return back()->with('success', 'Notification deleted');
    }
}