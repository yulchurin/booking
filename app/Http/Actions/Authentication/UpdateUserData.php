<?php

namespace App\Http\Actions\Authentication;

use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\Authentication\UpdateUserDataRequest;

class UpdateUserData
{
    public function __invoke(UpdateUserDataRequest $request): UserResource
    {
        /** @var User $user */
        $user = $request->user();
        $data = array_filter($request->toData()->toArray(), fn($value) => ! empty($value));
        $user->fill($data)->save();

        return UserResource::make($user);
    }
}
