<?php

namespace App\Http\Actions\Options;

use App\Models\User;
use App\Http\Resources\ServiceResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetServicesOfVendorByLink
{
    public function __invoke(User $vendor): AnonymousResourceCollection
    {
        $services = $vendor
            ->services()
            ->select()
            ->with([
                'user',
                'serviceCategory',
                'city',
            ])
            ->paginate();

        return ServiceResource::collection($services);
    }
}
