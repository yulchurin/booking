<?php

namespace App\Services\DaData\Data;

use App\Models\City;

readonly class DataAndCity
{
    public function __construct(
        public GeoLocate $geoLocate,
        public City $city
    ) {}
}
