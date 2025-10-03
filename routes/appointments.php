<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Authentication;
use App\Http\Actions\Vendor\GetAppointmentsList;
use App\Http\Actions\Vendor\ChangeStatusAsVendor;
use App\Http\Actions\Passwordless\ConfirmAppointment;
use App\Http\Actions\Passwordless\DeclineAppointment;

Route::group([
    'as' => 'appointments.',
    'prefix' => 'appointments',
    'middleware' => [
        Authentication::class,
    ],
], function () {
    Route::get('/', GetAppointmentsList::class)->name('list');
    Route::put('/status/{appointment}', ChangeStatusAsVendor::class)->name('change-status');
});

Route::group([
    'as' => 'appointments.passwordless',
    'prefix' => 'ap',
], function () {
    Route::get('/decline/{appointmentId}', DeclineAppointment::class)->name('decline');
    Route::get('/confirm/{appointmentId}', ConfirmAppointment::class)->name('confirm');
});
