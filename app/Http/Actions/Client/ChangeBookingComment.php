<?php

namespace App\Http\Actions\Client;

use App\Models\Appointment;
use App\Exceptions\UnauthorizedException;
use App\Http\Resources\AppointmentResource;
use App\Http\Requests\Client\ChangeBookingCommentRequest;

class ChangeBookingComment
{
    public function __invoke(ChangeBookingCommentRequest $request, Appointment $appointment): AppointmentResource
    {
        if ($appointment->client_id !== $request->user()->id) {
            throw new UnauthorizedException;
        }

        $appointment->comment = $request->validated('comment');
        $appointment->save();

        return new AppointmentResource($appointment);
    }
}
