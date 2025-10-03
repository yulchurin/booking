<?php

use Illuminate\Support\Facades\Route;
use App\Http\Actions\DaData\SearchByAddress;
use App\Http\Actions\DaData\SearchByLocation;

/*
 *  https://github.com/hflabs/dadata-php
 */
Route::group([
    'as' => 'da.',
    'prefix' => 'da',
    'middleware' => [
        \App\Http\Middleware\Authentication::class,
    ],
], function () {
    Route::post('/location', SearchByLocation::class)->name('location');
    Route::post('/address', SearchByAddress::class)->name('address');
});
