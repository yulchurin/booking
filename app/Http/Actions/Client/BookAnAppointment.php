<?php

namespace App\Http\Actions\Client;

use Exception;
use App\Models\Appointment;
use App\Exceptions\ActionException;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use App\Services\Booking\BookingService;
use App\Http\Resources\AppointmentResource;
use App\Http\Requests\Client\CreateBookAppointmentRequest;

class BookAnAppointment
{
    /**
     * @throws ActionException
     * @throws Exception
     */
    public function __invoke(CreateBookAppointmentRequest $request): AppointmentResource
    {
        $client = $request->user();

        $max = 5;

        if ($client === null) {
            $key = $request->ip() . $request->fingerprint();
            $attempt = (int) Cache::get($key);

            if (++$attempt > $max) {
                $message = str_starts_with(App::getLocale(), 'ru')
                    ? "Вы не можете забронировать более {$max} встреч за 12 часов"
                    : "You can not book more than {$max} appointments in 12 hours";

                throw new ActionException($message);
            }

            Cache::forget($key);
            Cache::put($key, $attempt, now()->addHours(12));
        }

        $bookingService = new BookingService($client);
        $appointment = $bookingService->book($request->toDataObject());

        $appointment = Appointment::query()
            ->with([
                'service',
                'client',
                'vendor',
            ])
            ->find($appointment->id);

        return new AppointmentResource($appointment);
    }
}
