<?php

namespace App\Http\Actions\Options;

use App\Models\Service;
use App\Http\Resources\ServiceResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetServicesOfVendor
{
    public function __invoke(int $id): AnonymousResourceCollection
    {
        $services = Service::query()
            ->select()
            ->with([
                'user',
                'serviceCategory',
                'city',
            ])
            ->where('user_id', $id)
            ->paginate();

        return ServiceResource::collection($services);
    }
}
