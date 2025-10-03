<?php

namespace App\Http\Actions\Telegram;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GenerateLink
{
    public function __invoke(Request $request): JsonResponse
    {
        $bot = config('telegram.name');

        /** @var User $user */
        $user = $request->user();

        $link = "https://t.me/{$bot}?start={$user->link}";

        return ok(compact('link'));
    }
}
