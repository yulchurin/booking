<?php

namespace App\Notifications\Vendor;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Telegram\TelegramBase;
use NotificationChannels\Telegram\TelegramMessage;

class AppointmentStatusChangedNotification extends Notification implements ShouldQueue
{
    use CheckRelationTrait;
    use Queueable;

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

    public function toTelegram($notifiable): TelegramMessage|TelegramBase
    {
        $this->ensureNotifyCorrectVendor($notifiable);

        $client = $this->appointment->client;
        $service = $this->appointment->service;
        $vendor = $this->appointment->vendor;

        $tz = $vendor->timezone ?? $vendor->city->timezone ?? config('app.timezone');

        return TelegramMessage::create()
            ->to($notifiable->telegram_id)
            ->line('😊 Статус изменён')
            ->line("Услуга: *{$service->name}*")
            ->line("Клиент: *{$client->name}*")
            ->line("Время: *{$this->appointment->start_time->setTimezone($tz)->format('d.m.Y H:i')}*")
            ->line("Статус: *{$this->appointment->status->ruLabel()}*")
            ->line("Комментарий: _{$this->appointment->comment}_")
            ->line("Тел.: _{$this->appointment->phone}_");
    }
}
