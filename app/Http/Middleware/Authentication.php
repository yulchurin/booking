<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\UnauthenticatedException;
use Illuminate\Contracts\Auth\Authenticatable;
use Symfony\Component\HttpFoundation\Response;
use App\Services\Telegram\TelegramDataValidate;

final class Authentication
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->isLocal() === true) {
            $user = User::query()->find(1);
            $request->setUserResolver(fn() => $user);

            return $next($request);
        }

        $user = $this->tryCookies();

        if ($user === null) {
            $user = $this->tryTelegramHeaders($request);
        }

        if ($user === null) {
            throw new UnauthenticatedException;
        }

        $request->setUserResolver(fn() => $user);

        return $next($request);
    }

    protected function tryCookies(): ?Authenticatable
    {
        if (Auth::check() === true) {
            return Auth::user();
        }

        return null;
    }

    protected function tryTelegramHeaders(Request $request): ?Authenticatable
    {
        $telegramHeader = $request->header('Authorization');

        if (is_string($telegramHeader) === false) {
            return null;
        }

        if (TelegramDataValidate::isSafe($telegramHeader) === false) {
            throw new UnauthenticatedException('Telegram authentication failed');
        }

        return $this->getTelegramUser($telegramHeader);
    }

    protected function getTelegramUser(string $telegramHeader): User
    {
        $tgUser = TelegramDataValidate::getUser($telegramHeader);
        $repo = new UserRepository;

        return $repo->getTgUser($tgUser);
    }
}
