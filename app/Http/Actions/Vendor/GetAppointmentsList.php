<?php

namespace App\Http\Actions\Vendor;

use Illuminate\Http\Request;
use App\Http\Resources\AppointmentResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetAppointmentsList
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $appointments = $request
            ->user()
            ->appointmentsAsVendor()
            ->whereDate('start_time', '>=', now())
            ->with([
                'client',
                'service',
            ])
            ->paginate();

        return AppointmentResource::collection($appointments);
    }
}
