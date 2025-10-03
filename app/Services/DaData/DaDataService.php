<?php

namespace App\Services\DaData;

use Dadata\DadataClient;
use Illuminate\Support\Collection;
use App\Services\DaData\Data\Clean;
use App\Services\DaData\Data\GeoLocate;
use GuzzleHttp\Exception\GuzzleException;

class DaDataService
{
    public DadataClient $daData;

    public function __construct()
    {
        $this->daData = new DadataClient(config('services.dadata.api_key'), config('services.dadata.secret_key'));
    }

    /**
     * @param float $latitude
     * @param float $longitude
     * @return Collection<GeoLocate>
     * @throws GuzzleException
     */
    public function location(float $latitude, float $longitude): Collection
    {
        return collect(GeoLocate::collect($this->daData->geolocate('address', $latitude, $longitude)));
    }

    /**
     * @throws GuzzleException
     */
    public function suggest(string $search): Collection
    {
        return collect(GeoLocate::collect($this->daData->suggest('address', $search)));
    }

    /**
     * @throws GuzzleException
     */
    public function clean(string $search): Clean
    {
        return Clean::from($this->daData->clean('address', $search));
    }

    public function nearby(string|float $latitude, string|float $longitude, string|float|int $radius) {}
}
