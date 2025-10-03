<?php

namespace App\Http\Actions\Passwordless;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\Booking\BookingService;
use App\Exceptions\UnauthorizedException;

class DeclineAppointment
{
    public function __invoke(Request $request, int $appointmentId): JsonResponse
    {
        if ($request->hasValidSignature() === false) {
            throw new UnauthorizedException;
        }

        BookingService::decline(
            appointment: Appointment::query()->findOrFail($appointmentId),
            comment: 'Declined By Bot',
            byBot: true
        );

        return ok();
    }
}
