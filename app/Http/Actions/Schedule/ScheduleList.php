<?php

namespace App\Http\Actions\Schedule;

use Illuminate\Http\Request;
use App\Http\Resources\ScheduleResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ScheduleList
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $slots = $request
            ->user()
            ->schedules()
            ->with('exceptions')
            ->whereDate('end_date', '>=', now())
            // ->whereDate('start_date', '<=', now())
            ->paginate();

        return ScheduleResource::collection($slots);
    }
}
