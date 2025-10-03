<?php

namespace App\Dto\Schedule;

use Spatie\LaravelData\Data;

class DaysOfWeekJsonData extends Data
{
    public function __construct(
        public readonly int $index,
    ) {}
}
