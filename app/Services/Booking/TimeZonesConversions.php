<?php

namespace App\Services\Booking;

use Exception;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class TimeZonesConversions
{
    /**
     * @param CarbonInterface $date
     * @param string $time
     * @param int $duration
     * @return array<CarbonInterface>
     * @throws Exception
     */
    public static function basicConversion(CarbonInterface $date, string $time, int $duration): array
    {
        [$hour, $minute] = TimeZonesConversions::getHourMinuteFromTimeString($time);
        $localTime = $date->setTimezone(request()->header('Timezone'))->setTime(hour: $hour, minute: $minute);

        $applicationTimeStart = $localTime->setTimezone(config('app.timezone'));
        $applicationTimeEnd = $applicationTimeStart->addMinutes($duration);

        return [
            $applicationTimeStart,
            $applicationTimeEnd,
        ];
    }

    /**
     * @throws Exception
     */
    public static function getHourMinuteFromTimeString(string $time, bool $asString = false): array
    {
        if (preg_match('/^(0?[0-9]|1\d|2[0-3]):[0-5]\d$/', $time) === false) {
            throw new Exception('Invalid time format');
        }

        if ($asString === true) {
            return explode(':', $time);
        }

        return array_map('intval', explode(':', $time));
    }

    public static function dateToAppTimeZone(CarbonInterface $date): CarbonInterface
    {
        $localTime = $date->setTimezone(request()->header('Timezone'));

        return $localTime->setTimezone(config('app.timezone'));
    }

    public static function setDateInAppTimezone(string $date): CarbonImmutable
    {
        $userTz = request()->header('Timezone');
        $appTz = config('app.timezone');

        [$y, $m, $d] = array_map('intval', explode('-', $date));

        return CarbonImmutable::now()
            ->setTimezone($userTz)
            ->setDate($y, $m, $d)
            ->setTimezone($appTz);
    }
}
