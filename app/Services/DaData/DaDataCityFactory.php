<?php

namespace App\Services\DaData;

use App\Models\City;
use Illuminate\Support\Str;
use App\Services\DaData\Data\GeoLocate;
use App\Services\DaData\Data\DataAndCity;
use Clickbar\Magellan\Data\Geometries\Point;

class DaDataCityFactory
{
    public function bySuggest(string $search): DataAndCity
    {
        $data = GetBy::suggest(search: $search);

        /** @var GeoLocate $ddt */
        $ddt = $data->first();
        $city = $this->byGeoLocateData($ddt);

        return new DataAndCity(geoLocate: $ddt, city: $city);
    }

    public function byLocation(float $latitude, float $longitude): DataAndCity
    {
        $data = GetBy::location(latitude: $latitude, longitude: $longitude);

        /** @var GeoLocate $ddt */
        $ddt = $data->first();
        $city = City::query()->firstOrCreate([
            'fias_id' => $ddt->data->city_fias_id ?? $ddt->data->settlement_fias_id,
        ], [
            'name' => $ddt->data->city ?? $ddt->data->settlement,
            'address' => $ddt->unrestricted_value,
            'location' => Point::makeGeodetic(latitude: $latitude, longitude: $longitude),
            'timezone' => Str::replace('UTC', 'GMT', GetBy::clean($ddt->value)->timezone),
        ]);

        return new DataAndCity(geoLocate: $ddt, city: $city);
    }

    public function byGeoLocateData(GeoLocate $ddt): City
    {
        $latitude = floatval($ddt->data->geo_lat);
        $longitude = floatval($ddt->data->geo_lon);

        return City::query()->firstOrCreate([
            'fias_id' => $ddt->data->city_fias_id ?? $ddt->data->settlement_fias_id,
        ], [
            'name' => $ddt->data->city ?? $ddt->data->settlement,
            'address' => $ddt->unrestricted_value,
            'location' => Point::makeGeodetic(latitude: $latitude, longitude: $longitude),
            'timezone' => Str::replace('UTC', 'GMT', GetBy::clean($ddt->value)->timezone),
        ]);
    }
}
