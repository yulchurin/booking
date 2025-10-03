<?php

namespace App\Http\Resources;

use App\Models\User;
use Brick\PhoneNumber\PhoneNumberFormat;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'nickname' => $this->nickname,
            'email' => $this->email,
            'phone' => $this->phone?->format(PhoneNumberFormat::E164),
            'tg' => [
                'photo' => $this->tg_photo_url,
            ],
            'link' => $this->link,
            'city' => $this->relationLoaded('city') ? $this->city : null,
            'services' => ShortServiceResource::collection($this->whenLoaded('services')),
            'registered' => $this->created_at,
            'confirmed' => [
                'email' => $this->email_verified_at !== null,
                'phone' => $this->phone_verified_at !== null,
            ],
        ];
    }
}
