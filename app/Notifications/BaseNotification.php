<?php

namespace App\Notifications;

use App\FCMChannel\FCMChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BaseNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $notificationData;

    protected $notificationVia = ['firebase', 'database'];

    /**
     * Create a new notification instance.
     */
    public function __construct($notificationData)
    {
        $this->notificationData = $notificationData;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        if (in_array('firebase', $this->notificationVia)) {
            $via[] = FcmChannel::class;
        }
        if (in_array('mail', $this->notificationVia)) {
            $via[] = 'mail';
        }

        if (in_array('database', $this->notificationVia)) {
            $via[] = 'database';
        }
        return $via ?? [];
    }


    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $title = data_get($this->notificationData, 'title') ?? __('messages.responses.notification');
        $body = data_get($this->notificationData, 'body') ?? '';

        return (new MailMessage())
            ->subject($title)
            ->markdown(
                'emails.general',
                compact('title', 'body')
            );
    }


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        if (in_array('sms', $this->notificationVia)) {
            $this->sendToSms($notifiable);
        }
        return [
            'title' => $this->notificationData['title'] ?? '',
            'body' => $this->notificationData['body']  ?? '',
            'merchant_category' => $this->notificationData['merchant_category']  ?? '',
            'serial' => $this->notificationData['serial']  ?? '',
        ];
    }


    public function sendToSms(object $notifiable)
    {
        # Note $notificationData must contain body
        sendSMS($this->notificationData['body'], $notifiable->mobile);
    }

}
