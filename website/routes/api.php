<?php

use App\Http\Controllers\DriverAppController;
use App\Http\Controllers\DriverBoardingController;
use Illuminate\Support\Facades\Route;

Route::prefix('driver')->group(function () {
    Route::post('/login', [DriverAppController::class, 'login'])
        ->middleware('throttle:tl-api-login');

    Route::get('/trips', [DriverAppController::class, 'assignedTrips'])
        ->middleware('throttle:tl-api-trips');

    Route::get('/trip', [DriverAppController::class, 'activeTrip'])
        ->middleware('throttle:tl-api-trip');

    Route::post(
        '/trips/{id}/action',
        [DriverAppController::class, 'tripAction']
    )
        ->whereNumber('id')
        ->middleware('throttle:tl-api-action');

    Route::post('/trips/{id}/gps', [DriverAppController::class, 'gps'])
        ->whereNumber('id')
        ->middleware('throttle:tl-api-gps');

    Route::post('/logout', [DriverAppController::class, 'logout'])
        ->middleware('throttle:tl-api-logout');
});

Route::prefix('driver')
    ->middleware('throttle:60,1')
    ->group(function () {
        Route::get(
            '/trips/{id}/passengers',
            [DriverBoardingController::class, 'passengers']
        )->whereNumber('id');

        Route::post(
            '/boarding/verify',
            [DriverBoardingController::class, 'verify']
        );

        Route::post(
            '/boarding/checkin',
            [DriverBoardingController::class, 'checkin']
        );
    });