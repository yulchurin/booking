<?php

namespace App\Http\Actions\DaData;

use App\Services\DaData\GetBy;
use Illuminate\Support\Collection;
use App\Http\Requests\Client\NearbyRequest;

class SearchByLocation
{
    public function __invoke(NearbyRequest $request): Collection
    {
        return GetBy::location($request->validated('latitude'), $request->validated('longitude'));
    }
}
