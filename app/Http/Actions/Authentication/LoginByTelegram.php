<?php

namespace App\Http\Actions\Authentication;

use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\UnauthorizedException;
use App\Services\Telegram\DTO\TelegramUserData;
use App\Services\Telegram\TelegramDataValidate;

class LoginByTelegram
{
    public function __invoke(Request $request): UserResource
    {
        $all = $request->all();

        if (TelegramDataValidate::isSafeArray($all) === false) {
            throw new UnauthorizedException;
        }

        $telegramUserData = TelegramUserData::from($all);
        $repo = new UserRepository;

        $user = $repo->getTgUser($telegramUserData);

        Auth::login($user);

        $request->session()->regenerate();

        return UserResource::make($user);
    }
}
