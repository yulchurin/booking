<?php

namespace App\Http\Actions\Options;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Http\Resources\CityResource;
use Clickbar\Magellan\Data\Geometries\Point;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetCityOptions
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $near = str_starts_with(App::getLocale(), 'ru') ? 'Поблизости' : 'Nearby';

        $nearbyOption = new CityData(0, $near, '', Point::makeGeodetic(0, 0), '', '');
        $c = collect([$nearbyOption]);

        $cities = City::query()
            ->whereHas('services', function ($query) {
                $query->whereHas('user', function ($query) {
                    $query->whereHas('schedules', function ($query) {
                        $query
                            ->whereDate('start_date', '<=', now())
                            ->whereDate('end_date', '>=', now());
                    });
                });
            })
            ->orderBy('rank')
            ->take(20)
            ->get();

        return CityResource::collection($c->merge($cities));
    }
}
