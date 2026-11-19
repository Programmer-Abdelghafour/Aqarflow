<?php

namespace App\Notifications;

use App\Models\Subscription;
use App\Notifications\Channels\SmsChannel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionActivated extends Notification implements ShouldQueue
{
    public function __construct(public Subscription $subscription)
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
            'title' => __(':plan plan activated', ['plan' => $this->subscription->plan->name]),
            'body' => __('Your subscription is active until :date.', ['date' => $this->subscription->ends_at?->translatedFormat('M j, Y')]),
            'url' => route('dashboard.subscription.index'),
            'icon' => 'wallet',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__(':plan plan activated', ['plan' => $this->subscription->plan->name]))
            ->greeting(__('Hello :name', ['name' => $notifiable->name]))
            ->line(__('Your :plan plan is now active.', ['plan' => $this->subscription->plan->name]))
            ->line(__('Your subscription is active until :date.', ['date' => $this->subscription->ends_at?->translatedFormat('M j, Y')]))
            ->action(__('View subscription'), route('dashboard.subscription.index'))
            ->salutation(__('— The Aqarflow team'));
    }

    public function toSms(object $notifiable): string
    {
        return __('Aqarflow: your :plan plan is now active until :date.', [
            'plan' => $this->subscription->plan->name,
            'date' => $this->subscription->ends_at?->translatedFormat('M j, Y'),
        ]);
    }
}
