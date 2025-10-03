<?php

namespace App\Http\Actions\Setup;

use Illuminate\Http\Request;
use App\Http\Resources\UserResource;

class GetUserData
{
    public function __invoke(Request $request): UserResource
    {
        return UserResource::make($request->user());
    }
}
