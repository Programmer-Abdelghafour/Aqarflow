<?php

namespace App\Notifications;

use App\Models\Property;
use App\Models\SavedSearch;
use App\Notifications\Channels\SmsChannel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPropertyMatch extends Notification implements ShouldQueue
{
    public function __construct(public SavedSearch $savedSearch, public Property $property)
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
            'title' => __('New match for ":search"', ['search' => $this->savedSearch->name]),
            'body' => __(':title — :price in :location', [
                'title' => $this->property->title,
                'price' => money($this->property->price),
                'location' => $this->property->locationLabel(),
            ]),
            'url' => route('properties.show', $this->property),
            'icon' => 'search',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('New match for ":search"', ['search' => $this->savedSearch->name]))
            ->greeting(__('Hello :name', ['name' => $notifiable->name]))
            ->line(__('A new listing matches your saved search ":search".', ['search' => $this->savedSearch->name]))
            ->line(__(':title — :price in :location', [
                'title' => $this->property->title,
                'price' => money($this->property->price),
                'location' => $this->property->locationLabel(),
            ]))
            ->action(__('View property'), route('properties.show', $this->property))
            ->salutation(__('— The Aqarflow team'));
    }

    public function toSms(object $notifiable): string
    {
        return __('Aqarflow: new match for ":search" — :title', [
            'search' => str($this->savedSearch->name)->limit(40)->toString(),
            'title' => str($this->property->title)->limit(60)->toString(),
        ]);
    }
}
