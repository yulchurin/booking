<?php

namespace App\Notifications\Client;

use JsonException;
use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Telegram\TelegramBase;
use App\Notifications\Vendor\CheckRelationTrait;
use App\Notifications\Traits\TelegramLimiterTrait;
use NotificationChannels\Telegram\TelegramMessage;

class UpcomingAppointmentNotification extends Notification implements ShouldQueue
{
    use CheckRelationTrait;
    use Queueable;
    use TelegramLimiterTrait;

    public function __construct(public readonly Appointment $appointment)
    {
        $this->appointment->loadMissing([
            'service',
            'client',
            'vendor',
        ]);

        $this->onConnection('redis');
    }

    public function via(object $notifiable): array
    {
        return $notifiable->telegram_id === null ? [] : ['telegram'];
    }

    /**
     * @throws JsonException
     */
    public function toTelegram($notifiable): TelegramMessage|TelegramBase
    {
        $this->ensureNotifyCorrectUser($notifiable);

        $tz = $this->appointment->client->timezone ?? $this->appointment->client->city->timezone ?? config('app.timezone');

        $toHours = intval(now()->diffInHours($this->appointment->start_time));

        return TelegramMessage::create()
            ->to($notifiable->telegram_id)
            ->line('*Напомиание*')
            ->line("Вы записаны на приём (часов до начала: {$toHours})")
            ->line("Услуга: *{$this->appointment->service->name}*")
            ->line("Поставщик: *{$this->appointment->vendor->name}*")
            ->line("Время: *{$this->appointment->start_time->setTimezone($tz)->format('d.m.Y H:i')}*")
            ->line("Статус: *{$this->appointment->status->ruLabel()}*")
            ->line("Комментарий: _{$this->appointment->vendor_comment}_")
            ->buttonWithCallback('Отменить', "booking/cancel/{$this->appointment->id}");
    }
}
