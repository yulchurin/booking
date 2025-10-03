<?php

namespace App\Services\DaData;

use App\Models\City;
use Illuminate\Support\Facades\Facade;
use App\Services\DaData\Data\GeoLocate;
use App\Services\DaData\Data\DataAndCity;

/**
 * @method static DataAndCity byLocation(float $latitude, float $longitude)
 * @method static DataAndCity bySuggest(string $search)
 * @method static City byGeoLocateData(GeoLocate $ddt)
 */
final class CreateBy extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DaDataCityFactory::class;
    }
}
