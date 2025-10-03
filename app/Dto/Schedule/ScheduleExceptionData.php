<?php

namespace App\Dto\Schedule;

use Spatie\LaravelData\Data;

class ScheduleExceptionData extends Data
{
    public function __construct(
        public readonly string $startDate,
        public readonly string $endDate,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly ?string $description = null,
        public readonly bool $declineAffected = false,
    ) {}
}
