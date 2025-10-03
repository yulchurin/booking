<?php

namespace App\Dto\Schedule;

use Spatie\LaravelData\Data;

class ScheduleData extends Data
{
    public function __construct(
        public readonly string $startDate,
        public readonly string $endDate,
        public readonly string $startTime,
        public readonly string $endTime,
        /** @var array<DaysOfWeekJsonData> */
        public readonly array $daysOfWeek,
        public readonly bool $autoConfirm,
        public readonly bool $excludeDaysOff,
        public readonly int $quant = 30,
        public readonly ?string $description = null,
        public readonly ?string $breakStart = null,
        public readonly ?string $breakEnd = null,
        public readonly bool $declineAffected = false,
    ) {}
}
