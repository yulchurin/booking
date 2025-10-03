<?php

namespace App\Http\Actions\Options;

use App\Models\City;
use Illuminate\Http\Request;
use App\Http\Resources\CityResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetCitySearch
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $cities = City::query()
            ->where('name', 'ilike', "%{$request->input('s')}%")
            ->orderBy('rank')
            ->take(20)
            ->get();

        return CityResource::collection($cities);
    }
}
