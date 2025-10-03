<?php

use Illuminate\Support\Facades\Route;
use App\Http\Actions\Setup\GetUserData;
use App\Http\Middleware\Authentication;
use App\Http\Actions\Setup\GetUserSettings;

Route::group([
    'as' => 'setup.',
    'prefix' => 'setup',
    'middleware' => [
        Authentication::class,
    ],
], function () {
    Route::get('user', GetUserData::class)->name('user');
    Route::get('settings', GetUserSettings::class)->name('settings');
});
