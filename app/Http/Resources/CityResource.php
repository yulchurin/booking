<?php

namespace App\Http\Resources;

use App\Models\City;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin City
 */
class CityResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'latitude' => $this->location->getLatitude(),
            'longitude' => $this->location->getLongitude(),
            'fiasId' => $this->fias_id,
            'timezone' => $this->timezone,
        ];
    }
}
