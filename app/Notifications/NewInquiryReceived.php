<?php

namespace App\Notifications;

use App\Models\Inquiry;
use App\Notifications\Channels\SmsChannel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewInquiryReceived extends Notification implements ShouldQueue
{
    public function __construct(public Inquiry $inquiry)
    {
        $this->locale = app()->getLocale();
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail', SmsChannel::class];
    }

    /**
     * @return array<string, string>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => __('New inquiry from :name', ['name' => $this->inquiry->name]),
            'body' => __('About ":title"', ['title' => $this->inquiry->property?->title ?? __('your property')]),
            'url' => route('dashboard.inquiries.index'),
            'icon' => 'mail',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $title = $this->inquiry->property?->title ?? __('your property');

        $message = (new MailMessage)
            ->subject(__('New inquiry from :name', ['name' => $this->inquiry->name]))
            ->greeting(__('Hello :name', ['name' => $notifiable->name]))
            ->line(__(':name sent you an inquiry about ":title".', ['name' => $this->inquiry->name, 'title' => $title]))
            ->line(__('Message: :message', ['message' => str($this->inquiry->message)->limit(400)->toString()]))
            ->line(__('Email: :email', ['email' => $this->inquiry->email]));

        if ($this->inquiry->phone) {
            $message->line(__('Phone: :phone', ['phone' => $this->inquiry->phone]));
        }

        return $message
            ->action(__('View inquiry'), route('dashboard.inquiries.index'))
            ->salutation(__('— The Aqarflow team'));
    }

    public function toSms(object $notifiable): string
    {
        return __('Aqarflow: :name sent an inquiry about ":title".', [
            'name' => $this->inquiry->name,
            'title' => str($this->inquiry->property?->title ?? __('your property'))->limit(60)->toString(),
        ]);
    }
}
