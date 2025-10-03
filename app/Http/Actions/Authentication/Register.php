<?php

namespace App\Http\Actions\Authentication;

use App\Http\Resources\UserResource;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Authentication\RegisterRequest;

class Register
{
    public function __invoke(RegisterRequest $request): UserResource
    {
        $new = $request->toData();
        $repo = new UserRepository;
        $user = $repo->makeUserByEmail($new->email, $new->password);
        Auth::login($user);
        $request->session()->regenerate();

        return UserResource::make($user);
    }
}
