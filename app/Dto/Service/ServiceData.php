<?php

namespace App\Dto\Service;

use Spatie\LaravelData\Data;
use App\Services\DaData\Data\GeoLocate;

class ServiceData extends Data
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly string|int $price,
        public readonly int $duration,
        public readonly int $category,
        public readonly ?GeoLocate $data,
        public readonly bool $useCurrentLocation,
        public readonly bool $locationWasChanged,
        public readonly ?int $cityId,
        public readonly null|float|string $latitude,
        public readonly null|float|string $longitude,
    ) {}
}
