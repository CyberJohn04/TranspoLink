<?php

require_once app_path('Support/icons.php');

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController as A;
use App\Http\Controllers\PortalController as P;

Route::get('/', [P::class, 'page'])
    ->defaults('page', 'overview')
    ->name('home');

Route::get('/schedules', [P::class, 'schedules'])
    ->name('schedules');

Route::get('/trips/{trip}/checkout', [P::class, 'checkout'])
    ->whereNumber('trip')
    ->middleware(['auth', 'active', 'role:passenger']);

Route::get('/advisories', [P::class, 'page'])
    ->defaults('page', 'advisories');

Route::get('/tracking', [P::class, 'page'])
    ->defaults('page', 'tracking');

Route::get('/locations', [P::class, 'locations'])
    ->middleware('throttle:tl-locations');

Route::middleware('guest')->group(function () {
    Route::get('/login', [A::class, 'form'])
        ->name('login');

    Route::get('/register', [A::class, 'form']);

    Route::post('/login', [A::class, 'login'])
        ->middleware('throttle:tl-web-login');

    Route::post('/register', [A::class, 'register'])
        ->middleware('throttle:tl-register');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [A::class, 'logout']);

    Route::get('/dashboard', [P::class, 'page'])
        ->defaults('page', 'overview');

    Route::get('/portal/{page}', [P::class, 'page']);

    Route::post('/profile', [P::class, 'profile']);

    Route::get('/bookings/{id}', [P::class, 'booking'])
        ->whereNumber('id');

    Route::post('/bookings/{id}/cancel', [P::class, 'cancel'])
        ->whereNumber('id')
        ->middleware('role:passenger,admin');

    Route::middleware('role:passenger')->group(function () {
        Route::post('/trips/{trip}/book', [P::class, 'book'])
            ->whereNumber('trip')
            ->middleware('throttle:tl-book');
    });

    Route::middleware('role:admin')
        ->prefix('admin')
        ->group(function () {
            Route::post('/vehicles', [P::class, 'vehicle']);
            Route::post('/drivers', [P::class, 'driver']);

            Route::post('/accounts/{id}', [P::class, 'account'])
                ->whereNumber('id');

            Route::post('/trips', [P::class, 'trip']);

            Route::post('/trips/{id}/cancel', [P::class, 'cancelTrip'])
                ->whereNumber('id');

            Route::post(
                '/bookings/{id}/review',
                [P::class, 'review']
            )->whereNumber('id');

            Route::post('/advisories', [P::class, 'advisory']);

            Route::post(
                '/advisories/{id}/hide',
                [P::class, 'hideAdvisory']
            )->whereNumber('id');

            Route::get('/reports.csv', [P::class, 'csv']);
        });

    Route::middleware('role:driver')
        ->prefix('driver')
        ->group(function () {
            Route::post(
                '/trips/{id}/action',
                [P::class, 'tripAction']
            )->whereNumber('id');

            Route::post('/trips/{id}/gps', [P::class, 'gps'])
                ->whereNumber('id')
                ->middleware('throttle:tl-web-gps');
        });
});

require __DIR__ . '/booking-flow.php';
// Admin booking management and payment review.
Route::middleware([
    'auth',
    'active',
    'role:admin',
])->group(function () {
    Route::get(
        '/admin/bookings',
        [
            \App\Http\Controllers\BookingReviewController::class,
            'index',
        ]
    );

    Route::get(
        '/admin/bookings/review-count',
        [
            \App\Http\Controllers\BookingReviewController::class,
            'notifications',
        ]
    )->middleware('throttle:30,1');

    Route::get(
        '/admin/bookings/{id}',
        [
            \App\Http\Controllers\BookingReviewController::class,
            'show',
        ]
    )->whereNumber('id');

    Route::post(
        '/admin/bookings/{id}/decision',
        [
            \App\Http\Controllers\BookingReviewController::class,
            'decision',
        ]
    )->whereNumber('id');
});

// Private receipt image preview.
Route::get(
    '/bookings/{id}/proof',
    [
        \App\Http\Controllers\BookingReviewController::class,
        'proof',
    ]
)
    ->whereNumber('id')
    ->middleware(['auth', 'active']);
    // Passenger Booking Pass.
Route::get(
    '/bookings/{id}/pass',
    [
        \App\Http\Controllers\BookingPassController::class,
        'pass',
    ]
)
    ->whereNumber('id')
    ->middleware([
        'auth',
        'active',
        'role:passenger',
    ]);

// Signed boarding verification for authorized staff.
Route::middleware([
    'auth',
    'active',
    'role:admin,driver',
    'signed',
])->group(function () {
    Route::get(
        '/boarding/{id}/{member}/{fingerprint}',
        [
            \App\Http\Controllers\BookingPassController::class,
            'verify',
        ]
    )
        ->whereNumber('id')
        ->whereNumber('member')
        ->name('boarding.verify');

    Route::post(
        '/boarding/{id}/{member}/{fingerprint}',
        [
            \App\Http\Controllers\BookingPassController::class,
            'checkin',
        ]
    )
        ->whereNumber('id')
        ->whereNumber('member')
        ->middleware('throttle:30,1');
});