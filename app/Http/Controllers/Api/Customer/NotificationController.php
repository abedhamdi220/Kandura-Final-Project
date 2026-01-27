<?php
namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Services\CustomerNotificationService;
use App\Http\Requests\ListCustomerNotificationsRequest;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function __construct(
        protected CustomerNotificationService $service
    ) {}

    public function index(ListCustomerNotificationsRequest $request): JsonResponse
    {
        $notifications = $this->service->list(
            customer: $request->user(),
            filters: $request->validatedFilters()
        );

        return api_paginate($notifications, NotificationResource::class);
    }

    public function read(string $id): JsonResponse
    {

        $notification = $this->service->markAsRead(auth()->user(), $id);

        if (!$notification) {
            return api_error('Notification not found or unauthorized', 404);
        }

        return api_success(
            new NotificationResource($notification),
            'Notification marked as read'
        );
    }

    public function readAll(): JsonResponse
    {
        $count = $this->service->markAllAsRead(auth()->user());

        return api_success(
            ['count' => $count],
            "{$count} notifications marked as read successfully"
        );
    }

    public function destroy(string $id): JsonResponse
    {
        $deleted = $this->service->delete(auth()->user(), $id);

        if (!$deleted) {
            return api_error('Notification not found or could not be deleted', 404);
        }

        return api_success(null, 'Notification deleted successfully');
    }
}
