<?php

namespace App\Console\Commands;

use App\Enums\Status;
use App\Models\Appointment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Notifications\Client\UpcomingAppointmentNotification;

class SendNotificationsAboutUpcomingAppointment extends Command
{
    protected $signature = 'bookings:send-notifications-upcoming';

    protected $description = 'Sends notifications about upcoming appointments';

    public function handle(): int
    {
        $appointments = Appointment::query()
            ->with('client')
            ->where('status', Status::CONFIRMED)
            ->where(function ($query) {
                $query
                    ->whereBetween('start_time', [
                        now()->addHours(22)->addMinutes(15),
                        now()->addHours(24)->addMinutes(15),
                    ])
                    ->orWhereBetween('start_time', [
                        now()->addMinutes(30),
                        now()->addHours(2)->addMinutes(15),
                    ]);
            });

        $appointments->chunkById(1000, function ($appointments) {
            foreach ($appointments as $appointment) {
                $lock = Cache::lock("lock_for_{$appointment->id}", 3600 * 8);

                if ($lock->get() === true) {
                    $appointment->client->notify(new UpcomingAppointmentNotification($appointment));
                }
            }
        });

        return 0;
    }
}
