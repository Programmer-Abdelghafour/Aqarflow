<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmail extends BaseVerifyEmail
{
    public function __construct()
    {
        $this->locale = app()->getLocale();
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(__('Verify your email address'))
            ->greeting(__('Hello :name', ['name' => $notifiable->name]))
            ->line(__('Thanks for signing up for Aqarflow. Click the button below to verify your email address.'))
            ->action(__('Verify email address'), $this->verificationUrl($notifiable))
            ->line(__('If you did not create an account, no further action is required.'))
            ->salutation(__('— The Aqarflow team'));
    }
}
