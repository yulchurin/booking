<?php

use Illuminate\Support\Facades\Route;
use App\Http\Actions\Client\GetBooking;
use App\Http\Middleware\Authentication;
use App\Http\Actions\Client\BookingList;
use App\Http\Actions\Client\CancelBooking;
use App\Http\Actions\Client\UpdateBooking;
use App\Http\Actions\Client\GetUserSchedule;
use App\Http\Middleware\WhetherFromTelegram;
use App\Http\Actions\Client\BookAnAppointment;
use App\Http\Actions\Client\ChangeBookingComment;

Route::group([
    'as' => 'booking.',
    'prefix' => 'booking',
    'middleware' => [WhetherFromTelegram::class],
], function () {
    Route::post('/', BookAnAppointment::class)->name('create');
    Route::get('/schedule/{serviceId}', GetUserSchedule::class)->name('schedule');

    Route::group([
        'middleware' => [Authentication::class],
    ], function () {
        Route::get('/', BookingList::class)->name('list');
        Route::get('/{appointment}', GetBooking::class)->name('read');
        Route::put('/{appointment}', UpdateBooking::class)->name('update');
        Route::patch('/{appointment}', ChangeBookingComment::class)->name('comment');
        Route::delete('/{appointment}', CancelBooking::class)->name('delete');
    });
});
