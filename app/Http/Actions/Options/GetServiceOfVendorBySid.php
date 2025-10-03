<?php

namespace App\Http\Actions\Options;

use App\Models\Service;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetServiceOfVendorBySid
{
    public function __invoke(int $id): AnonymousResourceCollection
    {
        $service = Service::query()->findOrFail($id);

        return (new GetServicesOfVendor)($service->user_id);
    }
}
