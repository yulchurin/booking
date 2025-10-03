<?php

namespace App\Http\Actions\Options;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use Clickbar\Magellan\Data\Geometries\Point;
use Clickbar\Magellan\Database\PostgisFunctions\ST;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetVendorsNearby
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $currentPosition = Point::makeGeodetic($request->input('latitude'), $request->input('longitude'));

        $request->merge([
            'position' => $currentPosition,
        ]);

        $vendors = User::query()
            ->select()
            ->with(['services' => function ($query) use ($currentPosition) {
                $query
                    ->with('serviceCategory')
                    ->select()
                    ->addSelect(ST::distanceSphere($currentPosition, 'location')->as('distance'))
                    ->where(ST::distanceSphere($currentPosition, 'location'), '<=', 10000);
            }])
            ->whereHas('schedules', function ($query) {
                $query
                    ->whereDate('start_date', '<=', now())
                    ->whereDate('end_date', '>=', now());
            })
            ->whereHas('services', function ($query) use ($currentPosition) {
                $query
                    ->select()
                    ->where(ST::distanceSphere($currentPosition, 'location'), '<=', 10000);
            })
            ->paginate();

        return UserResource::collection($vendors);
    }
}
