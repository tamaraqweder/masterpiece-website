<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public function send(
        $userId,
        $title,
        $message,
        $type,
        $bookingId = null
    ) {
        return Notification::create([
            'user_id' => $userId,
            'booking_id' => $bookingId,
            'title' => $title,
            'message' => $message,
            'notification_type' => $type,
            'is_read' => false,
            'read_aloud' => false
        ]);
    }
}