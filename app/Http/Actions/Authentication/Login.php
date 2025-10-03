<?php

namespace App\Http\Actions\Authentication;

use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Exceptions\UnauthenticatedException;
use App\Http\Requests\Authentication\LoginRequest;

class Login
{
    public function __invoke(LoginRequest $request): UserResource
    {
        $login = $request->toData();

        $user = User::query()->where('email', $login->email)->firstOrFail();

        if (Hash::check($login->password, $user->password) === false) {
            throw new UnauthenticatedException;
        }

        Auth::login($user);

        $request->session()->regenerate();

        return UserResource::make($user);
    }
}
