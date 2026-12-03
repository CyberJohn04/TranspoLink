<?php

namespace App\Http\Controllers;

use App\Services\BookingService as B;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PortalController extends Controller
{
    private function trips()
    {
        return DB::table('trips as t')
            ->join('bus_routes as r', 'r.id', '=', 't.bus_route_id')
            ->leftJoin('vehicles as v', 'v.id', '=', 't.vehicle_id')
            ->leftJoin('users as d', 'd.id', '=', 't.driver_id')
            ->select(
                't.*',
                'r.origin',
                'r.destination',
                'v.unit_number',
                'v.plate_number',
                'd.name as driver_name'
            );
    }

    private function bookings()
    {
        return DB::table('bookings as b')
            ->join('trips as t', 't.id', '=', 'b.trip_id')
            ->join('bus_routes as r', 'r.id', '=', 't.bus_route_id')
            ->join('users as u', 'u.id', '=', 'b.user_id')
            ->select(
                'b.*',
                't.scheduled_departure',
                't.status as trip_status',
                'r.origin',
                'r.destination',
                'u.name as account_name',
                'u.email',
                'u.contact_number'
            );
    }

    /**
     * Reconcile one Xendit checkout whenever a Passenger or Admin opens
     * a dashboard page. InfinityFree free hosting blocks incoming webhooks
     * and does not provide cron jobs, so this is visit-triggered.
     */
    private function reconcileXenditOnVisit(string $role): void
    {
        if (
            !in_array($role, ['passenger', 'admin'], true) ||
            config('transpolink.payment_mode') !== 'xendit'
        ) {
            return;
        }

        $key = trim((string) config('transpolink.xendit_secret_key'));
        if ($key === '') {
            return;
        }

        $candidate = DB::table('bookings')
            ->whereNotNull('xendit_session_id')
            ->whereIn('status', ['pending', 'expired'])
            ->whereIn('payment_status', ['unpaid', 'rejected'])
            ->when($role === 'passenger', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orderBy('id')
            ->first();

        if (!$candidate) {
            return;
        }

        try {
            $response = Http::withBasicAuth($key, '')
                ->acceptJson()
                ->timeout(5)
                ->get(
                    'https://api.xendit.co/sessions/' .
                    rawurlencode($candidate->xendit_session_id)
                );

            if (!$response->successful()) {
                return;
            }

            $session = $response->json();
            if (
                ($session['status'] ?? null) !== 'COMPLETED' ||
                ($session['payment_session_id'] ?? null) !==
                    $candidate->xendit_session_id ||
                ($session['reference_id'] ?? null) !==
                    $candidate->xendit_reference ||
                ($session['currency'] ?? null) !== 'PHP' ||
                ($session['session_type'] ?? null) !== 'PAY' ||
                ($session['mode'] ?? null) !== 'PAYMENT_LINK' ||
                !isset($session['amount']) ||
                (int) round((float) $session['amount'] * 100) !==
                    (int) round((float) $candidate->amount * 100)
            ) {
                return;
            }

            B::change((int) $candidate->id, function ($booking, $trip) use ($session) {
                if (
                    $booking->xendit_session_id !==
                        ($session['payment_session_id'] ?? null) ||
                    $booking->xendit_reference !==
                        ($session['reference_id'] ?? null) ||
                    !in_array($booking->payment_status, ['unpaid', 'rejected'], true) ||
                    !in_array($booking->status, ['pending', 'expired'], true)
                ) {
                    return;
                }

                $canConfirm =
                    $booking->status === 'pending' &&
                    strtotime($booking->expires_at) > time() &&
                    $trip->status === 'scheduled' &&
                    strtotime($trip->scheduled_departure) >
                        now()->addMinutes(
                            (int) config('transpolink.cutoff_minutes')
                        )->timestamp;

                DB::table('bookings')
                    ->where('id', $booking->id)
                    ->update([
                        'status' => $canConfirm
                            ? 'confirmed'
                            : $booking->status,
                        'payment_status' => $canConfirm
                            ? 'paid'
                            : 'review_required',
                        'payment_method' => 'GCash',
                        'payment_reference' =>
                            $session['payment_session_id'],
                        'paid_at' => now(),
                        'refund_status' => $canConfirm
                            ? $booking->refund_status
                            : 'requested',
                        'updated_at' => now(),
                    ]);

                B::audit(
                    $canConfirm
                        ? 'payment.xendit_confirmed'
                        : 'payment.xendit_requires_review',
                    'booking:' . $booking->id
                );
            });
        } catch (\Throwable $error) {
            // Dashboard remains available if Xendit cannot be reached.
            Log::warning('Xendit dashboard reconciliation failed', [
                'booking_id' => $candidate->id,
                'message' => $error->getMessage(),
            ]);
        }
    }

    private function render(string $page, array $extra = [])
    {
        $role = auth()->user()?->role ?? 'guest';
        $this->reconcileXenditOnVisit($role);
        $query = $this->trips();

        if (in_array($role, ['passenger', 'guest'])) {
            $query->where('t.is_published', true)
                ->whereIn('t.status', ['scheduled', 'active'])
                ->where(function ($q) {
                    $q->where('t.scheduled_departure', '>=', now()->startOfDay())
                        ->orWhere('t.status', 'active');
                });
        }

        if ($role === 'driver') {
            $query->where('t.driver_id', auth()->id())
                ->where(function ($q) {
                    $q->where('t.scheduled_departure', '>=', now()->subDay()->startOfDay())
                        ->orWhere('t.status', 'active');
                });
        }

        if ($role === 'admin' && $page === 'overview') {
            $query->where(function ($q) {
                $q->where('t.scheduled_departure', '>=', now()->startOfDay())
                    ->orWhere('t.status', 'active');
            });
        }

        $trips = (
            $role === 'admin' && $page === 'trips'
                ? $query->orderByDesc('t.scheduled_departure')
                : $query->orderBy('t.scheduled_departure')
        )->limit(150)->get();

        foreach ($trips as $trip) {
            $trip->available = max(
                0,
                $trip->booking_capacity - B::used($trip->id)
            );
        }

        $bookingQuery = $this->bookings();

        if ($role !== 'admin') {
            $bookingQuery->where('b.user_id', auth()->id() ?? 0);
        }

        $bookings = $bookingQuery
            ->orderByDesc('b.id')
            ->limit(150)
            ->get();

        foreach ($bookings as $booking) {
            if (
                $booking->status === 'pending' &&
                strtotime($booking->expires_at) <= time()
            ) {
                $booking->status = 'expired';
            }
        }

        return view('portal', array_merge(
            compact('page', 'role', 'trips', 'bookings'),
            [
                'routes' => DB::table('bus_routes')->get(),
                'vehicles' => $role === 'admin'
                    ? DB::table('vehicles')->orderBy('unit_number')->get()
                    : collect(),
                'drivers' => $role === 'admin'
                    ? DB::table('users')->where('role', 'driver')->get()
                    : collect(),
                'users' => $role === 'admin'
                    ? DB::table('users')->orderBy('name')->get()
                    : collect(),
                'counts' => $role === 'admin'
                    ? [
                        'today' => DB::table('trips')
                            ->whereDate(
                                'scheduled_departure',
                                now()->toDateString()
                            )->count(),
                        'pending' => DB::table('bookings')
                            ->where('status', 'pending')
                            ->where('expires_at', '>', now())
                            ->count(),
                        'payments' => DB::table('bookings')
                            ->whereIn('payment_status', [
                                'submitted',
                                'review_required',
                            ])->count(),
                    ]
                    : [],
                'advisories' => DB::table('advisories')
    ->when(
        !($role === 'admin' && $page === 'advisories'),
        function ($query) {
            $query
                ->where('is_active', true)
                ->where('is_draft', false)
                ->where(function ($dates) {
                    $dates->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', now());
                })
                ->where(function ($dates) {
                    $dates->whereNull('ends_at')
                        ->orWhere('ends_at', '>', now());
                });
        }
    )
    ->latest()
    ->get(),
            ],
            $extra
        ));
    }

    public function page(Request $request, string $page = 'overview')
    {
                if (
            $page === 'bookings'
            && $request->user()?->role === 'admin'
        ) {
            return redirect('/admin/bookings');
        }
        abort_unless(in_array($page, [
            'overview',
            'trips',
            'bookings',
            'tracking',
            'advisories',
            'fleet',
            'drivers',
            'reports',
            'settings',
            'profile',
        ]), 404);

        if (in_array($page, [
            'fleet',
            'drivers',
            'reports',
            'settings',
        ])) {
            abort_unless($request->user()?->role === 'admin', 403);
        }

        $extra = [];

        if ($page === 'reports' && $request->user()?->role === 'admin') {
            $extra['logs'] = DB::table('audit_logs')
                ->orderByDesc('id')
                ->limit(100)
                ->get();
        }

        return $this->render($page, $extra);
    }

    public function schedules(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
            'route' => 'nullable|integer|exists:bus_routes,id',
        ]);

        $query = $this->trips()
            ->where('t.is_published', true)
            ->where('t.status', 'scheduled')
            ->where('t.scheduled_departure', '>', now());

        if ($request->filled('date')) {
            $query->whereDate('t.scheduled_departure', $request->date);
        }

        if ($request->filled('route')) {
            $query->where('t.bus_route_id', $request->route);
        }

        $trips = $query
            ->orderBy('t.scheduled_departure')
            ->limit(150)
            ->get();

        foreach ($trips as $trip) {
            $trip->available = max(
                0,
                $trip->booking_capacity - B::used($trip->id)
            );
        }

        return $this->render('trips', compact('trips'));
    }

    public function checkout(Request $request, int $trip)
    {
        $selectedTrip = $this->trips()
            ->where('t.id', $trip)
            ->where('t.is_published', true)
            ->first();

        abort_unless(
            $selectedTrip &&
            $selectedTrip->status === 'scheduled' &&
            strtotime($selectedTrip->scheduled_departure) > time(),
            404
        );

        $selectedTrip->available = max(
            0,
            $selectedTrip->booking_capacity - B::used($selectedTrip->id)
        );

        if (
            strtotime($selectedTrip->scheduled_departure) <=
                now()->addMinutes(
                    config('transpolink.cutoff_minutes')
                )->timestamp ||
            $selectedTrip->available < 1
        ) {
            return redirect('/schedules')->withErrors([
                'operation' => 'Booking is closed or this trip is fully booked.',
            ]);
        }

        return view('checkout', [
            'trip' => $selectedTrip,
            'page' => 'checkout',
        ]);
    }

    public function book(Request $request, int $trip)
    {
        $data = $request->validate([
            'passengers' => 'required|integer|min:1|max:20',
            'passenger_name' => 'required|string|min:2|max:120',
            'passenger_contact' => 'required|string|min:7|max:30',
            'fare_type' => 'required|in:regular,student,senior,pwd',
            'discount_id' =>
                'required_unless:fare_type,regular|nullable|string|max:80',
            'agree' => 'accepted',
        ]);

        if (
            $data['fare_type'] !== 'regular' &&
            (int) $data['passengers'] !== 1
        ) {
            B::fail(
                'For discounted fare, book one passenger at a time ' .
                'so each ID can be checked.'
            );
        }

        $id = B::create(
            $trip,
            $request->user()->id,
            (int) $data['passengers'],
            $data
        );

        return redirect('/bookings/' . $id . '/payment')
            ->with(
                'success',
                'Slots reserved temporarily. Submit payment before ' .
                'the hold expires.'
            );
    }

    public function booking(Request $request, int $id)
    {
                if ($request->user()->role === 'admin') {
            return redirect('/admin/bookings/' . $id);
        }
        $booking = $this->bookings()
            ->where('b.id', $id)
            ->first();

        abort_unless($booking, 404);

        abort_unless(
            $request->user()->role === 'admin' ||
            $booking->user_id === $request->user()->id,
            403
        );

        if (
            $booking->status === 'pending' &&
            strtotime($booking->expires_at) <= time()
        ) {
            $booking->status = 'expired';
        }

        return view('booking-summary', [
    'booking' => $booking,
    'role' => $request->user()->role,
]);
    }

    public function payment(Request $request, int $id)
    {
        $data = $request->validate([
            'payment_method' => 'required|string|max:50',
            'payment_reference' =>
                'required|string|min:4|max:100|unique:bookings,payment_reference',
        ]);

        B::change($id, function ($booking, $trip) use ($request, $data) {
            abort_unless(
                $booking->user_id === $request->user()->id,
                403
            );

            if (
                $booking->status !== 'pending' ||
                $booking->payment_status === 'submitted'
            ) {
                B::fail('Payment submission is unavailable.');
            }

            DB::table('bookings')
                ->where('id', $booking->id)
                ->update($data + [
                    'payment_status' => 'submitted',
                    'submitted_at' => now(),
                    'updated_at' => now(),
                ]);

            B::audit(
                'payment.submitted',
                "booking:$booking->id"
            );
        });

        return redirect('/bookings/' . $id)
            ->with(
                'success',
                'Reference submitted. SMTC must independently verify ' .
                'receipt; submission does not confirm your booking.'
            );
    }

    public function paymentPage(Request $request, int $id)
    {
        $booking = $this->bookings()
            ->where('b.id', $id)
            ->where('b.user_id', $request->user()->id)
            ->first();

        abort_unless($booking, 404);

        if (
            $booking->status !== 'pending' ||
            strtotime($booking->expires_at) <= time() ||
            !in_array($booking->payment_status, [
                'unpaid',
                'rejected',
            ])
        ) {
            return redirect('/bookings/' . $id);
        }

        return view('payment', [
            'booking' => $booking,
            'page' => 'payment',
        ]);
    }

    public function cancel(Request $request, int $id)
    {
        B::change($id, function ($booking, $trip) use ($request) {
            abort_unless(
                $booking->user_id === $request->user()->id ||
                $request->user()->role === 'admin',
                403
            );
                        if (
                BookingPassController::hasCheckedIn(
                    (int) $booking->id
                )
            ) {
                B::fail(
                    'A passenger has already checked in. '
                    . 'Contact SMTC to resolve this booking.'
                );
            }

            if (
                !in_array($booking->status, ['pending', 'confirmed']) ||
                $trip->status !== 'scheduled' ||
                strtotime($trip->scheduled_departure) <=
                    now()->addMinutes(
                        config('transpolink.cutoff_minutes')
                    )->timestamp
            ) {
                B::fail(
                    'Cancellation cutoff has passed or booking is not cancellable.'
                );
            }

            DB::table('bookings')
                ->where('id', $booking->id)
                ->update([
                    'status' => 'cancelled',
                    'refund_status' =>
                        $booking->payment_status === 'paid'
                            ? 'requested'
                            : 'none',
                    'payment_status' =>
                        $booking->payment_status === 'submitted'
                            ? 'review_required'
                            : $booking->payment_status,
                    'updated_at' => now(),
                ]);

            B::audit(
                'booking.cancelled',
                "booking:$booking->id"
            );
        });

                if (! $id) {
            return back()->with('trip_created', true);
        }

        return back()->with('success', 'Trip saved.');
    }

    public function review(Request $request, int $id)
    {
        $data = $request->validate([
            'action' =>
                'required|in:approve,reject,checkin,noshow,refund',
            'note' => 'nullable|string|max:500',
            'refund_reference' => 'nullable|string|max:100',
        ]);

        B::change($id, function ($booking, $trip) use ($data) {
            $update = [
                'updated_at' => now(),
                'review_note' => $data['note'] ?? null,
            ];
                        if (
                $data['action'] === 'noshow'
                && BookingPassController::hasCheckedIn(
                    (int) $booking->id
                )
            ) {
                B::fail(
                    'This booking has a checked-in passenger '
                    . 'and cannot be marked entirely as no-show.'
                );
            }

            switch ($data['action']) {
                case 'approve':
                    if (
                        $booking->status !== 'pending' ||
                        $booking->payment_status !== 'submitted' ||
                        $trip->status !== 'scheduled' ||
                        strtotime($trip->scheduled_departure) <=
                            now()->addMinutes(
                                config('transpolink.cutoff_minutes')
                            )->timestamp
                    ) {
                        B::fail(
                            'Cannot approve expired, closed, or ' .
                            'unsubmitted booking. Review any received ' .
                            'money separately.'
                        );
                    }

                    $update += [
                        'status' => 'confirmed',
                        'payment_status' => 'paid',
                        'paid_at' => now(),
                    ];
                    break;

                case 'reject':
                    if (!in_array($booking->payment_status, [
                        'submitted',
                        'review_required',
                    ])) {
                        B::fail('No submitted payment to reject.');
                    }

                    $update += [
                        'status' => in_array($booking->status, [
                            'pending',
                            'expired',
                        ])
                            ? 'cancelled'
                            : $booking->status,
                        'payment_status' => 'rejected',
                    ];
                    break;

                case 'checkin':
                    if (
                        $booking->status !== 'confirmed' ||
                        !in_array($trip->status, [
                            'scheduled',
                            'active',
                        ]) ||
                        strtotime($trip->scheduled_departure) >
                            now()->addHours(2)->timestamp
                    ) {
                        B::fail(
                            'Check-in requires a confirmed booking ' .
                            'within two hours of departure.'
                        );
                    }

                    $update += ['status' => 'checked_in'];
                    break;

                case 'noshow':
                    if (
                        $booking->status !== 'confirmed' ||
                        strtotime($trip->scheduled_departure) > time()
                    ) {
                        B::fail(
                            'No-show is allowed only after departure ' .
                            'time for a confirmed booking.'
                        );
                    }

                    $update += ['status' => 'no_show'];
                    break;

                case 'refund':
                    if ($booking->refund_status === 'refunded') {
                        B::fail('Refund already recorded.');
                    }

                    if (
                        !in_array($booking->status, [
                            'cancelled',
                            'expired',
                        ]) ||
                        !in_array($booking->payment_status, [
                            'paid',
                            'review_required',
                        ]) ||
                        empty($data['refund_reference'])
                    ) {
                        B::fail(
                            'Refund needs a cancelled/expired payment ' .
                            'and a refund transaction reference. ' .
                            'Independently verify the original payment.'
                        );
                    }

                    $update += [
                        'refund_status' => 'refunded',
                        'refund_reference' =>
                            $data['refund_reference'],
                    ];
                    break;
            }

            DB::table('bookings')
                ->where('id', $booking->id)
                ->update($update);

            B::audit(
                'booking.' . $data['action'],
                "booking:$booking->id",
                $data['note'] ?? ''
            );
        });

        return back()->with('success', 'Booking updated.');
    }

    public function vehicle(Request $request)
    {
        $request->merge([
            'unit_number' =>
                strtoupper(trim((string) $request->unit_number)),
            'plate_number' =>
                strtoupper(trim((string) $request->plate_number)),
        ]);

        $id = $request->input('id');

        if ($id) {
            abort_unless(DB::table('vehicles')->find($id), 404);
        }

        $data = $request->validate([
            'unit_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('vehicles')->ignore($id),
            ],
            'plate_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('vehicles')->ignore($id),
            ],
            'capacity' => 'required|integer|min:1|max:200',
            'status' => 'required|in:active,maintenance,inactive',
        ]);

        DB::transaction(function () use ($data, $id) {
            if ($id) {
                DB::table('vehicles')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                $busy = DB::table('trips')
                    ->where('vehicle_id', $id)
                    ->whereIn('status', ['scheduled', 'active'])
                    ->where(function ($q) {
                        $q->where('scheduled_departure', '>', now())
                            ->orWhere('status', 'active');
                    })
                    ->exists();

                if ($busy) {
                    B::fail(
                        'This bus has a current/future assignment. ' .
                        'Cancel or reassign those trips first.'
                    );
                }

                DB::table('vehicles')
                    ->where('id', $id)
                    ->update($data + ['updated_at' => now()]);
            } else {
                DB::table('vehicles')->insert(
                    $data + [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            B::audit(
                'fleet.saved',
                'vehicle:' . ($id ?? $data['unit_number'])
            );
        });

        return back()->with('success', 'Bus saved.');
    }

    public function driver(Request $request)
    {
        $request->merge([
            'email' =>
                strtolower(trim((string) $request->email)),
        ]);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'contact_number' => [
                'required',
                'regex:/^09[0-9]{9}$/',
            ],
            'password' => [
                'required',
                'confirmed',
                'max:72',
                Password::min(8)->letters()->numbers(),
            ],
        ]);

        $user = new User($data);
        $user->role = 'driver';
        $user->status = 'active';
        $user->save();

        B::audit(
            'driver.created',
            "user:$user->id"
        );

        return back()->with(
            'success',
            'Driver account created. Give credentials to the ' .
            'assigned driver privately.'
        );
    }

    public function account(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        abort_if(
            $id === $request->user()->id,
            422,
            'Cannot deactivate your own account.'
        );

        DB::transaction(function () use ($id, $data) {
            $user = DB::table('users')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($user, 404);

            if ($user->role === 'admin') {
                B::fail(
                    'Admin account status changes require the ' .
                    'administrator command.'
                );
            }

            if (
                $user->role === 'driver' &&
                DB::table('trips')
                    ->where('driver_id', $id)
                    ->whereIn('status', ['scheduled', 'active'])
                    ->where(function ($q) {
                        $q->where('scheduled_departure', '>', now())
                            ->orWhere('status', 'active');
                    })
                    ->exists()
            ) {
                B::fail(
                    'Reassign or cancel current/future trips ' .
                    'before deactivating driver.'
                );
            }

            DB::table('users')
                ->where('id', $id)
                ->update($data + ['updated_at' => now()]);

            B::audit(
                'account.status',
                "user:$id",
                $data['status']
            );
        });

        return back()->with('success', 'Account status saved.');
    }

    public function trip(Request $request)
    {
        $id = $request->input('id');

        $data = $request->validate([
            'bus_route_id' => 'required|exists:bus_routes,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:users,id',
            'scheduled_departure' => 'required|date|after:now',
            'scheduled_arrival' => 'required|date|after:scheduled_departure',
            'fare' => 'required|numeric|min:0|max:99999',
            'booking_capacity' => 'required|integer|min:1|max:200',
            'is_published' => 'nullable|boolean',
        ]);

        // Every trip created by Admin is visible to passengers.
        $data['is_published'] = true;

        $data['scheduled_departure'] = date(
            'Y-m-d H:i:s',
            strtotime($data['scheduled_departure'])
        );

        $data['scheduled_arrival'] = date(
            'Y-m-d H:i:s',
            strtotime($data['scheduled_arrival'])
        );

        DB::transaction(function () use ($data, $id) {
            $vehicle = DB::table('vehicles')
                ->where('id', $data['vehicle_id'])
                ->lockForUpdate()
                ->first();

            $driver = DB::table('users')
                ->where('id', $data['driver_id'])
                ->lockForUpdate()
                ->first();

            if (
                $vehicle->status !== 'active' ||
                $driver->role !== 'driver' ||
                $driver->status !== 'active' ||
                $data['booking_capacity'] > $vehicle->capacity
            ) {
                B::fail(
                    'Choose an active bus and driver; booking ' .
                    'capacity cannot exceed bus capacity.'
                );
            }

            if (
                !DB::table('bus_routes')
                    ->where('id', $data['bus_route_id'])
                    ->where('is_active', true)
                    ->exists()
            ) {
                B::fail('Route is inactive.');
            }

            if ($id) {
                $trip = DB::table('trips')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                abort_unless($trip, 404);

                if (
                    $trip->status !== 'scheduled' ||
                    DB::table('bookings')
                        ->where('trip_id', $id)
                        ->exists()
                ) {
                    B::fail(
                        'Trip with booking history cannot be edited. ' .
                        'Cancel it and create a replacement schedule.'
                    );
                }
            }

            $conflict = DB::table('trips')
                ->when(
                    $id,
                    fn ($q) => $q->where('id', '!=', $id)
                )
                ->whereIn('status', ['scheduled', 'active'])
                ->where(function ($q) use ($data) {
                    $q->where(
                        'vehicle_id',
                        $data['vehicle_id']
                    )->orWhere(
                        'driver_id',
                        $data['driver_id']
                    );
                })
                ->where(
                    'scheduled_departure',
                    '<',
                    $data['scheduled_arrival']
                )
                ->where(
                    'scheduled_arrival',
                    '>',
                    $data['scheduled_departure']
                )
                ->exists();

            if ($conflict) {
                B::fail(
                    'The selected bus or driver already has a trip ' .
                    'during this time. Choose a departure at or ' .
                    'after the previous trip arrival, or select ' .
                    'another available bus and driver.'
                );
            }

            if ($id) {
                DB::table('trips')
                    ->where('id', $id)
                    ->update($data + ['updated_at' => now()]);
            } else {
                $id = DB::table('trips')->insertGetId(
                    $data + [
                        'status' => 'scheduled',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            B::audit('trip.saved', "trip:$id");
        }, 3);

        return back()->with([
            'success' => $id ? 'Trip saved.' : 'New trip saved.',
            'trip_created' => ! $id,
        ]);
    }

    public function cancelTrip(Request $request, int $id)
    {
        DB::transaction(function () use ($id) {
            $trip = DB::table('trips')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($trip, 404);

            if ($trip->status !== 'scheduled') {
                B::fail('Only scheduled trips may be cancelled.');
            }

            DB::table('trips')
                ->where('id', $id)
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => now(),
                ]);

            DB::table('bookings')
                ->where('trip_id', $id)
                ->whereIn('status', [
                    'pending',
                    'confirmed',
                    'checked_in',
                ])
                ->update([
                    'status' => 'cancelled',
                    'refund_status' => DB::raw(
                        "CASE WHEN payment_status='paid' " .
                        "THEN 'requested' ELSE refund_status END"
                    ),
                    'payment_status' => DB::raw(
                        "CASE WHEN payment_status='submitted' " .
                        "THEN 'review_required' ELSE payment_status END"
                    ),
                    'updated_at' => now(),
                ]);

            B::audit('trip.cancelled', "trip:$id");
        });

        return back()->with(
            'success',
            'Trip cancelled; affected payments require review.'
        );
    }

    public function tripAction(Request $request, int $id)
    {
        $data = $request->validate([
            'action' => 'required|in:start,end',
        ]);
        

        DB::transaction(function () use ($request, $id, $data) {
            $preview = DB::table('trips')->find($id);

            abort_unless($preview, 404);

            abort_unless(
                $preview->driver_id === $request->user()->id,
                403
            );

            DB::table('vehicles')
                ->where('id', $preview->vehicle_id)
                ->lockForUpdate()
                ->first();

            $trip = DB::table('trips')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless(
                $trip->driver_id === $request->user()->id,
                403
            );

            if ($data['action'] === 'start') {
                if (
                    $trip->status !== 'scheduled' ||
                    !$trip->is_published ||
                    strtotime($trip->scheduled_departure) >
                        now()->addMinutes(30)->timestamp
                ) {
                    B::fail(
                        'Trip can start within 30 minutes of departure.'
                    );
                }

                $busy = DB::table('trips')
                    ->where('id', '!=', $id)
                    ->where('status', 'active')
                    ->where(function ($q) use ($trip) {
                        $q->where(
                            'vehicle_id',
                            $trip->vehicle_id
                        )->orWhere(
                            'driver_id',
                            $trip->driver_id
                        );
                    })
                    ->exists();

                if ($busy) {
                    B::fail(
                        'Bus/driver already has an active trip.'
                    );
                }

                $vehicle = DB::table('vehicles')
                    ->find($trip->vehicle_id);

                if (!$vehicle || $vehicle->status !== 'active') {
                    B::fail('Assigned bus is unavailable.');
                }

                $update = [
                    'status' => 'active',
                    'actual_start' => now(),
                    'latitude' => null,
                    'longitude' => null,
                    'location_updated_at' => null,
                ];
            } else {
                if ($trip->status !== 'active') {
                    B::fail('Trip is not active.');
                }

                $update = [
                    'status' => 'completed',
                    'actual_end' => now(),
                    'latitude' => null,
                    'longitude' => null,
                    'location_updated_at' => null,
                ];
            }

            DB::table('trips')
                ->where('id', $id)
                ->update($update + ['updated_at' => now()]);

            B::audit(
                'trip.' . $data['action'],
                "trip:$id"
            );
        }, 3);

        return redirect('/dashboard')->with(
            'success',
            'Trip ' . $data['action'] . ' recorded.'
        );
    }

    public function gps(Request $request, int $id)
    {
        $data = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'required|numeric|min:0|max:100000',
        ]);

        DB::transaction(function () use ($request, $id, $data) {
            $trip = DB::table('trips')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($trip, 404);

            abort_unless(
                $trip->driver_id === $request->user()->id &&
                $trip->status === 'active',
                403
            );

            DB::table('trips')
                ->where('id', $id)
                ->update($data + [
                    'location_updated_at' => now(),
                    'updated_at' => now(),
                ]);
        });

        return response()->json([
            'ok' => true,
            'updated_at' => now()->toIso8601String(),
        ]);
    }

    public function locations()
{
    $query = $this->trips()
        ->where('t.status', 'active')
        ->where('t.is_published', true);

    // Driver website view retains its own assigned buses.
    // Passenger, admin, and public tracking receive the active fleet.
    if (auth()->user()?->role === 'driver') {
        $query->where('t.driver_id', auth()->id());
    }

    $rows = $query->get()->map(function ($trip) {
        $updatedAt = $trip->location_updated_at
            ? \Carbon\Carbon::parse(
                $trip->location_updated_at,
                config('app.timezone')
            )
            : null;

        $age = $updatedAt
            ? max(
                0,
                now()->getTimestamp() - $updatedAt->getTimestamp()
            )
            : null;

        return [
            'id' => $trip->id,
            'unit' => $trip->unit_number,
            'origin' => $trip->origin,
            'destination' => $trip->destination,
            'latitude' => $trip->latitude,
            'longitude' => $trip->longitude,
            'accuracy' => $trip->accuracy,
            'updated_at' => $updatedAt
                ? $updatedAt->toIso8601String()
                : null,
            'age_seconds' => $age,
            'stale' => $age === null
                || $age > (int) config(
                    'transpolink.stale_seconds',
                    120
                ),
        ];
    });

    return response()->json($rows)
        ->header('Cache-Control', 'no-store');
}

    public function advisory(Request $request)
{
    $data = $request->validate([
        'advisory_id' => 'nullable|integer|exists:advisories,id',

        'title' => 'required|string|max:150',
        'body' => 'required|string|max:2000',

        'advisory_type' =>
            'required|in:general,weather,cancellation,delay,route_change',

        'priority' => 'required|in:normal,important,urgent',

        'bus_route_id' =>
            'nullable|integer|exists:bus_routes,id',

        'trip_id' =>
            'nullable|integer|exists:trips,id',

        'starts_at' =>
            'nullable|date_format:Y-m-d\TH:i',

        'ends_at' =>
            'nullable|date_format:Y-m-d\TH:i',

        'intent' => 'required|in:draft,publish',
    ]);

    $timezone = config('app.timezone', 'Asia/Manila');

    $start = !empty($data['starts_at'])
        ? \Carbon\Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $data['starts_at'],
            $timezone
        )->second(0)
        : null;

    $end = !empty($data['ends_at'])
        ? \Carbon\Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $data['ends_at'],
            $timezone
        )->second(0)
        : null;

    if ($end && $end->lte($start ?? now())) {
        throw \Illuminate\Validation\ValidationException::withMessages([
            'ends_at' =>
                'Expiration must be later than the effective time and cannot already be expired.',
        ]);
    }

    /*
     * A selected trip must belong to the selected route.
     */
    $routeId = $data['bus_route_id'] ?? null;
    $tripId = $data['trip_id'] ?? null;

    if ($tripId) {
        $trip = DB::table('trips')->where('id', $tripId)->first();

        if (
            !$routeId ||
            (int) $trip->bus_route_id !== (int) $routeId
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'trip_id' => 'Select a trip belonging to the affected route.',
            ]);
        }
    }

    $draft = $data['intent'] === 'draft';
    $id = $data['advisory_id'] ?? null;

    $values = [
        'title' => trim($data['title']),
        'body' => trim($data['body']),

        'advisory_type' => $data['advisory_type'],
        'priority' => $data['priority'],

        'bus_route_id' => $routeId,
        'trip_id' => $tripId,

        'starts_at' => $start?->toDateTimeString(),
        'ends_at' => $end?->toDateTimeString(),

        'is_draft' => $draft,
        'is_active' => !$draft,

        'updated_at' => now(),
    ];

    if ($id) {
        DB::table('advisories')
            ->where('id', $id)
            ->update($values);
    } else {
        $id = DB::table('advisories')->insertGetId(
            $values + ['created_at' => now()]
        );
    }

    B::audit(
        $draft ? 'advisory.draft_saved' : 'advisory.published',
        "advisory:$id"
    );

    return redirect('/advisories')->with(
        'success',
        $draft
            ? 'Advisory draft saved.'
            : (
                $start && $start->isFuture()
                    ? 'Advisory scheduled.'
                    : 'Advisory published.'
            )
    );
}

public function hideAdvisory(int $id)
{
    abort_unless(
        DB::table('advisories')->where('id', $id)->exists(),
        404
    );

    DB::table('advisories')
        ->where('id', $id)
        ->update([
            'is_active' => false,
            'is_draft' => false,
            'updated_at' => now(),
        ]);

    B::audit('advisory.archived', "advisory:$id");

    return redirect('/advisories')
        ->with('success', 'Advisory archived.');
}

    public function profile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact_number' => [
                'required',
                'regex:/^09[0-9]{9}$/',
            ],
            'current_password' =>
                'nullable|required_with:password|current_password',
            'password' => [
                'nullable',
                'confirmed',
                'max:72',
                Password::min(8)->letters()->numbers(),
            ],
        ]);

        $user = $request->user();
        $user->name = $data['name'];
        $user->contact_number = $data['contact_number'];

        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        B::audit(
            'profile.updated',
            "user:$user->id"
        );

        return back()->with('success', 'Profile updated.');
    }

    public function csv(Request $request)
    {
        $data = $request->validate([
            'from' => 'required|date_format:Y-m-d',
            'to' =>
                'required|date_format:Y-m-d|after_or_equal:from',
        ]);

        $rows = $this->bookings()
            ->whereDate(
                't.scheduled_departure',
                '>=',
                $data['from']
            )
            ->whereDate(
                't.scheduled_departure',
                '<=',
                $data['to']
            )
            ->orderBy('b.id')
            ->get();

        B::audit(
            'report.export',
            'bookings',
            $data['from'] . ' to ' . $data['to']
        );

        return response()->streamDownload(
            function () use ($rows) {
                $file = fopen('php://output', 'w');

                fputcsv($file, [
                    'Reference',
                    'Passenger',
                    'Departure',
                    'Route',
                    'Passengers',
                    'Amount PHP',
                    'Booking status',
                    'Payment status',
                    'Refund status',
                ]);

                foreach ($rows as $booking) {
                    $passengerName =
                        $booking->passenger_name ?:
                        $booking->account_name;

                    $name = preg_match(
                        '/^[=+@\-\t\r]/',
                        $passengerName
                    )
                        ? "'" . $passengerName
                        : $passengerName;

                    fputcsv($file, [
                        $booking->reference,
                        $name,
                        $booking->scheduled_departure,
                        $booking->origin . ' to ' .
                            $booking->destination,
                        $booking->passengers,
                        $booking->amount,
                        (
                            $booking->status === 'pending' &&
                            strtotime(
                                $booking->expires_at
                            ) <= time()
                        )
                            ? 'expired'
                            : $booking->status,
                        $booking->payment_status,
                        $booking->refund_status,
                    ]);
                }

                fclose($file);
            },
            'transpolink-bookings.csv',
            ['Content-Type' => 'text/csv']
        );
    }
}