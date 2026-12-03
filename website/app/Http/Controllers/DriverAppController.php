<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DriverAppController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $email = strtolower(trim($data['email']));

        $user = DB::table('users')->where('email', $email)->first();

        if (
            !$user ||
            $user->role !== 'driver' ||
            $user->status !== 'active' ||
            !Hash::check($data['password'], $user->password)
        ) {
            return response()->json([
                'message' => 'Invalid driver credentials or inactive account.',
            ], 401);
        }

        // Isang active Android login muna bawat driver.
        $plainToken = bin2hex(random_bytes(32));
        $expiresAt = now()->addDays(30);

        DB::transaction(function () use ($user, $plainToken, $expiresAt) {
            DB::table('driver_app_tokens')
                ->where('user_id', $user->id)
                ->delete();

            DB::table('driver_app_tokens')->insert([
                'user_id' => $user->id,
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => $expiresAt,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return response()->json([
            'token' => $plainToken,
            'expires_at' => $expiresAt->toIso8601String(),
            'driver' => [
                'id' => $user->id,
                'name' => $user->name,
            ],
        ])->header('Cache-Control', 'no-store');
    }
    /**
 * Assigned scheduled/active trips for the signed-in driver.
 */
public function assignedTrips(Request $request)
{
    $driver = $this->driverFromToken($request);

    if (!$driver) {
        return $this->unauthorized();
    }

    $data = $request->validate([
        'month' => 'nullable|date_format:Y-m',
    ]);

    $month = $data['month'] ?? null;

    $start = $month
        ? Carbon::createFromFormat(
            '!Y-m',
            $month,
            config('app.timezone')
        )->startOfMonth()
        : null;

    $end = $start ? $start->copy()->addMonth() : null;

    $query = DB::table('trips as t')
        ->join('vehicles as v', 'v.id', '=', 't.vehicle_id')
        ->join('bus_routes as r', 'r.id', '=', 't.bus_route_id')
        ->where('t.driver_id', $driver->id)
        ->where('t.is_published', true)
        ->where(function ($query) use ($start, $end) {
            // Laging kasama ang active trip kahit ibang buwan ang tinitingnan.
            $query->where('t.status', 'active')
                ->orWhere(function ($scheduled) use ($start, $end) {
                    $scheduled->where('t.status', 'scheduled');

                    if ($start) {
                        $scheduled
                            ->where('t.scheduled_departure', '>=', $start)
                            ->where('t.scheduled_departure', '<', $end);
                    } else {
                        $scheduled->whereDate(
                            't.scheduled_departure',
                            '>=',
                            now()->toDateString()
                        );
                    }
                });
        })
        ->orderByRaw(
            "CASE WHEN t.status = 'active' THEN 0 ELSE 1 END"
        )
        ->orderBy('t.scheduled_departure');

    // Para compatible pa rin sa lumang APK.
    if (!$month) {
        $query->limit(100);
    }

    $trips = $query->get([
        't.id',
        't.status',
        't.scheduled_departure',
        't.actual_start',
        'v.unit_number',
        'r.origin',
        'r.destination',
    ]);

    return response()->json([
        'driver' => [
            'id' => $driver->id,
            'name' => $driver->name,
        ],
        'server_time' => now()->toIso8601String(),
        'calendar_month' => $month,
        'trips' => $trips,
    ])->header('Cache-Control', 'no-store');
}

/**
 * Use the SAME trip-action rules as the website.
 * Authentication comes from the existing hashed bearer token.
 */
public function tripAction(Request $request, int $id)
{
    $driver = $this->driverFromToken($request);

    if (!$driver) {
        return $this->unauthorized();
    }

    $data = $request->validate([
        'action' => 'required|in:start,end',
    ]);

    $user = User::find($driver->id);

    if (!$user || $user->role !== 'driver' || $user->status !== 'active') {
        return $this->unauthorized();
    }

    /*
     * Request-local authentication only.
     * No website login session is created.
     *
     * PortalController and BookingService::audit() use the
     * authenticated user, so both receive this verified driver.
     */
    Auth::setUser($user);
    $request->setUserResolver(fn () => $user);

    return DB::transaction(function () use ($request, $id, $data, $user) {
        $preview = DB::table('trips')->where('id', $id)->first();

        abort_unless($preview, 404);
        abort_unless(
            (int) $preview->driver_id === (int) $user->id,
            403
        );

        // Match the website's lock order: vehicle, then trip.
        DB::table('vehicles')
            ->where('id', $preview->vehicle_id)
            ->lockForUpdate()
            ->first();

        $trip = DB::table('trips')
            ->where('id', $id)
            ->lockForUpdate()
            ->first();

        abort_unless($trip, 404);
        abort_unless(
            (int) $trip->driver_id === (int) $user->id,
            403
        );

        /*
         * Safe retry:
         * a repeated Start must not erase existing GPS coordinates;
         * a repeated End must not change the original end time.
         */
        $alreadyApplied =
            ($data['action'] === 'start' && $trip->status === 'active')
            || ($data['action'] === 'end' && $trip->status === 'completed');

        if (!$alreadyApplied) {
            app(PortalController::class)->tripAction($request, $id);
        }

        $updated = DB::table('trips')
            ->where('id', $id)
            ->first();

        return response()->json([
            'ok' => true,
            'trip' => [
                'id' => $updated->id,
                'status' => $updated->status,
                'scheduled_departure' => $updated->scheduled_departure,
                'actual_start' => $updated->actual_start,
                'actual_end' => $updated->actual_end,
            ],
        ])->header('Cache-Control', 'no-store');
    }, 3);
}

    public function activeTrip(Request $request)
    {
        $driver = $this->driverFromToken($request);

        if (!$driver) {
            return $this->unauthorized();
        }

        $trip = DB::table('trips as t')
            ->join('vehicles as v', 'v.id', '=', 't.vehicle_id')
            ->where('t.driver_id', $driver->id)
            ->where('t.status', 'active')
            ->where('t.is_published', true)
            ->select(
                't.id',
                't.scheduled_departure',
                'v.unit_number'
            )
            ->first();

        return response()->json([
            'trip' => $trip,
        ])->header('Cache-Control', 'no-store');
    }

    public function gps(Request $request, int $id)
    {
        $driver = $this->driverFromToken($request);

        if (!$driver) {
            return $this->unauthorized();
        }

        $data = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'required|numeric|min:0|max:200',
            'fix_time_ms' => 'required|integer|min:1',
        ]);

        // Tumatanggap lang tayo ng bagong location fix.
        $ageMillis = now()->getTimestampMs() - (int) $data['fix_time_ms'];

        if ($ageMillis < -10000 || $ageMillis > 60000) {
            return response()->json([
                'message' => 'GPS fix is too old or device time is incorrect.',
            ], 422);
        }

        $fixTime = Carbon::createFromTimestampMs(
            (int) $data['fix_time_ms']
        )->setTimezone(config('app.timezone'));

        return DB::transaction(function () use ($driver, $id, $data, $fixTime) {
            $trip = DB::table('trips')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (
                !$trip ||
                (int) $trip->driver_id !== (int) $driver->id ||
                $trip->status !== 'active' ||
                !$trip->is_published
            ) {
                return response()->json([
                    'message' => 'No active assigned trip for this request.',
                ], 403);
            }

            if (
                $trip->location_updated_at &&
                Carbon::parse($trip->location_updated_at)
                    ->greaterThan($fixTime)
            ) {
                return response()->json([
                    'message' => 'A newer location is already recorded.',
                ], 409);
            }

            DB::table('trips')->where('id', $id)->update([
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'accuracy' => $data['accuracy'],
                'location_updated_at' => $fixTime,
                'updated_at' => now(),
            ]);

            return response()->json([
                'ok' => true,
                'trip_id' => $id,
                'updated_at' => $fixTime->toIso8601String(),
            ])->header('Cache-Control', 'no-store');
        });
    }

    public function logout(Request $request)
    {
        $token = $request->bearerToken();

        if ($token) {
            DB::table('driver_app_tokens')
                ->where('token_hash', hash('sha256', $token))
                ->delete();
        }

        return response()->json(['ok' => true])
            ->header('Cache-Control', 'no-store');
    }

    private function driverFromToken(Request $request): ?object
    {
        $token = $request->bearerToken();

        if (
            !$token ||
            !preg_match('/^[a-f0-9]{64}$/', $token)
        ) {
            return null;
        }

        return DB::table('driver_app_tokens as dat')
            ->join('users as u', 'u.id', '=', 'dat.user_id')
            ->where('dat.token_hash', hash('sha256', $token))
            ->where('dat.expires_at', '>', now())
            ->where('u.role', 'driver')
            ->where('u.status', 'active')
            ->select('u.id', 'u.name')
            ->first();
    }

    private function unauthorized()
    {
        return response()->json([
            'message' => 'Driver login required or token expired.',
        ], 401)->header('Cache-Control', 'no-store');
    }
}