<?php

namespace App\Http\Actions\Telegram;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class Test
{
    public function __invoke(Request $request): JsonResponse
    {
        Log::debug($request->all());

        return ok();
    }
}
