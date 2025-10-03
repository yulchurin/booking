<?php

use Illuminate\Support\Facades\Route;
use App\Http\Actions\Schedule\ScheduleList;
use App\Http\Actions\Schedule\ShowSchedule;
use App\Http\Actions\Schedule\CreateSchedule;
use App\Http\Actions\Schedule\DeleteSchedule;
use App\Http\Actions\Schedule\UpdateSchedule;
use App\Http\Actions\Vendor\AddScheduleException;

Route::group([
    'as' => 'schedule.',
    'prefix' => 'schedule',
    'middleware' => [
        \App\Http\Middleware\Authentication::class,
    ],
], function () {
    Route::get('/', ScheduleList::class)->name('list');
    Route::post('/', CreateSchedule::class)->name('create');
    Route::get('{schedule}', ShowSchedule::class)->name('read');
    Route::put('{schedule}', UpdateSchedule::class)->name('update');
    Route::patch('{schedule}', AddScheduleException::class)->name('exception');
    Route::delete('{schedule}/{affect}', DeleteSchedule::class)->name('delete');
});
