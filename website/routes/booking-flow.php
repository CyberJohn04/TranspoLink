<?php
use App\Http\Controllers\XenditCheckoutController;
use App\Http\Controllers\BookingFlowController;
use Illuminate\Support\Facades\Route;

Route::get('/schedules', [
    BookingFlowController::class,
    'schedules',
])->name('schedules');

Route::middleware(['auth', 'active', 'role:passenger'])
    ->group(function () {
        Route::get('/trips/{trip}/checkout', [
            BookingFlowController::class,
            'checkout',
        ])->whereNumber('trip');
        Route::post('/bookings/{id}/xendit/start', [
    XenditCheckoutController::class,
    'start',
])
    ->whereNumber('id')
    ->middleware('throttle:10,1');

Route::get('/bookings/{id}/xendit/status', [
    XenditCheckoutController::class,
    'status',
])
    ->whereNumber('id')
    ->middleware('throttle:20,1');

        Route::post('/trips/{trip}/passengers', [
            BookingFlowController::class,
            'details',
        ])->whereNumber('trip');

        Route::get('/trips/{trip}/seats', [
            BookingFlowController::class,
            'seats',
        ])->whereNumber('trip');

        Route::post('/trips/{trip}/book', [
            BookingFlowController::class,
            'reserve',
        ])
            ->whereNumber('trip')
            ->middleware('throttle:20,1');

        // New screen between seat selection and QR payment.
        Route::get('/bookings/{id}/confirm', [
            BookingFlowController::class,
            'confirmationPage',
        ])->whereNumber('id');

        Route::post('/bookings/{id}/confirm', [
            BookingFlowController::class,
            'confirmBooking',
        ])
            ->whereNumber('id')
            ->middleware('throttle:20,1');

        Route::get('/bookings/{id}/payment', [
            BookingFlowController::class,
            'paymentPage',
        ])->whereNumber('id');

        Route::post('/bookings/{id}/payment', [
            BookingFlowController::class,
            'payment',
        ])
            ->whereNumber('id')
            ->middleware('throttle:20,1');
    });

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/bookings/{id}/passengers', [
        BookingFlowController::class,
        'manifest',
    ])->whereNumber('id');

    Route::get('/bookings/{id}/receipt', [
        BookingFlowController::class,
        'receipt',
    ])->whereNumber('id');
});