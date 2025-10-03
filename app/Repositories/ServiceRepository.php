<?php

namespace App\Repositories;

use App\Models\Service;
use App\Dto\Service\ServiceData;
use App\Services\DaData\CreateBy;
use Illuminate\Support\Facades\Log;
use Clickbar\Magellan\Data\Geometries\Point;

final class ServiceRepository
{
    protected ServiceData $serviceData;

    public function __construct(
        protected Service $service
    ) {}

    public function saveByData(ServiceData $serviceData): Service
    {
        $this->serviceData = $serviceData;

        $this->service->forceFill([
            'name' => $this->serviceData->name,
            'description' => $this->serviceData->description,
            'price' => $this->serviceData->price,
            'duration' => $this->serviceData->duration,
            'service_category_id' => $this->serviceData->category,
        ]);

        if ($this->serviceData->locationWasChanged === true) {
            $this->setServiceCity();
        }

        $this->service->save();

        return $this->service;
    }

    protected function setServiceCity(): void
    {
        if ($this->serviceData->useCurrentLocation === true) {
            $dnc = CreateBy::byLocation(latitude: $this->serviceData->latitude, longitude: $this->serviceData->longitude);
            $this->service->city()->associate($dnc->city);
            $this->service->address = $dnc->geoLocate->value;

            $this->service->location = Point::makeGeodetic(
                latitude: $this->serviceData->latitude,
                longitude: $this->serviceData->longitude,
            );
            $this->service->timezone = $this->service->city->timezone;

            return;
        }

        if ($this->serviceData->data !== null) {
            $this->service->city()->associate(CreateBy::byGeoLocateData($this->serviceData->data));
            $this->service->address = $this->serviceData->data->value;

            $this->service->location = Point::makeGeodetic(
                latitude: $this->serviceData->data->data->geo_lat,
                longitude: $this->serviceData->data->data->geo_lon,
            );
            $this->service->timezone = $this->service->city->timezone;

            return;
        }

        Log::error('Service data is empty fucked up');
        Log::debug($this->serviceData->toArray());
    }
}
