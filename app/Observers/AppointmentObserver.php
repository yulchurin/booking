<?php

namespace App\Observers;

use App\Models\Appointment;
use App\Services\Booking\BookingStatusLogger;

class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        $this->log($appointment);
    }

    public function updated(Appointment $appointment): void
    {
        $this->log($appointment);
    }

    public function deleted(Appointment $appointment): void
    {
        $this->log($appointment);
    }

    public function restored(Appointment $appointment): void
    {
        $this->log($appointment);
    }

    public function forceDeleted(Appointment $appointment): void
    {
        $this->log($appointment);
    }

    protected function log(Appointment $appointment): void
    {
        $logger = new BookingStatusLogger;
        $logger->log($appointment);
    }
}
