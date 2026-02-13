<?php

namespace App\FCMChannel;

use App\Services\Notification\SendFCMV;
use Illuminate\Notifications\Notification;

class FCMChannel
{
    public function send($notifiable, Notification $notification)
    {
        $notificationData = $notification->toArray($notifiable);
        (new SendFCMV())
            ->sendNotification(
                notifiable: $notifiable,
                title: $notificationData['title'],
                body: $notificationData['body']
            );
    }
}
