<?php

namespace App\Http\Actions\Telegram;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\Telegram\TelegramWebhooks;
use App\Exceptions\UnauthenticatedException;

class WebhookAction
{
    public function __invoke(Request $request): JsonResponse
    {
        $secret = $request->header('X-Telegram-Bot-Api-Secret-Token');

        if ($secret !== config('telegram.secret')) {
            throw new UnauthenticatedException;
        }

        $service = new TelegramWebhooks($request);
        $service->handle();

        return ok();
    }
}
