<?php

namespace App\Http\Actions\Client;

use Illuminate\Http\Request;
use App\Http\Resources\AppointmentResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookingList
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $bookings = $request
            ->user()
            ->bookings()
            ->with([
                'client',
                'service',
                'vendor',
            ])
            ->paginate();

        return AppointmentResource::collection($bookings);
    }
}
