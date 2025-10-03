<?php

namespace App\Contracts;

use App\Models\Appointment;

interface LoggerContract
{
    public function log(Appointment $appointment): void;
}
