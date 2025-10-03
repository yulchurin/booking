<?php

namespace App\Http\Actions\Vendor;

use App\Models\Service;
use App\Http\Resources\ServiceResource;
use App\Repositories\ServiceRepository;
use App\Exceptions\UnauthenticatedException;
use App\Http\Requests\Vendor\ServiceRequest;

final class UpdateService
{
    public function __invoke(ServiceRequest $request, Service $service): ServiceResource
    {
        if ($service->user_id !== $request->user()->id) {
            throw new UnauthenticatedException;
        }

        $repo = new ServiceRepository($service);
        $service = $repo->saveByData($request->toData());

        return ServiceResource::make($service);
    }
}
