<?php

namespace App\Http\Actions\DaData;

use Illuminate\Http\Request;
use App\Services\DaData\GetBy;
use Illuminate\Support\Collection;

class SearchByAddress
{
    public function __invoke(Request $request): Collection
    {
        return GetBy::suggest($request->input('search'));
    }
}
