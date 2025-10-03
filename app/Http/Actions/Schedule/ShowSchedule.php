<?php

namespace App\Http\Actions\Schedule;

use App\Models\Schedule;
use App\Http\Resources\ScheduleResource;

class ShowSchedule
{
    public function __invoke(Schedule $schedule): ScheduleResource
    {
        return new ScheduleResource($schedule);
    }
}
