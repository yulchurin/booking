<?php

namespace App\Jobs;

use App\Enums\Status;
use App\Models\Appointment;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Notifications\Client\BookingStatusChangedNotification;

class StatusChangedByVendorJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $appointmentId,
        public readonly string $status,
        public readonly ?string $message = null,
    ) {}

    public function handle(): void
    {
        $appointment = Appointment::query()
            ->with('client')
            ->find($this->appointmentId);

        $appointment->status = Status::from($this->status);
        $appointment->vendor_comment = $this->message;
        $appointment->save();
        $appointment->client->notify(new BookingStatusChangedNotification($appointment->id));
    }
}
