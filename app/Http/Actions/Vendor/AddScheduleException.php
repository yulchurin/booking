<?php

namespace App\Http\Actions\Vendor;

use App\Models\Schedule;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use App\Exceptions\ActionException;
use App\Exceptions\UnauthenticatedException;
use App\Services\Booking\TimeZonesConversions;
use App\Http\Resources\ScheduleExceptionResource;
use App\Services\Booking\DeclineAffectedByException;
use App\Http\Requests\Vendor\ScheduleExceptionRequest;

class AddScheduleException
{
    public function __invoke(Schedule $schedule, ScheduleExceptionRequest $request): ScheduleExceptionResource
    {
        if ($schedule->user_id !== $request->user()->id) {
            throw new UnauthenticatedException;
        }

        $data = $request->toData();

        $exception = DB::transaction(function () use ($data, $schedule) {
            $start = TimeZonesConversions::setDateInAppTimezone($data->startDate);
            $end = TimeZonesConversions::setDateInAppTimezone($data->endDate);

            [$timeStartHour, $timeStartMinute] = TimeZonesConversions::getHourMinuteFromTimeString($data->startTime);
            [$timeEndHour,   $timeEndMinute] = TimeZonesConversions::getHourMinuteFromTimeString($data->endTime);

            $startTime = $start
                ->setTimezone(request()->header('Timezone'))
                ->setTime(hour: $timeStartHour, minute: $timeStartMinute)
                ->setTimezone(config('app.timezone'))
                ->toTimeString();

            $endTime = $end
                ->setTimezone(request()->header('Timezone'))
                ->setTime(hour: $timeEndHour, minute: $timeEndMinute)
                ->setTimezone(config('app.timezone'))
                ->toTimeString();

            $this->inBounds($schedule, $start, $end, $startTime, $endTime);

            $exception = $schedule
                ->exceptions()
                ->create([
                    'start_date' => $start,
                    'end_date' => $end,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'description' => $data->description,
                ]);

            if ($data->declineAffected === true) {
                $decline = new DeclineAffectedByException($exception);
                $decline();
            }

            return $exception;
        });

        return new ScheduleExceptionResource($exception);
    }

    protected function inBounds(
        Schedule $schedule,
        CarbonImmutable $start,
        CarbonImmutable $end,
        string $startTime,
        string $endTime,
    ): void {
        $scheduleStart = CarbonImmutable::parse($schedule->start_date);
        $scheduleEnd = CarbonImmutable::parse($schedule->end_date);

        // Convert schedule times to CarbonImmutable on an arbitrary date
        $scheduleStartTime = CarbonImmutable::createFromFormat('H:i', $schedule->start_time);
        $scheduleEndTime = CarbonImmutable::createFromFormat('H:i', $schedule->end_time);

        // Ensure the date range is within schedule
        if ($start->lt($scheduleStart) || $end->gt($scheduleEnd)) {
            throw new ActionException('exception out of bounds of schedule');
        }

        // Ensure the time range is within schedule
        $dataStartTime = CarbonImmutable::createFromFormat('H:i', $startTime);
        $dataEndTime = CarbonImmutable::createFromFormat('H:i', $endTime);

        if ($dataStartTime->lt($scheduleStartTime) || $dataEndTime->gt($scheduleEndTime)) {
            throw new ActionException('exception out of bounds of schedule');
        }
    }
}
