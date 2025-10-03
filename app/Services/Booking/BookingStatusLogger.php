<?php

namespace App\Services\Booking;

use App\Enums\Status;
use App\Models\StatusLog;
use App\Models\Appointment;
use App\Contracts\LoggerContract;
use Illuminate\Support\Facades\Log;

class BookingStatusLogger implements LoggerContract
{
    public function log(Appointment $appointment): void
    {
        if (request()->user() === null) {
            // Log::warning('no user in request for appointment');
            return;
        }

        $appointment->loadMissing([
            'vendor',
            'client',
            'service',
        ]);

        StatusLog::query()->create([
            'appointment_id' => $appointment->id,
            'status' => $appointment->status ?? Status::PENDING,
            'price' => $appointment->service->price,
            'updated_by' => request()->user()->id,
            'snapshot' => $appointment,
        ]);
    }
}
