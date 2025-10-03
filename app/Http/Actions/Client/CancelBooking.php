<?php

namespace App\Http\Actions\Client;

use App\Enums\Status;
use App\Models\Appointment;
use App\Exceptions\UnauthorizedException;
use App\Http\Requests\Vendor\UpdateAppointmentStatus;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CancelBooking
{
    public function __invoke(UpdateAppointmentStatus $request, Appointment $appointment): AnonymousResourceCollection
    {
        if ($appointment->client_id !== $request->user()->id) {
            throw new UnauthorizedException;
        }

        if ($appointment->status === Status::CANCELLED) {
            return (new BookingList)($request);
        }

        $data = $request->toData();
        $appointment->status = Status::CANCELLED;
        $appointment->comment = $data->comment;
        $appointment->save();

        return (new BookingList)($request);
    }
}
