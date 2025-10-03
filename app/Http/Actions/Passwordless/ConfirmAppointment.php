<?php

namespace App\Http\Actions\Passwordless;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\Booking\BookingService;
use App\Exceptions\UnauthorizedException;

class ConfirmAppointment
{
    public function __invoke(Request $request, int $appointmentId): JsonResponse
    {
        if ($request->hasValidSignature() === false) {
            throw new UnauthorizedException;
        }

        BookingService::confirm(
            appointment: Appointment::query()->findOrFail($appointmentId),
            comment: 'Confirmed By Bot',
            byBot: true
        );

        return ok();
    }
}
