<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\BookingService as B;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class DriverBoardingController extends Controller
{
    private function authenticate(Request $request): void
    {
        $token = $request->bearerToken();

        abort_unless(
            $token && preg_match('/^[a-f0-9]{64}$/', $token),
            401,
            'Please sign in again.'
        );

        $record = DB::table('driver_app_tokens')
            ->where('token_hash', hash('sha256', $token))
            ->where('expires_at', '>', now())
            ->first();

        $user = $record
            ? User::find($record->user_id)
            : null;

        abort_unless(
            $user
                && $user->role === 'driver'
                && $user->status === 'active',
            401,
            'Please sign in again.'
        );

        Auth::setUser($user);

        $request->setUserResolver(fn () => $user);
    }

    private function resolve(Request $request): array
    {
        $request->validate([
            'trip_id' => 'required|integer|min:1',
            'qr_url' => 'required|string|max:2048',
        ]);

        $raw = (string) $request->input('qr_url');
        $parts = parse_url($raw);
        $base = parse_url(url('/'));

        abort_unless(
            is_array($parts)
                && !isset($parts['user'])
                && !isset($parts['pass'])
                && !isset($parts['fragment'])
                && strtolower($parts['scheme'] ?? '') === 'https'
                && strtolower($parts['host'] ?? '')
                    === strtolower($base['host'] ?? '')
                && ($parts['port'] ?? 443)
                    === ($base['port'] ?? 443)
                && preg_match(
                    '~^/boarding/([1-9][0-9]*)/([0-9]+)/([a-f0-9]{64})$~',
                    $parts['path'] ?? '',
                    $match
                ),
            422,
            'Scan an original SMTC booking pass.'
        );

        $signed = Request::create($raw, 'GET');

        abort_unless(
            URL::hasValidSignature($signed),
            422,
            'The booking QR is invalid or has changed.'
        );

        $id = (int) $match[1];
        $member = (int) $match[2];
        $fingerprint = $match[3];

        $bookingTrip = DB::table('bookings')
            ->where('id', $id)
            ->value('trip_id');

        abort_unless(
            (int) $bookingTrip === (int) $request->input('trip_id'),
            403,
            'This passenger belongs to a different trip.'
        );

        return [$id, $member, $fingerprint];
    }

    private function inspect(Request $request, array $args): array
    {
        [$id, $index, $fingerprint] = $args;

        $booking = DB::table('bookings as b')
            ->join('trips as t', 't.id', '=', 'b.trip_id')
            ->join(
                'bus_routes as r',
                'r.id',
                '=',
                't.bus_route_id'
            )
            ->select(
                'b.*',
                't.driver_id',
                't.status as trip_status',
                't.scheduled_departure',
                't.scheduled_arrival',
                'r.origin',
                'r.destination'
            )
            ->where('b.id', $id)
            ->first();

        abort_unless(
            $booking,
            404,
            'Booking not found.'
        );

        abort_unless(
            (int) $booking->driver_id
                === (int) $request->user()->id
                && (int) $booking->trip_id
                    === (int) $request->input('trip_id'),
            403,
            'This passenger is not on your selected assigned trip.'
        );

        $json = DB::table('booking_manifests')
            ->where('booking_id', $id)
            ->value('passengers_json');

        $members = json_decode($json ?? '[]', true);

        abort_unless(
            is_array($members) && array_is_list($members),
            422,
            'Passenger manifest needs SMTC review.'
        );

        $person = $members[$index] ?? null;

        abort_unless(
            is_array($person),
            422,
            'Passenger record not found.'
        );

        // Must match the fingerprint used by BookingPassController.
        $expected = hash(
            'sha256',
            json_encode(
                [
                    (int) $booking->id,
                    (int) $booking->trip_id,
                    $index,
                    (string) ($person['name'] ?? ''),
                    (int) ($person['seat'] ?? 0),
                    (string) ($person['fare_type'] ?? ''),
                    (string) ($person['fare'] ?? ''),
                ],
                JSON_THROW_ON_ERROR
            )
        );

        abort_unless(
            hash_equals($expected, $fingerprint),
            403,
            'This pass no longer matches the passenger record.'
        );

        $used = $booking->status === 'checked_in'
            || !empty($person['bp_checked_at']);

        $valid = $booking->payment_status === 'paid'
            && in_array(
                $booking->status,
                ['confirmed', 'checked_in'],
                true
            )
            && !BookingPassController::isDemo($booking)
            && in_array(
                $booking->trip_status,
                ['scheduled', 'active'],
                true
            )
            && !$used;

        $windowOpen = strtotime($booking->scheduled_departure)
                <= now()->addHours(2)->timestamp
            && strtotime($booking->scheduled_arrival)
                > now()->timestamp;

        return compact(
            'booking',
            'person',
            'members',
            'used',
            'valid',
            'windowOpen'
        );
    }

    private function payload(array $data): array
    {
        $booking = $data['booking'];
        $person = $data['person'];

        if ($data['used']) {
            $message = 'Already checked in';
        } elseif (!$data['valid']) {
            $message = 'Not valid for boarding';
        } elseif (!$data['windowOpen']) {
            $message = 'Outside the boarding window';
        } else {
            $message = 'Ready for passenger verification';
        }

        return [
            'name' => $person['name'] ?? 'Passenger',
            'seat' => $person['seat'] ?? '—',
            'fare_type' => ucfirst($person['fare_type'] ?? 'regular'),
            'fare' => (float) ($person['fare'] ?? 0),
            'reference' => $booking->reference,
            'origin' => $booking->origin,
            'destination' => $booking->destination,
            'departure' => $booking->scheduled_departure,

            'paid' => $booking->payment_status === 'paid'
                && !BookingPassController::isDemo($booking),

            'used' => (bool) $data['used'],

            'can_checkin' => $data['valid']
                && $data['windowOpen'],

            'message' => $message,
        ];
    }

    public function verify(Request $request)
    {
        $this->authenticate($request);

        $args = $this->resolve($request);

        $data = $this->inspect($request, $args);

        return response()
            ->json($this->payload($data))
            ->header('Cache-Control', 'private, no-store');
    }

    public function checkin(Request $request)
    {
        $this->authenticate($request);

        $args = $this->resolve($request);

        $request->validate([
            'identity_verified' => 'required|accepted',
        ]);

        B::change(
            $args[0],
            function () use ($request, $args) {
                // Read again after BookingService locks the trip.
                $data = $this->inspect($request, $args);

                abort_if(
                    $data['used'],
                    409,
                    'This passenger is already checked in. Refresh verification.'
                );

                abort_unless(
                    $data['valid'] && $data['windowOpen'],
                    422,
                    'Check-in is unavailable for this payment, trip, or boarding window.'
                );

                $members = $data['members'];

                $members[$args[1]]['bp_checked_at'] =
                    now()->format('Y-m-d H:i:s');

                $members[$args[1]]['bp_checked_by'] =
                    (int) $request->user()->id;

                DB::table('booking_manifests')
                    ->where('booking_id', $args[0])
                    ->update([
                        'passengers_json' => json_encode(
                            $members,
                            JSON_THROW_ON_ERROR
                        ),
                        'updated_at' => now(),
                    ]);

                $allUsed = count($members)
                    === (int) $data['booking']->passengers;

                foreach ($members as $person) {
                    $allUsed = $allUsed
                        && is_array($person)
                        && !empty($person['bp_checked_at']);
                }

                if ($allUsed) {
                    DB::table('bookings')
                        ->where('id', $args[0])
                        ->update([
                            'status' => 'checked_in',
                            'updated_at' => now(),
                        ]);
                }

                B::audit(
                    'boarding.passenger_checked_in',
                    'booking:' . $args[0],
                    'Passenger index ' . $args[1]
                        . '; seat '
                        . ($members[$args[1]]['seat'] ?? '')
                );
            }
        );

        $data = $this->inspect($request, $args);

        return response()
            ->json($this->payload($data))
            ->header('Cache-Control', 'private, no-store');
    }

    public function passengers(Request $request, int $id)
    {
        $this->authenticate($request);

        $trip = DB::table('trips')->find($id);

        abort_unless(
            $trip
                && (int) $trip->driver_id
                    === (int) $request->user()->id,
            403,
            'This trip is not assigned to you.'
        );

        $rows = DB::table('bookings as b')
            ->join(
                'booking_manifests as m',
                'm.booking_id',
                '=',
                'b.id'
            )
            ->where('b.trip_id', $id)
            ->where('b.payment_status', 'paid')
            ->whereIn('b.status', ['confirmed', 'checked_in'])
            ->select('b.*', 'm.passengers_json')
            ->get();

        $passengers = [];

        foreach ($rows as $booking) {
            if (BookingPassController::isDemo($booking)) {
                continue;
            }

            $members = json_decode(
                $booking->passengers_json ?? '[]',
                true
            );

            foreach (is_array($members) ? $members : [] as $person) {
                if (!is_array($person)) {
                    continue;
                }

                $passengers[] = [
                    'name' => $person['name'] ?? 'Passenger',
                    'seat' => $person['seat'] ?? '—',

                    'used' => $booking->status === 'checked_in'
                        || !empty($person['bp_checked_at']),
                ];
            }
        }

        return response()->json([
            'passengers' => $passengers,
            'total' => count($passengers),

            'checked_in' => count(
                array_filter(
                    $passengers,
                    fn ($person) => $person['used']
                )
            ),
        ])->header('Cache-Control', 'private, no-store');
    }
}