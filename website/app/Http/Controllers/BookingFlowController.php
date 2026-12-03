<?php

namespace App\Http\Controllers;

use App\Services\BookingService as B;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookingFlowController extends Controller
{
    private const SEAT_COUNT = 25;

    private function tripQuery()
    {
        return DB::table('trips as t')
            ->join('bus_routes as r', 'r.id', '=', 't.bus_route_id')
            ->leftJoin('vehicles as v', 'v.id', '=', 't.vehicle_id')
            ->select(
                't.*',
                'r.origin',
                'r.destination',
                'v.capacity as vehicle_capacity',
                'v.unit_number'
            );
    }

    private function activeBookings(int $tripId)
    {
        return DB::table('bookings')
            ->where('trip_id', $tripId)
            ->where(function ($query) {
                $query->whereIn('status', ['confirmed', 'checked_in'])
                    ->orWhere(function ($pending) {
                        $pending->where('status', 'pending')
                            ->where('expires_at', '>', now());
                    });
            });
    }

    private function capacity(object $trip): int
    {
        return max(0, min(
            self::SEAT_COUNT,
            (int) $trip->booking_capacity,
            (int) ($trip->vehicle_capacity ?? 0)
        ));
    }

    private function available(object $trip): int
    {
        return max(0, $this->capacity($trip) - B::used($trip->id));
    }

    private function closed(object $trip): bool
    {
        return $trip->status !== 'scheduled'
            || !$trip->is_published
            || !$trip->vehicle_id
            || !$trip->driver_id
            || strtotime($trip->scheduled_departure) <=
                now()->addMinutes(
                    (int) config('transpolink.cutoff_minutes', 30)
                )->timestamp;
    }

    private function ensureBookable(object $trip): void
    {
        if ($this->closed($trip)) {
            B::fail('Booking is closed for this trip.');
        }

        if ($this->available($trip) < 1) {
            B::fail('This trip is fully booked.');
        }
    }

    private function occupied(int $tripId): array
    {
        return DB::table('booking_seat_claims')
            ->where('trip_id', $tripId)
            ->whereIn(
                'booking_id',
                $this->activeBookings($tripId)->select('id')
            )
            ->pluck('seat_number')
            ->map(fn ($number) => (int) $number)
            ->all();
    }

    private function hasUnassignedBookings(int $tripId): bool
    {
        return $this->activeBookings($tripId)
            ->whereRaw(
                '(SELECT COUNT(*) FROM booking_seat_claims AS c
                  WHERE c.booking_id = bookings.id
                    AND c.trip_id = bookings.trip_id)
                 <> bookings.passengers'
            )
            ->exists();
    }

    private function fare(object $trip, string $type): float
    {
        return $type === 'regular'
            ? (float) $trip->fare
            : round((float) $trip->fare * 0.8, 0);
    }

    private function draft(Request $request, int $tripId): array
    {
        $token = (string) $request->input('token', '');

        abort_unless(
            preg_match('/^[a-f0-9]{32}$/', $token) === 1,
            419,
            'Booking session expired. Please select your trip again.'
        );

        $draft = $request->session()->get('seat_flow.' . $token);

        abort_unless(
            is_array($draft)
            && (int) ($draft['trip_id'] ?? 0) === $tripId
            && (int) ($draft['user_id'] ?? 0) ===
                (int) $request->user()->id
            && (int) ($draft['expires'] ?? 0) > time(),
            419,
            'Booking session expired. Please select your trip again.'
        );

        return $draft;
    }

    private function screen(int $phase, array $data = [])
    {
        return view('booking-flow', array_merge([
            'phase' => $phase,
            'trip' => null,
            'booking' => null,
            'manifest' => null,
            'members' => [],
            'routes' => collect(),
            'trips' => collect(),
            'selectedRoute' => null,
            'selectedDate' => now()->toDateString(),
            'pax' => 1,
            'total' => null,
            'token' => '',
            'occupied' => [],
            'unassigned' => false,
            'timetable' => false,
            'canBook' => false,
        ], $data));
    }

    public function schedules(Request $request)
    {
        $data = $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
            'route' => 'nullable|integer|exists:bus_routes,id',
            'pax' => 'nullable|integer|min:1|max:25',
            'mode' => ['nullable', Rule::in(['booking', 'timetable'])],
        ]);

        $routes = DB::table('bus_routes')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $selectedRoute = isset($data['route'])
            ? $routes->firstWhere('id', (int) $data['route'])
            : $routes->first();

        if (isset($data['route']) && !$selectedRoute) {
            B::fail('This route is not available.');
        }

        $selectedDate = $data['date'] ?? now()->toDateString();
        $pax = (int) ($data['pax'] ?? 1);

        $query = $this->tripQuery()
            ->where('t.is_published', true)
            ->where('t.status', 'scheduled')
            ->where('t.scheduled_departure', '>', now())
            ->whereDate('t.scheduled_departure', $selectedDate);

        if ($selectedRoute) {
            $query->where('t.bus_route_id', $selectedRoute->id);
        } else {
            $query->whereRaw('1 = 0');
        }

        $trips = $query
            ->orderBy('t.scheduled_departure')
            ->limit(150)
            ->get();

        foreach ($trips as $trip) {
            $trip->available = $this->available($trip);
            $trip->closed = $this->closed($trip);
        }

        return $this->screen(1, [
            'routes' => $routes,
            'selectedRoute' => $selectedRoute,
            'selectedDate' => $selectedDate,
            'pax' => $pax,
            'trips' => $trips,
            'timetable' => ($data['mode'] ?? '') === 'timetable',
            'canBook' => !auth()->check()
                || auth()->user()->role === 'passenger',
        ]);
    }

    public function checkout(Request $request, int $trip)
    {
        $data = $request->validate([
            'pax' => 'nullable|integer|min:1|max:25',
            'token' => 'nullable|string|size:32',
        ]);

        $selected = $this->tripQuery()
            ->where('t.id', $trip)
            ->first();

        abort_unless($selected && $selected->is_published, 404);

        if ($this->closed($selected) || $this->available($selected) < 1) {
            return redirect('/schedules')->withErrors([
                'booking' => 'Booking is closed or this trip is fully booked.',
            ]);
        }

        $draft = null;

        if (!empty($data['token'])) {
            $draft = $this->draft($request, $trip);
        }

        $pax = $draft
            ? count($draft['members'])
            : (int) ($data['pax'] ?? 1);

        if ($pax > $this->available($selected)) {
            return redirect('/schedules?' . http_build_query([
                'route' => $selected->bus_route_id,
                'date' => substr($selected->scheduled_departure, 0, 10),
                'pax' => $pax,
            ]))->withErrors([
                'booking' => 'There are not enough available slots for your group.',
            ]);
        }

        $members = $draft['members'] ?? array_map(
            fn ($index) => [
                'name' => $index === 0 ? $request->user()->name : '',
                'contact' => $index === 0
                    ? ($request->user()->contact_number ?? '')
                    : '',
                'fare_type' => 'regular',
                'discount_id' => '',
            ],
            range(0, $pax - 1)
        );

        return $this->screen(2, [
            'trip' => $selected,
            'pax' => $pax,
            'members' => $members,
            'token' => $data['token'] ?? bin2hex(random_bytes(16)),
            'total' => array_sum(array_map(
                fn ($member) => $this->fare(
                    $selected,
                    $member['fare_type']
                ),
                $members
            )),
        ]);
    }

    public function details(Request $request, int $trip)
    {
        $data = $request->validate([
            'token' => ['required', 'regex:/^[a-f0-9]{32}$/'],
            'pax' => 'required|integer|min:1|max:25',
            'members' => 'required|array|min:1|max:25',
            'members.*.name' => 'required|string|min:2|max:120',
            'members.*.contact' => ['required', 'regex:/^09[0-9]{9}$/'],
            'members.*.fare_type' =>
                'required|in:regular,student,senior,pwd',
            'members.*.discount_id' => 'nullable|string|max:80',
            'agree' => 'accepted',
        ]);

        if (count($data['members']) !== (int) $data['pax']) {
            B::fail('Enter the details of every passenger.');
        }

        foreach ($data['members'] as $index => $member) {
            if (
                $member['fare_type'] !== 'regular'
                && trim($member['discount_id'] ?? '') === ''
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "members.$index.discount_id" =>
                        'A valid ID number is required for each discounted passenger.',
                ]);
            }
        }

        $selected = $this->tripQuery()->where('t.id', $trip)->first();
        abort_unless($selected, 404);
        $this->ensureBookable($selected);

        if ((int) $data['pax'] > $this->available($selected)) {
            B::fail('There are no longer enough slots for your group.');
        }

        $request->session()->put('seat_flow.' . $data['token'], [
            'trip_id' => $trip,
            'user_id' => $request->user()->id,
            'members' => array_values($data['members']),
            'expires' => time() + 1800,
        ]);

        return redirect(
            '/trips/' . $trip . '/seats?token=' . $data['token']
        );
    }

    public function seats(Request $request, int $trip)
    {
        $draft = $this->draft($request, $trip);
        $selected = $this->tripQuery()->where('t.id', $trip)->first();

        abort_unless($selected, 404);

        if ($this->closed($selected)) {
            return redirect('/schedules')->withErrors([
                'booking' => 'Booking has closed for this trip.',
            ]);
        }

        $members = array_map(function ($member) use ($selected) {
            $member['fare'] = $this->fare(
                $selected,
                $member['fare_type']
            );

            return $member;
        }, $draft['members']);

        return $this->screen(3, [
            'trip' => $selected,
            'pax' => count($members),
            'members' => $members,
            'total' => array_sum(array_column($members, 'fare')),
            'token' => $request->input('token'),
            'occupied' => $this->occupied($trip),
            'unassigned' => $this->hasUnassignedBookings($trip),
        ]);
    }

    public function reserve(Request $request, int $trip)
    {
        $draft = $this->draft($request, $trip);

        $data = $request->validate([
            'token' => ['required', 'regex:/^[a-f0-9]{32}$/'],
            'seats' => 'required|array|min:1|max:25',
            'seats.*' => 'required|integer|min:1|max:25|distinct',
        ]);

        $seats = array_map('intval', array_values($data['seats']));
        $members = $draft['members'];

        if (count($seats) !== count($members)) {
            B::fail('Select exactly one seat for each passenger.');
        }

        $id = DB::transaction(function () use (
            $request,
            $trip,
            $data,
            $seats,
            $members
        ) {
            $lockedTrip = DB::table('trips')
                ->where('id', $trip)
                ->lockForUpdate()
                ->first();

            abort_unless($lockedTrip, 404);

            // An identical submitted request must not create another booking.
            $previous = DB::table('booking_manifests as m')
                ->join('bookings as b', 'b.id', '=', 'm.booking_id')
                ->where('m.request_key', $data['token'])
                ->where('b.user_id', $request->user()->id)
                ->where('b.trip_id', $trip)
                ->value('b.id');

            if ($previous) {
                return (int) $previous;
            }

            B::expire($trip);

            $selected = $this->tripQuery()->where('t.id', $trip)->first();
            $this->ensureBookable($selected);

            if (count($members) > $this->available($selected)) {
                B::fail('Not enough slots remain. Please select another trip.');
            }

            if ($this->hasUnassignedBookings($trip)) {
                B::fail(
                    'This trip has existing bookings without assigned seats. '
                    . 'Please contact SMTC before selecting seats.'
                );
            }

            // Remove only claims of bookings that no longer occupy seats.
            // Historical passenger/seat details remain in booking_manifests.
            $activeIds = $this->activeBookings($trip)->pluck('id')->all();

            $stale = DB::table('booking_seat_claims')
                ->where('trip_id', $trip);

            if ($activeIds) {
                $stale->whereNotIn('booking_id', $activeIds);
            }

            $stale->delete();

            $taken = DB::table('booking_seat_claims')
                ->where('trip_id', $trip)
                ->whereIn('seat_number', $seats)
                ->exists();

            if ($taken) {
                B::fail(
                    'One of your selected seats was just reserved. '
                    . 'Please choose another available seat.'
                );
            }

            $pricedMembers = [];
            $amount = 0;

            foreach ($members as $index => $member) {
                $fare = $this->fare($selected, $member['fare_type']);

                $pricedMembers[] = [
                    'name' => $member['name'],
                    'contact' => $member['contact'],
                    'fare_type' => $member['fare_type'],
                    'discount_id' => $member['fare_type'] === 'regular'
                        ? null
                        : $member['discount_id'],
                    'seat' => $seats[$index],
                    'fare' => $fare,
                ];

                $amount += $fare;
            }

            // Reuse the existing service's assignment, cutoff, capacity,
            // duplicate-booking, expiry and audit checks.
            $bookingId = B::create(
                $trip,
                $request->user()->id,
                count($members),
                [
                    'passenger_name' => $members[0]['name'],
                    'passenger_contact' => $members[0]['contact'],
                    'fare_type' => 'regular',
                    'discount_id' => null,
                ]
            );

            $types = array_values(array_unique(
                array_column($pricedMembers, 'fare_type')
            ));

            DB::table('bookings')->where('id', $bookingId)->update([
                'amount' => round($amount, 2),
                'fare_type' => count($types) === 1 ? $types[0] : 'mixed',
                'discount_id' => count($pricedMembers) === 1
                    ? $pricedMembers[0]['discount_id']
                    : null,
                'updated_at' => now(),
            ]);

            DB::table('booking_manifests')->insert([
                'booking_id' => $bookingId,
                'request_key' => $data['token'],
                'passengers_json' => json_encode(
                    $pricedMembers,
                    JSON_THROW_ON_ERROR
                ),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('booking_seat_claims')->insert(
                array_map(fn ($seat) => [
                    'trip_id' => $trip,
                    'booking_id' => $bookingId,
                    'seat_number' => $seat,
                    'created_at' => now(),
                ], $seats)
            );

            return $bookingId;
        }, 3);

        return redirect('/bookings/' . $id . '/confirm')
    ->with('success', 'Your seats are temporarily reserved.');
    }

    private function bookingRecord(int $id)
    {
        return DB::table('bookings as b')
            ->join('trips as t', 't.id', '=', 'b.trip_id')
            ->join('bus_routes as r', 'r.id', '=', 't.bus_route_id')
            ->select(
                'b.*',
                't.scheduled_departure',
                't.status as trip_status',
                't.driver_id',
                'r.origin',
                'r.destination'
            )
            ->where('b.id', $id)
            ->first();
    }
public function confirmationPage(Request $request, int $id)
{
    $booking = $this->bookingRecord($id);

    abort_unless(
        $booking
        && (int) $booking->user_id === (int) $request->user()->id,
        404
    );

    if (
        $booking->status !== 'pending'
        || strtotime($booking->expires_at) <= time()
        || !in_array($booking->payment_status, ['unpaid', 'rejected'], true)
        || $booking->trip_status !== 'scheduled'
    ) {
        return redirect('/bookings/' . $id);
    }

    $manifest = DB::table('booking_manifests')
        ->where('booking_id', $id)
        ->first();

    $members = json_decode(
        $manifest->passengers_json ?? '[]',
        true
    );

    return view('booking-confirmation', [
        'booking' => $booking,
        'members' => is_array($members) ? $members : [],
    ]);
}

public function confirmBooking(Request $request, int $id)
{
    $request->validate([
        'confirm_details' => ['accepted'],
        'accept_terms' => ['accepted'],
    ], [
        'confirm_details.accepted' =>
            'Please confirm that your travel details are correct.',
        'accept_terms.accepted' =>
            'Please accept the terms and conditions to proceed.',
    ]);

    $booking = $this->bookingRecord($id);

    abort_unless(
        $booking
        && (int) $booking->user_id === (int) $request->user()->id,
        404
    );

    if (
        $booking->status !== 'pending'
        || strtotime($booking->expires_at) <= time()
        || !in_array($booking->payment_status, ['unpaid', 'rejected'], true)
        || $booking->trip_status !== 'scheduled'
    ) {
        return redirect('/bookings/' . $id);
    }

    // No new booking or seat claim is created here.
    // The original reservation deadline remains unchanged.
    return redirect('/bookings/' . $id . '/payment');
}
    public function paymentPage(Request $request, int $id)
    {
        $booking = $this->bookingRecord($id);

        abort_unless(
            $booking
            && (int) $booking->user_id === (int) $request->user()->id,
            404
        );

        if (
            $booking->status !== 'pending'
            || strtotime($booking->expires_at) <= time()
            || !in_array($booking->payment_status, ['unpaid', 'rejected'])
            || $booking->trip_status !== 'scheduled'
        ) {
            return redirect('/bookings/' . $id);
        }

        $manifest = DB::table('booking_manifests')
            ->where('booking_id', $id)
            ->first();

        return $this->screen(4, [
            'booking' => $booking,
            'manifest' => $manifest,
            'members' => json_decode(
                $manifest->passengers_json ?? '[]',
                true
            ) ?: [],
            'pax' => (int) $booking->passengers,
            'total' => (float) $booking->amount,
        ]);
    }

        public function payment(Request $request, int $id)
    {
        $owner = DB::table('bookings')->find($id);

        abort_unless(
            $owner
            && (int) $owner->user_id === (int) $request->user()->id,
            404
        );

        $data = $request->validate([
            'payment_method' => 'required|in:GCash,Maya',

            'payment_reference' => [
                'required',
                'string',
                'min:4',
                'max:100',
                Rule::unique('bookings', 'payment_reference'),
            ],

            'receipt' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;

        try {
            $path = $request->file('receipt')->store(
                'booking-receipts',
                'local'
            );

            if (!$path) {
                B::fail('Receipt upload failed. Please try again.');
            }

            B::change($id, function ($booking, $trip) use (
                $request,
                $data,
                $path
            ) {
                abort_unless(
                    (int) $booking->user_id ===
                        (int) $request->user()->id,
                    403
                );

                $cutoffMinutes = (int) config(
                    'transpolink.cutoff_minutes',
                    30
                );

                if (
                    $booking->status !== 'pending'
                    || !in_array(
                        $booking->payment_status,
                        ['unpaid', 'rejected'],
                        true
                    )
                    || $booking->xendit_session_id
                    || $trip->status !== 'scheduled'
                    || strtotime($booking->expires_at) <= time()
                    || strtotime($trip->scheduled_departure) <=
                        now()->addMinutes($cutoffMinutes)->timestamp
                ) {
                    B::fail(
                        'Payment submission is unavailable. '
                        . 'If Xendit checkout was started, '
                        . 'use its payment status page.'
                    );
                }

                // Keep submitted seats until the booking cutoff.
                $reviewDeadline = date(
                    'Y-m-d H:i:s',
                    strtotime($trip->scheduled_departure)
                        - $cutoffMinutes * 60
                );

                DB::table('bookings')
                    ->where('id', $booking->id)
                    ->update([
                        'expires_at' => $reviewDeadline,
                        'payment_method' => $data['payment_method'],
                        'payment_reference' =>
                            $data['payment_reference'],
                        'payment_status' => 'submitted',
                        'submitted_at' => now(),
                        'updated_at' => now(),
                    ]);

                DB::table('booking_manifests')->updateOrInsert(
                    ['booking_id' => $booking->id],
                    [
                        'receipt_path' => $path,
                        'updated_at' => now(),
                    ]
                );

                B::audit(
                    'payment.submitted',
                    'booking:' . $booking->id
                );
            });
        } catch (\Throwable $error) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $error;
        }

        return redirect('/bookings/' . $id)->with(
            'success',
            'Payment proof submitted. SMTC verification is required; '
            . 'submission does not automatically confirm your booking.'
        );
    }


    public function manifest(Request $request, int $id)
    {
        $booking = $this->bookingRecord($id);
        abort_unless($booking, 404);

        $user = $request->user();

        abort_unless(
            $user->role === 'admin'
            || (int) $booking->user_id === (int) $user->id
            || (
                $user->role === 'driver'
                && (int) $booking->driver_id === (int) $user->id
            ),
            403
        );

        $manifest = DB::table('booking_manifests')
            ->where('booking_id', $id)
            ->first();

        return $this->screen(5, [
            'booking' => $booking,
            'manifest' => $manifest,
            'members' => json_decode(
                $manifest->passengers_json ?? '[]',
                true
            ) ?: [],
            'pax' => (int) $booking->passengers,
            'total' => (float) $booking->amount,
        ]);
    }

    public function receipt(Request $request, int $id)
    {
        $booking = DB::table('bookings')->find($id);
        abort_unless($booking, 404);

        abort_unless(
            $request->user()->role === 'admin'
            || (int) $booking->user_id === (int) $request->user()->id,
            403
        );

        $path = DB::table('booking_manifests')
            ->where('booking_id', $id)
            ->value('receipt_path');

        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404
        );

        return Storage::disk('local')->download(
            $path,
            'payment-receipt.' . pathinfo($path, PATHINFO_EXTENSION),
            ['X-Content-Type-Options' => 'nosniff']
        );
    }
}