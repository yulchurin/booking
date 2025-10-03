<?php

namespace App\Http\Actions\Options;

use App\Models\Service;
use App\Http\Resources\ServiceResource;
use App\Http\Requests\Client\NearbyRequest;
use Clickbar\Magellan\Data\Geometries\Point;
use Clickbar\Magellan\Database\PostgisFunctions\ST;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetServicesNearby
{
    public function __invoke(NearbyRequest $request): AnonymousResourceCollection
    {
        $currentPosition = Point::makeGeodetic(
            $request->validated('latitude'),
            $request->validated('longitude')
        );

        $services = Service::query()
            ->select()
            ->with([
                'user',
                'serviceCategory',
                'city',
            ])
            ->addSelect(ST::distanceSphere($currentPosition, 'location')->as('distance'))
            ->where(ST::distanceSphere($currentPosition, 'location'), '<=', 10000)
            ->paginate();

        return ServiceResource::collection($services);
    }
}
