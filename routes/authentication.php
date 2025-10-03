<?php

use Illuminate\Support\Facades\Route;
use App\Http\Actions\Authentication\Login;
use App\Http\Actions\Authentication\Logout;
use App\Http\Actions\Authentication\Register;
use App\Http\Actions\Authentication\UpdateUserData;
use App\Http\Actions\Authentication\LoginByTelegram;

Route::group([
    'as' => 'auth.',
    'prefix' => 'auth',
], function () {
    Route::post('/tg', LoginByTelegram::class)->name('tg');
    Route::post('/login', Login::class)->name('login');
    Route::post('/register', Register::class)->name('register');
    Route::post('/logout', Logout::class)->name('logout');

    Route::post('/user', UpdateUserData::class)->name('update');
});
