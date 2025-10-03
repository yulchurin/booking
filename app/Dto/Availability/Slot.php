<?php

namespace App\Dto\Availability;

use Spatie\LaravelData\Data;

class Slot extends Data
{
    public function __construct(
        public readonly string $date,
        public array $slots = [],
    ) {}
}
