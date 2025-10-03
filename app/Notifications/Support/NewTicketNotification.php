<?php

namespace App\Notifications\Support;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Telegram\TelegramBase;
use App\Notifications\Traits\TelegramLimiterTrait;
use NotificationChannels\Telegram\TelegramMessage;

class NewTicketNotification extends Notification implements ShouldQueue
{
    use Queueable;
    use TelegramLimiterTrait;

    public function __construct(public readonly string $message)
    {
        $this->onConnection('redis');
    }

    public function via(object $notifiable): array
    {
        return ['telegram'];
    }

    public function toTelegram($notifiable): TelegramMessage|TelegramBase
    {
        return TelegramMessage::create()
            ->to((int) config('telegram.chat'))
            ->line('*SUPPORT REQUEST*')
            ->line($this->message);
    }
}
