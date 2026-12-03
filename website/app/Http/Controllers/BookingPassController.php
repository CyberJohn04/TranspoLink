<?php

namespace App\Http\Controllers;

use App\Services\BookingService as B;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class BookingPassController extends Controller
{
    public static function isDemo(object $booking): bool
    {
        if (
            stripos(
                (string) ($booking->payment_method ?? ''),
                'test'
            ) !== false
        ) {
            return true;
        }

        if (empty($booking->xendit_session_id)) {
            return false;
        }

        $host = strtolower(
            (string) parse_url(
                $booking->xendit_checkout_url ?? '',
                PHP_URL_HOST
            )
        );

        return $host === ''
            || str_contains($host, 'staging')
            || str_contains($host, 'sandbox')
            || str_starts_with(
                (string) config('transpolink.xendit_secret_key'),
                'xnd_development_'
            );
    }

    public static function hasCheckedIn(int $id): bool
    {
        $booking = DB::table('bookings')->find($id);

        if ($booking && $booking->status === 'checked_in') {
            return true;
        }

        $members = json_decode(
            DB::table('booking_manifests')
                ->where('booking_id', $id)
                ->value('passengers_json') ?? '[]',
            true
        );

        foreach (is_array($members) ? $members : [] as $person) {
            if (
                is_array($person)
                && !empty($person['bp_checked_at'])
            ) {
                return true;
            }
        }

        return false;
    }

    private function booking(int $id): object
    {
        $booking = DB::table('bookings as b')
            ->join('users as u', 'u.id', '=', 'b.user_id')
            ->join('trips as t', 't.id', '=', 'b.trip_id')
            ->join('bus_routes as r', 'r.id', '=', 't.bus_route_id')
            ->select(
                'b.*',
                'u.name as account_name',
                'r.origin',
                'r.destination',
                't.scheduled_departure',
                't.scheduled_arrival',
                't.status as trip_status',
                't.driver_id'
            )
            ->where('b.id', $id)
            ->first();

        abort_unless($booking, 404);

        return $booking;
    }

    private function members(int $id): array
    {
        $json = DB::table('booking_manifests')
            ->where('booking_id', $id)
            ->value('passengers_json');

        $members = json_decode($json ?? '[]', true);

        return is_array($members) && array_is_list($members)
            ? $members
            : [];
    }

    private function fingerprint(
        object $booking,
        array $member,
        int $index
    ): string {
        return hash(
            'sha256',
            json_encode(
                [
                    (int) $booking->id,
                    (int) $booking->trip_id,
                    $index,
                    (string) ($member['name'] ?? ''),
                    (int) ($member['seat'] ?? 0),
                    (string) ($member['fare_type'] ?? ''),
                    (string) ($member['fare'] ?? ''),
                ],
                JSON_THROW_ON_ERROR
            )
        );
    }

    private function used(object $booking, array $member): bool
    {
        return $booking->status === 'checked_in'
            || !empty($member['bp_checked_at']);
    }

    private function eligible(object $booking): bool
    {
        return $booking->payment_status === 'paid'
            && in_array(
                $booking->status,
                ['confirmed', 'checked_in'],
                true
            )
            && !self::isDemo($booking);
    }

    public function pass(Request $request, int $id)
    {
        $booking = $this->booking($id);

        abort_unless(
            (int) $booking->user_id === (int) $request->user()->id,
            403
        );

        $preview = self::isDemo($booking);

        $canDisplay = $booking->payment_status === 'paid'
            && in_array(
                $booking->status,
                ['confirmed', 'checked_in'],
                true
            );

        abort_unless(
            $canDisplay,
            403,
            'A completed payment and confirmed booking are required.'
        );

        $cards = [];

        foreach ($this->members($id) as $index => $member) {
            abort_unless(
                is_array($member),
                422,
                'Passenger manifest needs SMTC review.'
            );

            $cards[] = [
                'member' => $member,
                'used' => $this->used($booking, $member),

                // Test previews never receive a boarding verification URL.
                'url' => $preview
                    ? null
                    : URL::signedRoute(
                        'boarding.verify',
                        [
                            'id' => $id,
                            'member' => $index,
                            'fingerprint' => $this->fingerprint(
                                $booking,
                                $member,
                                $index
                            ),
                        ]
                    ),
            ];
        }

        abort_unless(
            count($cards) > 0
                && count($cards) === (int) $booking->passengers,
            422,
            'Passenger manifest is incomplete. Contact SMTC.'
        );

        return response()
            ->view(
                'booking-pass',
                compact('booking', 'cards', 'preview')
            )
            ->header('Cache-Control', 'private, no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

    private function inspect(
        Request $request,
        int $id,
        int $member,
        string $fingerprint
    ): array {
        $booking = $this->booking($id);
        $user = $request->user();

        abort_unless(
            $user->role === 'admin'
                || (
                    $user->role === 'driver'
                    && (int) $booking->driver_id === (int) $user->id
                ),
            403,
            'Only the assigned driver or SMTC admin can verify this trip.'
        );

        $members = $this->members($id);
        $person = $members[$member] ?? null;

        abort_unless(
            is_array($person)
                && hash_equals(
                    $this->fingerprint($booking, $person, $member),
                    $fingerprint
                ),
            403,
            'This pass no longer matches the passenger record.'
        );

        $used = $this->used($booking, $person);

        $valid = $this->eligible($booking)
            && in_array(
                $booking->trip_status,
                ['scheduled', 'active'],
                true
            )
            && !$used;

        $windowOpen = strtotime($booking->scheduled_departure)
                <= now()->addHours(2)->timestamp
            && strtotime($booking->scheduled_arrival) > time();

        return compact(
            'booking',
            'person',
            'used',
            'valid',
            'windowOpen'
        );
    }

    public function verify(
        Request $request,
        int $id,
        int $member,
        string $fingerprint
    ) {
        $data = $this->inspect(
            $request,
            $id,
            $member,
            $fingerprint
        );

        $data['verificationUrl'] = $request->fullUrl();

        return response()
            ->view('boarding-verify', $data)
            ->header('Cache-Control', 'private, no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function checkin(
        Request $request,
        int $id,
        int $member,
        string $fingerprint
    ) {
        $request->validate([
            'identity_verified' => 'required|accepted',
        ]);

        B::change(
            $id,
            function () use ($request, $id, $member, $fingerprint) {
                // Recheck the record while BookingService holds the trip lock.
                $data = $this->inspect(
                    $request,
                    $id,
                    $member,
                    $fingerprint
                );

                if (!$data['valid'] || !$data['windowOpen']) {
                    B::fail(
                        'Check-in unavailable: used, invalid, closed, '
                        . 'or outside the boarding window.'
                    );
                }

                $members = $this->members($id);

                $members[$member]['bp_checked_at'] =
                    now()->format('Y-m-d H:i:s');

                $members[$member]['bp_checked_by'] =
                    (int) $request->user()->id;

                DB::table('booking_manifests')
                    ->where('booking_id', $id)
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
                        && !empty($person['bp_checked_at']);
                }

                if ($allUsed) {
                    DB::table('bookings')
                        ->where('id', $id)
                        ->update([
                            'status' => 'checked_in',
                            'updated_at' => now(),
                        ]);
                }

                B::audit(
                    'boarding.passenger_checked_in',
                    'booking:' . $id,
                    'Passenger index ' . $member
                        . '; seat '
                        . ($members[$member]['seat'] ?? '')
                );
            }
        );

        return redirect($request->fullUrl())
            ->with('success', 'Passenger check-in recorded.');
    }
}