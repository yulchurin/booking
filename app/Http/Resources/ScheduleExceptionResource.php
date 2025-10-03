<?php

namespace App\Http\Resources;

use Exception;
use Carbon\Carbon;
use App\Models\ScheduleException;
use App\Services\Booking\TimeZonesConversions;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ScheduleException
 * @property ScheduleException $resource
 */
class ScheduleExceptionResource extends JsonResource
{
    /**
     * @throws Exception
     */
    public function toArray($request): array
    {
        $tz = $request->header('Timezone');

        [$hour, $minute] = TimeZonesConversions::getHourMinuteFromTimeString($this->start_time, true);
        [$hourEnd, $minuteEnd] = TimeZonesConversions::getHourMinuteFromTimeString($this->end_time);
        $start = now()->setTime($hour, $minute)->setTimezone($tz);
        $end = now()->setTime($hourEnd, $minuteEnd)->setTimezone($tz);

        return [
            'id' => $this->id,
            'description' => $this->description,
            'startDate' => Carbon::parse($this->start_date)->setTimezone($tz)->format('Y-m-d'),
            'endDate' => Carbon::parse($this->end_date)->setTimezone($tz)->format('Y-m-d'),
            'startTime' => $start->format('H:i'),
            'endTime' => $end->format('H:i'),
        ];
    }
}
