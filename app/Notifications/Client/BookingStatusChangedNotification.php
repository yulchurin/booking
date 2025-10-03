<?php

namespace App\Notifications\Client;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use App\Exceptions\ActionException;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Telegram\TelegramBase;
use App\Notifications\Traits\TelegramLimiterTrait;
use NotificationChannels\Telegram\TelegramMessage;

class BookingStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;
    use TelegramLimiterTrait;

    public readonly Appointment $appointment;

    public function __construct(int $appointmentId)
    {
        $this->appointment = Appointment::query()
            ->with([
                'service',
                'client',
                'vendor',
            ])
            ->findOrFail($appointmentId);

        $this->onConnection('redis');
    }

    public function via(object $notifiable): array
    {
        return $notifiable->telegram_id === null ? [] : ['telegram'];
    }

    /**
     * @throws ActionException
     */
    public function toTelegram($notifiable): TelegramMessage|TelegramBase
    {
        $client = $this->appointment->client;
        $service = $this->appointment->service;

        if ($client->id !== $notifiable->id) {
            throw new ActionException('Mismatch client user id...');
        }

        $tz = $client->timezone ?? $client->city->timezone ?? config('app.timezone');

        return TelegramMessage::create()
            ->to($notifiable->telegram_id)
            ->line('*Изменение статуса бронирования*')
            ->line("Услуга: *{$service->name}*")
            ->line("Время: *{$this->appointment->start_time->setTimezone($tz)->format('d.m.Y H:i')}*")
            ->line("Новый статус: *{$this->appointment->status->ruLabel()}*")
            ->line("Комментарий: _{$this->appointment->vendor_comment}_");
    }
}
