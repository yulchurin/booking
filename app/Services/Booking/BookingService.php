<?php

namespace App\Services\Booking;

use Exception;
use App\Models\User;
use App\Enums\Status;
use App\Models\Schedule;
use App\Models\Appointment;
use App\Dto\Booking\BookingData;
use App\Contracts\BookingContract;
use Illuminate\Support\Facades\DB;
use App\Exceptions\ActionException;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;
use App\Notifications\Vendor\BookedNotification;
use Illuminate\Contracts\Cache\LockTimeoutException;
use App\Notifications\Client\BookingStatusChangedNotification;
use App\Notifications\Vendor\AppointmentStatusChangedNotification;

final class BookingService implements BookingContract
{
    public function __construct(
        protected ?User $client
    ) {
        if ($this->client === null) {
            $this->client = User::query()->where('telegram_id', 7238238587)->first();
        }
    }

    public static function ensureThatVendorIsCorrect(User $vendor, Appointment $appointment): bool
    {
        return $vendor->id === $appointment->vendor_id;
    }

    public static function ensureThatClientIsCorrect(User $client, Appointment $appointment): bool
    {
        return $client->id === $appointment->client_id;
    }

    /**
     * @throws ActionException
     * @throws Exception
     */
    public function book(BookingData $booking): Appointment
    {
        $key = "{$booking->slot->format('Y-m-d')}_{$booking->service->user_id}";
        $lock = Cache::lock($key, 5);

        try {
            $lock->block(5);

            if ($this->checkIsAvailable($booking) === false) {
                $lock->release();

                throw new ActionException('Selected time is not available for appointments');
            }

            $appointment = DB::transaction(function () use ($booking) {
                $start = $booking->slot;
                $end = $booking->slot->addMinutes($booking->service->duration);

                /** @var null|Schedule $schedule */
                $schedule = $booking
                    ->service
                    ->user
                    ->schedules()
                    ->where('start_time', '<=', $start)
                    ->where('end_time', '>=', $end)
                    ->first();

                if ($schedule === null) {
                    throw new ActionException('Selected time is not available for appointments', Response::HTTP_UNPROCESSABLE_ENTITY);
                }

                /** @var Appointment $appointment */
                $appointment = Appointment::query()->create([
                    'start_time' => $start,
                    'end_time' => $end,
                    'vendor_id' => $booking->service->user_id,
                    'client_id' => $this->client->id,
                    'service_id' => $booking->service->id,
                    'comment' => $booking->comment,
                    'phone' => $booking->phone,
                ]);

                if ($schedule->auto_confirm === true) {
                    $appointment->status = Status::CONFIRMED;
                    $appointment->save();
                }

                return $appointment;
            });
        } catch (LockTimeoutException $e) {
            throw new ActionException('Timeout', Response::HTTP_REQUEST_TIMEOUT);
        } finally {
            $lock->release();
        }

        $booking->service->user->notify(new BookedNotification($appointment->id));

        return $appointment;
    }

    public static function confirm(
        Appointment $appointment,
        ?string $comment = null,
        bool $byBot = false
    ): Appointment {
        if ($appointment->status === Status::CONFIRMED) {
            return $appointment;
        }

        if ($appointment->status === Status::CANCELLED) {
            throw new ActionException('Can not confirm cancelled appointment', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return self::confirmOrDecline(
            appointment: $appointment,
            status: Status::CONFIRMED,
            comment: $comment,
            byBot: $byBot
        );
    }

    public static function cancel(
        Appointment $appointment,
        ?string $comment = null,
        bool $byBot = false,
    ): Appointment {
        if ($appointment->status === Status::CANCELLED) {
            return $appointment;
        }

        $appointment->status = Status::CANCELLED;

        if ($comment !== null) {
            $appointment->comment = $comment;
        }

        $appointment->save();

        $appointment->vendor->notify(new AppointmentStatusChangedNotification($appointment->id));

        return $appointment;
    }

    public static function complete(
        Appointment $appointment,
        ?string $comment = null,
    ): Appointment {
        if ($appointment->status === Status::COMPLETED) {
            return $appointment;
        }

        if ($comment !== null) {
            $appointment->comment = $comment;
        }

        $appointment->status = Status::COMPLETED;
        $appointment->save();

        return $appointment;
    }

    public static function decline(
        Appointment $appointment,
        ?string $comment = null,
        bool $byBot = false,
    ): Appointment {
        if ($appointment->status === Status::DECLINED) {
            return $appointment;
        }

        return self::confirmOrDecline(
            appointment: $appointment,
            status: Status::DECLINED,
            comment: $comment,
            byBot: $byBot
        );
    }

    /**
     * @throws Exception
     */
    protected function checkIsAvailable(BookingData $booking): bool
    {
        $availability = new AvailabilityService;

        return
            $availability->available(
                service: $booking->service,
                start: $booking->slot,
            )
            && $availability->availableForClient(
                service: $booking->service,
                start: $booking->slot,
                client: $this->client
            );
    }

    protected static function confirmOrDecline(
        Appointment $appointment,
        Status $status,
        ?string $comment = null,
        bool $byBot = false,
    ): Appointment {
        $appointment->status = $status;

        if ($comment !== null) {
            $appointment->vendor_comment = $comment;
        }

        $appointment->save();

        $appointment->client->notify(new BookingStatusChangedNotification($appointment->id));

        if ($byBot === true) {
            $appointment->vendor->notify(new AppointmentStatusChangedNotification($appointment->id));
        }

        return $appointment;
    }
}
