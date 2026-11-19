<?php

namespace App\Notifications;

use App\Models\Message;
use App\Notifications\Channels\SmsChannel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMessageReceived extends Notification implements ShouldQueue
{
    public function __construct(public Message $message, public int $conversationId)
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
            'title' => __('New message from :name', ['name' => $this->message->sender->name]),
            'body' => str($this->message->body)->limit(70)->toString(),
            'url' => route('dashboard.conversations.show', $this->conversationId),
            'icon' => 'message',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('New message from :name', ['name' => $this->message->sender->name]))
            ->greeting(__('Hello :name', ['name' => $notifiable->name]))
            ->line(str($this->message->body)->limit(400)->toString())
            ->action(__('Reply in your inbox'), route('dashboard.conversations.show', $this->conversationId))
            ->salutation(__('— The Aqarflow team'));
    }

    public function toSms(object $notifiable): string
    {
        return __('Aqarflow: new message from :name: ":body"', [
            'name' => $this->message->sender->name,
            'body' => str($this->message->body)->limit(80)->toString(),
        ]);
    }
}
