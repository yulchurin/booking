<?php

use App\Http\Actions\Telegram\Test;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Authentication;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServiceController;

Route::get('/', function () {
    return ok([
        'status' => 'ok',
        'timestamp' => now()->timestamp,
        'server-time' => now()->format('Y-m-d H:i:s'),
        'ip' => request()->ip(),
        'xri' => request()->header('X-Real-IP'),
        'xff' => request()->header('X-Forwarded-For'),
        'xrp' => request()->header('X-Forwarded-Proto'),
    ]);
})->name('check');

Route::post('/t', Test::class)->name('test');

Route::group([
    'middleware' => [
        Authentication::class,
    ],
], function () {
    // ПОтом раскидаем по actions
    Route::get('/users', [UserController::class, 'userList']);
    Route::get('/user', [UserController::class, 'index']);
    Route::get('/user/{user}', [UserController::class, 'user']);
    Route::post('/user/setCity', [UserController::class, 'setCity']);
    Route::get('/service/search', [ServiceController::class, 'search']);
    Route::resource('/service', ServiceController::class);
});
