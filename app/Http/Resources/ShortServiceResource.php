<?php

namespace App\Http\Resources;

use App\Models\Service;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Service
 */
class ShortServiceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'duration' => $this->duration,
            'category' => new CategoryResource($this->serviceCategory),
            'address' => $this->address,
            'latitude' => $this->location->getLatitude(),
            'longitude' => $this->location->getLongitude(),
            'timezone' => $this->timezone,
            'distance' => $this->distance,
        ];
    }
}
