<?php

use Illuminate\Support\Facades\Route;
use App\Http\Actions\Vendor\CreateService;
use App\Http\Actions\Vendor\DeleteService;
use App\Http\Actions\Vendor\UpdateService;
use App\Http\Actions\Vendor\GetServiceList;

Route::group([
    'as' => 'vendor.',
    'prefix' => 'vendor',
    'middleware' => [
        \App\Http\Middleware\Authentication::class,
    ],
], function () {
    Route::get('/services', GetServiceList::class)->name('services');
    Route::post('/service', CreateService::class)->name('create.service');
    Route::put('/service/{service}', UpdateService::class)->name('update.service');
    Route::delete('/services/{service}', DeleteService::class)->name('services.delete');
});
