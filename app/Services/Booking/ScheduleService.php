<?php

namespace App\Services\Booking;

use Exception;
use App\Models\User;
use App\Models\Schedule;
use Carbon\CarbonImmutable;
use App\Dto\Schedule\ScheduleData;
use Illuminate\Support\Facades\DB;
use App\Exceptions\ActionException;
use App\Contracts\SchedulingContract;

final class ScheduleService implements SchedulingContract
{
    protected CarbonImmutable $start;

    protected CarbonImmutable $end;

    public function __construct(
        public readonly User $user,
        public readonly ScheduleData $data,
    ) {
        $this->start = TimeZonesConversions::setDateInAppTimezone($this->data->startDate);
        $this->end = TimeZonesConversions::setDateInAppTimezone($this->data->endDate);
    }

    /**
     * @throws ActionException|Exception
     */
    public function createSchedule(): Schedule
    {
        $this->checkConflicts();

        [$timeStartHour, $timeStartMinute] = TimeZonesConversions::getHourMinuteFromTimeString($this->data->startTime);
        [$timeEndHour,   $timeEndMinute] = TimeZonesConversions::getHourMinuteFromTimeString($this->data->endTime);

        $startTime = $this->start
            ->setTimezone(request()->header('Timezone'))
            ->setTime(hour: $timeStartHour, minute: $timeStartMinute)
            ->setTimezone(config('app.timezone'))
            ->toTimeString();

        $endTime = $this->end
            ->setTimezone(request()->header('Timezone'))
            ->setTime(hour: $timeEndHour, minute: $timeEndMinute)
            ->setTimezone(config('app.timezone'))
            ->toTimeString();

        $startBreakTime = null;
        $endBreakTime = null;
        if ($this->data->breakStart !== null && $this->data->breakEnd !== null) {
            [$breakStartHour, $breakStartMinute] = TimeZonesConversions::getHourMinuteFromTimeString($this->data->breakStart);
            [$breakEndHour,   $breakEndMinute] = TimeZonesConversions::getHourMinuteFromTimeString($this->data->breakEnd);

            $startBreakTime = $this->start
                ->setTimezone(request()->header('Timezone'))
                ->setTime(hour: $breakStartHour, minute: $breakStartMinute)
                ->setTimezone(config('app.timezone'))
                ->toTimeString();

            $endBreakTime = $this->end
                ->setTimezone(request()->header('Timezone'))
                ->setTime(hour: $breakEndHour, minute: $breakEndMinute)
                ->setTimezone(config('app.timezone'))
                ->toTimeString();
        }

        /** @var Schedule $schedule */
        $schedule = $this
            ->user
            ->schedules()
            ->create([
                'description' => $this->data->description,
                'start_date' => $this->start,
                'end_date' => $this->end,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'quant' => $this->data->quant,
                'break_start' => $startBreakTime,
                'break_end' => $endBreakTime,
                'days_of_week' => $this->data->daysOfWeek,
                'auto_confirm' => $this->data->autoConfirm,
                'exclude_days_off' => $this->data->excludeDaysOff,
            ]);

        return $schedule;
    }

    /**
     * @throws ActionException|Exception
     */
    public function updateSchedule(Schedule $schedule): Schedule
    {
        return DB::transaction(function () use ($schedule) {
            $old = clone $schedule;

            [$timeStartHour, $timeStartMinute] = TimeZonesConversions::getHourMinuteFromTimeString($this->data->startTime);
            [$timeEndHour,   $timeEndMinute] = TimeZonesConversions::getHourMinuteFromTimeString($this->data->endTime);

            $startTime = $this->start
                ->setTimezone(request()->header('Timezone'))
                ->setTime(hour: $timeStartHour, minute: $timeStartMinute)
                ->setTimezone(config('app.timezone'))
                ->toTimeString();

            $endTime = $this->end
                ->setTimezone(request()->header('Timezone'))
                ->setTime(hour: $timeEndHour, minute: $timeEndMinute)
                ->setTimezone(config('app.timezone'))
                ->toTimeString();

            $startBreakTime = null;
            $endBreakTime = null;

            if ($this->data->breakStart !== null && $this->data->breakEnd !== null) {
                [$breakStartHour, $breakStartMinute] = TimeZonesConversions::getHourMinuteFromTimeString($this->data->breakStart);
                [$breakEndHour,   $breakEndMinute] = TimeZonesConversions::getHourMinuteFromTimeString($this->data->breakEnd);

                $startBreakTime = $this->start
                    ->setTimezone(request()->header('Timezone'))
                    ->setTime(hour: $breakStartHour, minute: $breakStartMinute)
                    ->setTimezone(config('app.timezone'))
                    ->toTimeString();

                $endBreakTime = $this->end
                    ->setTimezone(request()->header('Timezone'))
                    ->setTime(hour: $breakEndHour, minute: $breakEndMinute)
                    ->setTimezone(config('app.timezone'))
                    ->toTimeString();
            }

            $schedule
                ->fill([
                    'description' => $this->data->description,
                    'start_date' => $this->start,
                    'end_date' => $this->end,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'quant' => $this->data->quant,
                    'break_start' => $startBreakTime,
                    'break_end' => $endBreakTime,
                    'days_of_week' => $this->data->daysOfWeek,
                    'auto_confirm' => $this->data->autoConfirm,
                    'exclude_days_off' => $this->data->excludeDaysOff,
                ]);

            $this->checkConflicts($schedule->id);
            $schedule->save();

            if ($this->data->declineAffected === true) {
                $decline = new DeclineAffected($old, $schedule);
                $decline();
            }

            return $schedule;
        });
    }

    /**
     * @throws ActionException
     */
    protected function checkConflicts(?int $id = null): void
    {
        $hasConflict = $this
            ->user
            ->schedules()
            ->when($id !== null, fn($q) => $q->where('id', '!=', $id))
            ->where(function ($query) {
                $query->whereBetween('start_date', [$this->start, $this->end])
                    ->orWhereBetween('end_date', [$this->start, $this->end])
                    ->orWhere(function ($query) {
                        $query->where('start_date', '<=', $this->start)
                            ->where('end_date', '>=', $this->end);
                    });
            })
            ->exists();

        if ($hasConflict) {
            throw new ActionException('Conflicts in schedule');
        }
    }
}
