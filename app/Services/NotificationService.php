<?php

namespace App\Services;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;


class NotificationService
{
    /**
     * Get all notifications for a given user.
     */
    public function getUserNotifications(int $userId)
    {
     return Notification::where('user_id', $userId)
        ->unread()
        ->latest()
        ->get();
    }
    public function create(array $data)
    {
      return Notification::create($data);
    }

    /**
 * Find a notification by its ID and ensure it belongs to the authenticated user.
 */
public function findById(string $id): Notification
{
    return Notification::where('user_id', Auth::user()->id)->findOrFail($id);
}

public function markAsRead(Notification $notification): Notification
{
    $notification->update(['read_at' => now()]);
    return $notification;
}


}
