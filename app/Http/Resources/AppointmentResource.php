<?php

namespace App\Http\Resources;

use App\Models\Appointment;
use Brick\PhoneNumber\PhoneNumberFormat;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Appointment
 * @property Appointment $resource
 */
class AppointmentResource extends JsonResource
{
    public function toArray($request): array
    {
        $tz = $request->header('Timezone');

        return [
            'id' => $this->id,
            'date' => $this->start_time->setTimezone($tz)->format('Y-m-d'),
            'start' => $this->start_time->setTimezone($tz)->toTimeString('minute'),
            'end' => $this->end_time->setTimezone($tz)->toTimeString('minute'),
            'status' => $this->status,
            'statusRuLabel' => $this->status->ruLabel(),
            'vendor' => $this->whenLoaded('vendor'),
            'client' => $this->whenLoaded('client'),
            'service' => $this->whenLoaded('service'),
            'phone' => $this->phone?->format(PhoneNumberFormat::E164),
            'comment' => $this->comment,
            'vendorComment' => $this->vendor_comment,
        ];
    }
}
