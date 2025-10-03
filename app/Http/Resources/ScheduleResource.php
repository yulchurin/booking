<?php

namespace App\Http\Resources;

use Exception;
use Carbon\Carbon;
use App\Models\Schedule;
use App\Services\Booking\TimeZonesConversions;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Schedule
 * @property Schedule $resource
 */
class ScheduleResource extends JsonResource
{
    /**
     * @throws Exception
     */
    public function toArray($request): array
    {
        $tz = $request->header('Timezone');
        $breakStart = null;
        $breakEnd = null;

        [$hour, $minute] = TimeZonesConversions::getHourMinuteFromTimeString($this->start_time, true);
        [$hourEnd, $minuteEnd] = TimeZonesConversions::getHourMinuteFromTimeString($this->end_time);
        $start = now()->setTime($hour, $minute)->setTimezone($tz);
        $end = now()->setTime($hourEnd, $minuteEnd)->setTimezone($tz);

        if ($this->break_start !== null && $this->break_end !== null) {
            [$hourBreak, $minuteBreak] = TimeZonesConversions::getHourMinuteFromTimeString($this->break_start, true);
            [$hourEndBreak, $minuteEndBreak] = TimeZonesConversions::getHourMinuteFromTimeString($this->break_end, true);
            $breakStart = now()->setTime($hourBreak, $minuteBreak)->setTimezone($tz);
            $breakEnd = now()->setTime($hourEndBreak, $minuteEndBreak)->setTimezone($tz);
        }

        return [
            'id' => $this->id,
            'description' => $this->description,
            'startDate' => Carbon::parse($this->start_date)->setTimezone($tz)->format('Y-m-d'),
            'endDate' => Carbon::parse($this->end_date)->setTimezone($tz)->format('Y-m-d'),
            'startTime' => $start->format('H:i'),
            'endTime' => $end->format('H:i'),
            'quant' => $this->quant,
            'breakStart' => $breakStart?->format('H:i'),
            'breakEnd' => $breakEnd?->format('H:i'),
            'daysOfWeek' => $this->days_of_week,
            'autoConfirm' => $this->auto_confirm,
            'excludeDaysOff' => $this->exclude_days_off,

            'exceptions' => ScheduleExceptionResource::collection($this->whenLoaded('exceptions')),
            'appointments' => AppointmentResource::collection($this->whenLoaded('appointments')),
        ];
    }
}
