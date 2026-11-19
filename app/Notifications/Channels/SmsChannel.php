<?php

namespace App\Notifications\Channels;

use App\Services\Sms\SmsSender;
use Illuminate\Notifications\Notification;

class SmsChannel
{
    public function __construct(private readonly SmsSender $sender) {}

    public function send(object $notifiable, Notification $notification): void
    {
        if (! config('services.sms.enabled') || ! method_exists($notification, 'toSms')) {
            return;
        }

        $to = trim((string) ($notifiable->phone ?? ''));

        if ($to === '') {
            return;
        }

        $this->sender->send($to, $notification->toSms($notifiable));
    }
}
