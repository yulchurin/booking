<?php

use Illuminate\Support\Facades\Schedule;
use App\Console\Commands\SendNotificationsAboutUpcomingAppointment;

Schedule::command(SendNotificationsAboutUpcomingAppointment::class)->hourly();
Schedule::command('model:prune')->daily();
