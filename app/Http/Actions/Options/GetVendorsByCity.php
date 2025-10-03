<?php

namespace App\Http\Actions\Options;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetVendorsByCity
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $vendors = User::query()
            ->select()
            ->with([
                'services' => function ($query) use ($request) {
                    $query
                        ->where('city_id', $request->input('city'))
                        ->with('serviceCategory');
                },
            ])
            ->whereHas('schedules', function ($query) {
                $query
                    ->whereDate('start_date', '<=', now())
                    ->whereDate('end_date', '>=', now());
            })
            ->whereHas('services', function ($query) use ($request) {
                $query->where('city_id', $request->input('city'));
            })
            ->paginate();

        return UserResource::collection($vendors);
    }
}
