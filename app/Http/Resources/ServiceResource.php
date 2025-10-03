<?php

namespace App\Http\Resources;

use App\Models\Service;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Service
 */
class ServiceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'duration' => $this->duration,
            'user' => $this->relationLoaded('user') ? new UserResource($this->user) : null,
            'category' => new CategoryResource($this->serviceCategory),
            'city' => new CityResource($this->city),
            'address' => $this->address,
            'latitude' => $this->location->getLatitude(),
            'longitude' => $this->location->getLongitude(),
            'timezone' => $this->timezone,
        ];
    }
}
