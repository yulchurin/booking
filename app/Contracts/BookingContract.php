<?php

namespace App\Contracts;

use App\Models\Appointment;
use App\Dto\Booking\BookingData;

interface BookingContract
{
    public function book(BookingData $booking);

    public static function confirm(Appointment $appointment);

    public static function cancel(Appointment $appointment, ?string $comment = null);

    public static function complete(Appointment $appointment);

    public static function decline(Appointment $appointment, ?string $comment = null);
}
