<?php

namespace App\Services\DaData\Data;

use Spatie\LaravelData\Data;

class GeoLocate extends Data
{
    public function __construct(
        public readonly string $value,
        public readonly string $unrestricted_value,
        public readonly LocationData $data,
    ) {}
}
