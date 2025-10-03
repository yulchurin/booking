<?php

namespace App\Notifications\Traits;

use Illuminate\Queue\Middleware\RateLimited;

trait TelegramLimiterTrait
{
    public function middleware(): array
    {
        return [
            (new RateLimited('telegram-notifications'))->dontRelease(),
        ];
    }
}
