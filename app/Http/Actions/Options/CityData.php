<?php

namespace App\Http\Actions\Options;

use Spatie\LaravelData\Data;
use Clickbar\Magellan\Data\Geometries\Point;

class CityData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $address,
        public readonly Point $location,
        public readonly string $fias_id,
        public readonly string $timezone,
    ) {}
}
