<?php

namespace App\Http\Actions\Client;

use App\Enums\Status;
use App\Models\Service;
use App\Models\Schedule;
use Mactape\IsDayOff\IsDayOff;
use App\Http\Resources\ScheduleResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetUserSchedule
{
    public function __invoke(int $serviceId): AnonymousResourceCollection
    {
        $service = Service::query()->findOrFail($serviceId);

        $schedules = Schedule::query()
            ->where('user_id', $service->user_id)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->with([
                'exceptions' => function ($query) {
                    $query
                        ->whereDate('start_date', '<=', now())
                        ->whereDate('end_date', '>=', now());
                },
                'appointments' => function ($query) {
                    $query
                        ->whereIn('status', Status::unavailableToBook())
                        ->where('start_time', '>=', now());
                },
            ])
            ->get();

        return ScheduleResource::collection($schedules)->additional([
            'daysOff' => IsDayOff::fileContent(),
        ]);
    }
}
