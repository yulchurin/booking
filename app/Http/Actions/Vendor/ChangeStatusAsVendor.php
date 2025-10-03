<?php

namespace App\Http\Actions\Vendor;

use App\Models\Appointment;
use App\Exceptions\UnauthorizedException;
use App\Http\Resources\AppointmentResource;
use App\Http\Requests\Vendor\UpdateAppointmentStatus;
use App\Notifications\Client\BookingStatusChangedNotification;

class ChangeStatusAsVendor
{
    public function __invoke(UpdateAppointmentStatus $request, Appointment $appointment): AppointmentResource
    {
        if ($appointment->vendor_id !== $request->user()->id) {
            throw new UnauthorizedException;
        }

        $data = $request->toData();

        if ($data->status === $appointment->status) {
            return new AppointmentResource($appointment);
        }

        $appointment->status = $data->status;
        $appointment->vendor_comment = $data->comment;
        $appointment->save();
        $appointment->loadMissing('client');
        $appointment->client->notify(new BookingStatusChangedNotification($appointment->id));

        return new AppointmentResource($appointment);
    }
}
