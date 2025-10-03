<?php

namespace App\Http\Actions\Options;

use App\Models\Service;
use App\Http\Resources\ServiceResource;
use App\Http\Requests\Client\ByCityRequest;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetServicesByCity
{
    public function __invoke(ByCityRequest $request): AnonymousResourceCollection
    {
        $services = Service::query()
            ->select()
            ->with([
                'user',
                'serviceCategory',
                'city',
            ])
            ->where('city_id', $request->validated('city'))
            ->paginate();

        return ServiceResource::collection($services);
    }
}
