<?php

namespace App\Http\Actions\Vendor;

use Illuminate\Http\Request;
use App\Http\Resources\ServiceResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetServiceList
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $services = $request
            ->user()
            ->services()
            ->with([
                'serviceCategory',
                'city',
            ])
            ->paginate();

        return ServiceResource::collection($services);
    }
}
