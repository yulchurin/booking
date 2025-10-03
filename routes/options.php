<?php

use Illuminate\Support\Facades\Route;
use App\Http\Actions\Options\GetCitySearch;
use App\Http\Actions\Options\GetCityOptions;
use App\Http\Actions\Options\GetVendorsByCity;
use App\Http\Actions\Options\GetVendorsNearby;
use App\Http\Actions\Options\GetServicesByCity;
use App\Http\Actions\Options\GetServicesNearby;
use App\Http\Actions\Options\GetCategoryOptions;
use App\Http\Actions\Options\GetServicesOfVendor;
use App\Http\Actions\Options\GetServiceOfVendorBySid;
use App\Http\Actions\Options\GetServicesOfVendorByLink;

Route::group([
    'as' => 'options.',
    'prefix' => 'options',
    'middleware' => [
        // \App\Http\Middleware\Authentication::class, todo: do not lock
    ],
], function () {
    Route::get('city', GetCityOptions::class)->name('city');
    Route::get('city/search', GetCitySearch::class)->name('city.search');
    Route::post('nearby', GetServicesNearby::class)->name('nearby');
    Route::post('services', GetServicesByCity::class)->name('services');
    Route::get('services/vendor/{id}', GetServicesOfVendor::class)->name('of.vendor');
    Route::get('services/vendor/sid/{id}', GetServiceOfVendorBySid::class)->name('sid.vendor');

    Route::post('vendors/nearby', GetVendorsNearby::class)->name('vendors.nearby');
    Route::post('vendors/city', GetVendorsByCity::class)->name('vendors.city');

    Route::get('link/{vendor:link}', GetServicesOfVendorByLink::class)->name('link');
    Route::get('category', GetCategoryOptions::class)->name('of.category');
});
