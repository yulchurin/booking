<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use App\Repositories\UserRepository;
use Symfony\Component\HttpFoundation\Response;
use App\Services\Telegram\TelegramDataValidate;

class WhetherFromTelegram
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->isLocal() === true) {
            $user = User::query()->find(1);
            $request->setUserResolver(fn() => $user);

            return $next($request);
        }

        $telegramHeader = $request->header('Authorization');

        if (is_string($telegramHeader) === true && TelegramDataValidate::isSafe($telegramHeader) === true) {
            $tgUser = TelegramDataValidate::getUser($telegramHeader);
            $user = (new UserRepository)->getTgUser($tgUser);
            $request->setUserResolver(fn() => $user);
        }

        return $next($request);
    }
}
