<?php

namespace App\Listeners\Booking;

use App\Events\Booking\BookingCreateEvent;
use Illuminate\Contracts\Queue\ShouldQueue;

class BookingCancelListener implements ShouldQueue
{
    /**
     * Создать слушателя событий.
     */
    public function __construct() {}

    /**
     * Обработать событие.
     */
    public function handle(BookingCreateEvent $event): void
    {
        // $event->appointment->vendor->notify(new BookedNotification($event->appointment));
    }
}
