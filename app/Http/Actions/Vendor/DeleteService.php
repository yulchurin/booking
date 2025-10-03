<?php

namespace App\Http\Actions\Vendor;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Exceptions\UnauthenticatedException;

class DeleteService
{
    public function __invoke(Service $service, Request $request): JsonResponse
    {
        if ($service->user_id !== $request->user()->id) {
            throw new UnauthenticatedException;
        }

        $service->delete();

        return response()->json(status: 201);
    }
}
