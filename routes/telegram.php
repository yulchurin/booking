<?php

// https://api.bookingmates.ru/telegram/webhooks

use Illuminate\Support\Facades\Route;
use App\Http\Actions\Telegram\WebhookAction;

Route::group([
    'as' => 'telegram.',
    'prefix' => 'telegram',
], function () {
    Route::any('/webhooks', WebhookAction::class)->name('webhook');
});
