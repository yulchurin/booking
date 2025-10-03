<?php

namespace App\Http\Actions\Schedule;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exceptions\UnauthenticatedException;
use App\Services\Booking\DeclineAffectedByRemove;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DeleteSchedule
{
    public function __invoke(Schedule $schedule, string $affect, Request $request): AnonymousResourceCollection
    {
        if ($schedule->user_id !== $request->user()->id) {
            throw new UnauthenticatedException;
        }

        DB::transaction(function () use ($schedule, $affect) {
            if ($affect === 'true') {
                (new DeclineAffectedByRemove($schedule))();
            }

            $schedule->delete();
        });

        return (new ScheduleList)($request);
    }
}
