<?php
namespace App\Services;

use App\Models\Customer;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomerNotificationService
{

    public function list(Customer $customer, array $filters): LengthAwarePaginator
    {
        $query = $customer->notifications();

        if (isset($filters['filter'])) {
            $query->when($filters['filter'] === 'read', fn($q) => $q->whereNotNull('read_at'))
                  ->when($filters['filter'] === 'unread', fn($q) => $q->whereNull('read_at'));
        }

        return $query->latest()
            ->paginate($filters['per_page'] ?? 15);
    }

    public function markAsRead(Customer $customer, string $id): ?DatabaseNotification
    {
        $notification = $customer->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
            return $notification;
        }

        return null;
    }

    public function markAllAsRead(Customer $customer): int
    {
        return $customer->unreadNotifications()->update(['read_at' => now()]);
    }

    public function delete(Customer $customer, string $id): bool
    {
        $notification = $customer->notifications()->where('id', $id)->first();

        if ($notification) {
            return $notification->delete();
        }

        return false;
    }
}
