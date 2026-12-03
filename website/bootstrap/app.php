<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up'
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->appendToGroup(
            'web',
            App\Http\Middleware\ActiveUser::class
        );

        $middleware->alias([
            'active' => App\Http\Middleware\ActiveUser::class,
            'role' => App\Http\Middleware\Role::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
    })
    ->create();

$app->booting(function () {
    /*
     * Magkahiwalay ang counters ng bawat endpoint.
     * Sa Android API, bawat bearer token ang GPS counter.
     * Token authentication remains in DriverAppController.
     */
    $identity = static function (Request $request): string {
        $token = $request->bearerToken();

        if ($token && preg_match('/^[a-f0-9]{64}$/', $token)) {
            return 'token:' . hash('sha256', $token);
        }

        if ($request->user()) {
            return 'user:' . $request->user()->getAuthIdentifier();
        }

        return 'ip:' . $request->ip();
    };

    foreach (['tl-web-login', 'tl-api-login'] as $name) {
        RateLimiter::for($name, static function (Request $request) {
            $email = strtolower(
                trim((string) $request->input('email', ''))
            );

            return [
                Limit::perMinute(10)->by(
                    'account:' . hash(
                        'sha256',
                        $email . '|' . $request->ip()
                    )
                ),

                Limit::perMinute(120)->by(
                    'network:' . $request->ip()
                ),
            ];
        });
    }

    $limits = [
        'tl-register' => 6,
        'tl-book' => 20,
        'tl-web-gps' => 90,
        'tl-api-gps' => 90,
        'tl-api-trips' => 60,
        'tl-api-trip' => 60,
        'tl-api-action' => 20,
        'tl-api-logout' => 10,
    ];

    foreach ($limits as $name => $maximum) {
        RateLimiter::for(
            $name,
            static fn (Request $request) =>
                Limit::perMinute($maximum)
                    ->by($identity($request))
        );
    }

    /*
     * Allow multiple passengers on the same public Wi-Fi.
     * This allowance does not guarantee hosting capacity.
     */
    RateLimiter::for(
        'tl-locations',
        static fn (Request $request) =>
            Limit::perMinute(1200)->by($request->ip())
    );
});

return $app;