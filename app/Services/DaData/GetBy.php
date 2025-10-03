<?php

namespace App\Services\DaData;

use Illuminate\Support\Collection;
use App\Services\DaData\Data\Clean;
use Illuminate\Support\Facades\Facade;
use App\Services\DaData\Data\GeoLocate;

/**
 * @method static Collection<GeoLocate> location(float $latitude, float $longitude)
 * @method static Collection<GeoLocate> suggest(string $search)
 * @method static Clean clean(string $search)
 */
final class GetBy extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DaDataService::class;
    }
}
