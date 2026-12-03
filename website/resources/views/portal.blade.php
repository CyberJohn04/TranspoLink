@extends('layout')

@section('content')
@php
$title = match ($page) {
    'overview' => match ($role) {
        'admin' => 'Operations Overview',
        'driver' => 'Driver Dashboard',
        default => 'Good ' .
            (now()->hour < 12
                ? 'morning'
                : (now()->hour < 18 ? 'afternoon' : 'evening')) .
            ', ' .
            (auth()->user()
                ? explode(' ', trim(auth()->user()->name))[0]
                : 'Passenger')
    },
    'trips' => $role === 'driver'
        ? 'My Assigned Trips'
        : ($role === 'admin'
            ? 'Trips & Schedules'
            : 'Find Your Next Trip'),
    'fleet' => 'Fleet & Drivers',
    'drivers' => 'Driver Accounts',
    'bookings' => 'My Bookings',
    'booking' => 'Booking Details',
    'tracking' => 'Live Bus Tracking',
    'advisories' => 'Service Advisories',
    'reports' => 'Reports & Audit Trail',
    'settings' => 'System Settings',
    'profile' => 'Your Profile',
    default => 'TranspoLink'
};

$active = $trips->firstWhere('status', 'active');
$next = $trips->firstWhere('status', 'scheduled');
@endphp

@unless(
    $page === 'booking'
    || ($page === 'bookings' && $role === 'passenger')
    || ($page === 'advisories' && $role === 'admin')
    || ($page === 'profile' && $role === 'passenger')
)
    @if($page === 'tracking' && $role === 'guest')
    @include('partials.guest-tracking-hero')
    @else
        @include('partials.landing-hero')
    @endif
@endunless
@if($page === 'overview' && $role === 'guest')
    @include('partials.about-smtc')
    @include('partials.smtc-features')
@endif

@if($page === 'overview')

    @if($role === 'admin')
        <div class="stats">
            <div class="stat">
                {!! icon('trips') !!}
                <div>Trips Today<strong>{{ $counts['today'] }}</strong></div>
            </div>
            <div class="stat">
                {!! icon('fleet') !!}
                <div>
                    Registered Active Buses
                    <strong>{{ $vehicles->where('status', 'active')->count() }}</strong>
                </div>
            </div>
            <div class="stat orange">
                {!! icon('bookings') !!}
                <div>Pending Bookings<strong>{{ $counts['pending'] }}</strong></div>
            </div>
            <div class="stat orange">
                {!! icon('bookings') !!}
                <div>Payments to Review<strong>{{ $counts['payments'] }}</strong></div>
            </div>
        </div>

        <div class="actions">
            <a href="/portal/trips#create" class="button">+ Create Trip</a>
            <a href="/portal/fleet" class="button outline">Manage fleet</a>
        </div>

        <div class="grid two">
            <section class="card">
                <div class="section-head">
                    <h2>{!! icon('trips') !!} Upcoming Departures</h2>
                    <a href="/portal/trips">View all →</a>
                </div>
                <div class="table-scroll admin-summary-table">
                    <table>
                        <thead><tr><th>Route</th><th>Departure</th><th>Status</th></tr></thead>
                        <tbody>
                        @forelse($trips
                        ->whereIn('status', ['scheduled', 'active'])
                        ->filter(fn($t) =>
                            strtotime($t->scheduled_departure) >=
                            now()->startOfDay()->timestamp
                        )
                        ->take(5) as $t)
                            <tr>
                                <td><a href="/portal/trips"><strong>{{ $t->origin }} → {{ $t->destination }}</strong></a></td>
                                <td>{{ date('M j · g:i A', strtotime($t->scheduled_departure)) }}</td>
                                <td><span class="badge {{ $t->status }}">{{ str_replace('_', ' ', $t->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No trips to display</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card">
                <h2>{!! icon('advisories') !!} Needs Attention</h2>
                <div class="notice warning">
                    <strong>{{ $counts['payments'] }} payments to review</strong>
                    <p>Confirm only after independently checking receipt.</p>
                    <a href="/portal/bookings">Review bookings →</a>
                </div>
                <div class="notice">
                    <strong>
                        {{ $trips
                            ->filter(fn($t) =>
                                $t->status === 'scheduled' &&
                                (!$t->driver_id || !$t->vehicle_id)
                            )->count() }} unassigned trips
                    </strong>
                    <p>Published trips need an active bus and driver.</p>
                </div>
                @include('partials.advisory', [
                    'items' => $advisories->take(1)
                ])
            </section>

            <section class="card">
                <h2>{!! icon('tracking') !!} Live Fleet Map</h2>
                @include('partials.map')
            </section>

            <section class="card">
                <div class="section-head">
                    <h2>Recent Bookings</h2>
                    <a href="/portal/bookings">View all →</a>
                </div>
                <div class="table-scroll admin-summary-table">
                    <table>
                        <thead><tr><th>Booking reference</th><th>Passenger</th><th>Status</th></tr></thead>
                        <tbody>
                        @forelse($bookings->take(5) as $b)
                            <tr>
                                <td><a href="/bookings/{{ $b->id }}"><strong>{{ $b->reference }}</strong></a></td>
                                <td>{{ $b->passenger_name ?: ($b->account_name ?? '—') }}</td>
                                <td><span class="badge {{ $b->status }}">{{ str_replace('_', ' ', $b->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="admin-summary-empty">{!! icon('bookings') !!}<strong>No recent bookings.</strong><p>Bookings will appear here once they are made.</p></div></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

    @elseif($role === 'driver')
        <div class="stats">
            <div class="stat">
                {!! icon('trips') !!}
                <div>
                    Next Departure
                    <strong>
                        {{ $next
                            ? date('g:i A', strtotime($next->scheduled_departure))
                            : '—' }}
                    </strong>
                </div>
            </div>
            <div class="stat">
                {!! icon('fleet') !!}
                <div>
                    Assigned Bus
                    <strong>{{ ($active ?? $next)?->unit_number ?? '—' }}</strong>
                </div>
            </div>
            <div class="stat">
                {!! icon('tracking') !!}
                <div>
                    Today’s Assignments
                    <strong>
                        {{ $trips
                            ->filter(fn($t) =>
                                substr($t->scheduled_departure, 0, 10)
                                === now()->toDateString()
                            )->count() }}
                    </strong>
                </div>
            </div>
            <div class="stat green">
                {!! icon('fleet') !!}
                <div>
                    Trip Status
                    <strong>
                        {{ $active
                            ? 'On the way'
                            : ($next ? 'Scheduled' : 'No trip') }}
                    </strong>
                </div>
            </div>
        </div>

        <div class="grid two">
            <section class="card">
                <h2>{!! icon('trips') !!} Your Assigned Trip</h2>
                @include('partials.trip-list', [
                    'items' => collect(array_filter([$active ?? $next]))
                ])
            </section>

            <section class="card">
                <h2>{!! icon('tracking') !!} Route Map & Location</h2>
                @include('partials.map')

                @if($active)
                    <div class="gps-controls" data-trip="{{ $active->id }}">
                        <p id="gps-status" role="status">
                            GPS is not sharing yet. Allow location access to share.
                        </p>
                        <button class="button full" id="gps-start">
                            Enable GPS sharing
                        </button>
                        <button class="button outline full" id="gps-stop">
                            Pause GPS sharing
                        </button>
                    </div>
                @else
                    <p class="notice">
                        Not sharing — trip has not started.
                    </p>
                @endif

                <small class="muted">
                    Keep this page open and your device awake.
                    Sharing stops when the trip ends.
                </small>
            </section>

            <section class="card">
                <h2>Dispatch Advisories</h2>
                @include('partials.advisory', [
                    'items' => $advisories->take(2)
                ])
            </section>

            <section class="card">
                <h2>Trip Checklist</h2>
                <div class="checklist">
                    <p>✓ Review your bus and departure schedule.</p>
                    <p>✓ Complete the SMTC safety inspection.</p>
                    <p>✓ Allow browser location permission during your active trip.</p>
                    <p>✓ End the trip after arrival to stop location sharing.</p>
                </div>
            </section>
        </div>

  @elseif($role === 'passenger')
    @include('partials.search')

    <div class="grid two">
        <section class="card">
            <div class="section-head">
                <h2>
                    {!! icon('trips') !!}
                    Next Available Trips
                </h2>
                <a href="/schedules">View all →</a>
            </div>

            @include('partials.trip-list', [
                'items' => $trips
                    ->where('status', 'scheduled')
                    ->take(3)
            ])
        </section>

        <section class="card">
            <div class="section-head">
                <h2>
                    {!! icon('tracking') !!}
                    Active Bus Locations
                </h2>
                <a href="/tracking">View live →</a>
            </div>

            @include('partials.map')
        </section>

        <section class="card">
            <div class="section-head">
                <h2>
                    {!! icon('bookings') !!}
                    My Latest Booking
                </h2>
                <a href="/portal/bookings">View all →</a>
            </div>

            @include('partials.booking-list', [
                'items' => $bookings->take(1)
            ])
        </section>

        <section class="card">
            <h2>
                {!! icon('advisories') !!}
                Service Advisory
            </h2>

            @include('partials.advisory', [
                'items' => $advisories->take(2)
            ])
        </section>
    </div>
    @endif

@elseif($page === 'trips')
    @if($role === 'admin')
    @if (session('trip_created'))
    <style>
        #tl-trip-created {
            box-sizing: border-box;
            width: min(400px, calc(100% - 32px));
            max-height: calc(100% - 32px);
            margin: auto;
            padding: 28px 24px 24px;
            border: 0;
            border-radius: 16px;
            background: #fff;
            color: #10213d;
            text-align: center;
            box-shadow: 0 20px 60px rgba(16, 33, 61, .25);
        }

        #tl-trip-created::backdrop {
            background: rgba(16, 33, 61, .62);
        }

        #tl-trip-created .tl-trip-check {
            display: grid;
            place-items: center;
            width: 52px;
            height: 52px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #dcf5e5;
            color: #15803d;
        }

        #tl-trip-created h2 {
            margin: 0 0 8px;
            font-size: 24px;
            line-height: 1.2;
        }

        #tl-trip-created p {
            margin: 0 0 22px;
            color: #475569;
            line-height: 1.5;
        }

        #tl-trip-created button {
            width: 100%;
            min-height: 44px;
            padding: 10px 16px;
            border: 0;
            border-radius: 10px;
            background: #c34b00;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        #tl-trip-created button:hover {
            background: #a83f00;
        }

        #tl-trip-created button:focus-visible {
            outline: 2px solid #10213d;
            outline-offset: 3px;
        }
    </style>

    <dialog id="tl-trip-created"
            aria-labelledby="tl-trip-created-title"
            aria-describedby="tl-trip-created-description">
        <div class="tl-trip-check" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                <path d="m5 12 4 4L19 6"
                      stroke="currentColor" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <h2 id="tl-trip-created-title">Trip created successfully</h2>
        <p id="tl-trip-created-description">
            The new trip has been saved to Trips &amp; Schedules.
        </p>

        <button type="button" autofocus>Done</button>
    </dialog>

    <script>
        (() => {
            const dialog = document.getElementById('tl-trip-created');
            if (!dialog || typeof dialog.showModal !== 'function') return;

            dialog.querySelector('button').addEventListener('click', () => {
                dialog.close();
            });

            dialog.showModal();
        })();
    </script>
@endif
        <section class="card" id="create">
            <h2>Create a Trip</h2>
            <p class="muted">
                Set SMTC-approved fare and slots.
                Arrival time prevents overlapping bus/driver assignments.
            </p>
            @include('partials.trip-form', ['trip' => null])
        </section>

        <section class="card" id="admin-all-trip-schedules">
    <h2>All Trip Schedules</h2>

    @include('partials.trip-list', ['items' => $trips])
</section>
    @elseif($role === 'driver')
        <section class="card">
            @include('partials.trip-list', ['items' => $trips])
        </section>
    @else
        @include('partials.search')
        <section class="card">
            <h2>Available Departures</h2>
            @include('partials.trip-list', ['items' => $trips])
        </section>
    @endif

@elseif($page === 'bookings')
    @if($role === 'passenger')
        <section class="pb-intro" aria-labelledby="pb-page-title">
            <h1 id="pb-page-title">My Bookings</h1>
            <p>Plan your next trip with confidence.</p>
        </section>
        <section class="pb-history" aria-labelledby="pb-history-title">
            <h2 id="pb-history-title">Your Booking History</h2>
            <p>Passenger slots are reserved; physical seat numbers are not assigned.</p>
            @include('partials.passenger-booking-list', ['items' => $bookings])
        </section>
    @else
    <section class="card">
        <h2>
            {{ $role === 'admin'
                ? 'Passenger Bookings'
                : 'Your Booking History' }}
        </h2>
        <p class="muted">
            Passenger slots are reserved; physical seat numbers are not assigned.
        </p>
        @include('partials.booking-list', ['items' => $bookings])
    </section>
    @endif

@elseif($page === 'booking')
                <div style="margin: 0 0 18px;">
    <a class="button"
       href="/bookings/{{ $booking->id }}/passengers">
        View passengers, seats and payment receipt →
    </a>
</div>
    @include('partials.booking-details')


@elseif($page === 'fleet' || $page === 'drivers')
    @if($page === 'fleet')
        <section class="card">
            <h2>Add Bus</h2>
            @include('partials.vehicle-form', ['vehicle' => null])
        </section>

        <section class="card">
            <h2>Registered Fleet</h2>
            @forelse($vehicles as $vehicle)
                <details class="record">
                    <summary>
                        <strong>{{ $vehicle->unit_number }}</strong>
                        <span>
                            {{ $vehicle->plate_number }}
                            · {{ $vehicle->capacity }} slots
                        </span>
                        <span class="badge {{ $vehicle->status }}">
                            {{ $vehicle->status }}
                        </span>
                    </summary>
                    @include('partials.vehicle-form', [
                        'vehicle' => $vehicle
                    ])
                </details>
            @empty
                <div class="empty">
                    No buses yet. Add your actual SMTC bus details above.
                </div>
            @endforelse
        </section>
    @endif

    <section class="card">
        <h2>Create Driver Account</h2>

        <form method="post"
              action="/admin/drivers"
              class="form-grid">
            @csrf

            <label>
                Full name
                <input name="name"
                       required maxlength="255"
                       value="{{ old('name') }}">
            </label>

            <label>
                Email
                <input type="email" name="email"
                       required value="{{ old('email') }}">
            </label>

            <label>
                Mobile number
                <input name="contact_number"
                       required pattern="09[0-9]{9}"
                       placeholder="09XXXXXXXXX"
                       value="{{ old('contact_number') }}">
            </label>

            <label>
                Initial password
                <input name="password" type="password"
                       required minlength="8" maxlength="72"
                       autocomplete="new-password">
            </label>

            <label>
                Confirm password
                <input name="password_confirmation"
                       type="password" required
                       autocomplete="new-password">
            </label>

            <button class="button">Create driver</button>
        </form>

        <p class="muted">
            Drivers can change their password on their Profile page.
        </p>
    </section>

    <section class="card">
        <h2>Driver Accounts</h2>

        @forelse($drivers as $driver)
            <div class="record row">
                <div>
                    <strong>{{ $driver->name }}</strong>
                    <small>
                        {{ $driver->email }}
                        · {{ $driver->contact_number }}
                    </small>
                </div>

                <form method="post"
                      action="/admin/accounts/{{ $driver->id }}">
                    @csrf
                    <input type="hidden" name="status"
                           value="{{ $driver->status === 'active'
                               ? 'inactive'
                               : 'active' }}">
                    <button class="button outline small">
                        {{ $driver->status === 'active'
                            ? 'Deactivate'
                            : 'Activate' }}
                    </button>
                </form>
            </div>
        @empty
            <div class="empty">No driver accounts yet.</div>
        @endforelse
    </section>

@elseif($page === 'tracking')
    @if(in_array($role, ['guest', 'passenger']))
        <section class="tracking-layout" aria-labelledby="tracking-map-title">
            <div class="tracking-map-panel">
                                <div class="tracking-guest-heading">
                    <span class="tracking-heading-icon" aria-hidden="true">
                        {!! icon('tracking') !!}
                    </span>
                    <div>
                        <h2 id="tracking-map-title">Live bus map</h2>
                        <span class="tl-map-subtitle">
                            Updates every 5 seconds
                        </span>
                    </div>
                </div>
                <div class="live-map" aria-label="Active bus location map"></div>
                <div class="map-status" aria-live="polite">Loading active trip locations…</div>
                                <div class="tl-map-legend">
                    <span><i class="tl-dot"></i> Live location</span>
                    <span><i class="tl-dot is-delayed"></i> Last known location</span>
                </div>

                <p class="tracking-note">
                    Bus locations may be delayed when the driver loses connection.
                </p>
            </div>
            <div class="location-list" aria-label="Fleet status"></div>
        </section>
    @else
        <section class="card">
            <h2>{!! icon('tracking') !!} Live Fleet Locations</h2>
            @include('partials.map')
            <p class="muted">
                Only active trips share locations. Old positions are
                labeled stale. Arrival predictions require a routing
                service; no ETA is fabricated.
            </p>

        @if($role === 'driver' && $active)
            <div class="gps-controls" data-trip="{{ $active->id }}">
                <p id="gps-status" role="status">
                    Sharing paused.
                </p>
                <button id="gps-start" class="button">
                    Enable GPS sharing
                </button>
                <button id="gps-stop" class="button outline">
                    Pause GPS sharing
                </button>
            </div>
        @endif
    </section>
    @endif

@elseif($page === 'advisories')

    @if($role === 'admin')
        @include('partials.admin-advisories')
    @else
        <section class="card advisory-announcements">
            <h2 class="advisory-section-title">
                {!! icon('advisories') !!}
                Latest announcements
            </h2>

            @include('partials.advisory', [
                'items' => $advisories
            ])
        </section>
    @endif


@elseif($page === 'reports')
    <div class="stats">
        <div class="stat">
            <div>
                Displayed Bookings
                <strong>{{ $bookings->count() }}</strong>
            </div>
        </div>

        <div class="stat">
            <div>
                Paid Amount (displayed)
                <strong>
                    ₱{{ number_format(
                        $bookings
                            ->where('payment_status', 'paid')
                            ->sum('amount'),
                        2
                    ) }}
                </strong>
            </div>
        </div>

        <div class="stat orange">
            <div>
                Refunded (displayed)
                <strong>
                    ₱{{ number_format(
                        $bookings
                            ->where('refund_status', 'refunded')
                            ->sum('amount'),
                        2
                    ) }}
                </strong>
            </div>
        </div>

        <div class="stat">
            <div>
                No-shows (displayed)
                <strong>
                    {{ $bookings
                        ->where('status', 'no_show')
                        ->count() }}
                </strong>
            </div>
        </div>
    </div>

    <section class="card">
        <h2>Export Booking Report</h2>
        <p class="muted">
            Dashboard lists show up to 150 recent records.
            The date-range CSV includes all matching bookings
            and payment/refund statuses.
        </p>

        <form method="get"
              action="/admin/reports.csv"
              class="form-grid">
            <label>
                From
                <input type="date" name="from" required
                       value="{{ now()->startOfMonth()->toDateString() }}">
            </label>

            <label>
                To
                <input type="date" name="to" required
                       value="{{ now()->toDateString() }}">
            </label>

            <button class="button">Download CSV</button>
        </form>
    </section>

    <section class="card">
        <h2>Recent Audit Activity</h2>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Actor ID</th>
                        <th>Action</th>
                        <th>Subject</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at }}</td>
                            <td>{{ $log->user_id ?? 'System' }}</td>
                            <td>{{ $log->action }}</td>
                            <td>{{ $log->subject }}</td>
                            <td>{{ $log->details }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No activity yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

@elseif($page === 'settings')
    <section class="card">
        <h2>Configured Operating Policies</h2>

        <p class="notice warning">
            These are development defaults. SMTC must approve
            the hold, cutoff, cancellation, no-show and refund
            policies before public operation.
        </p>

        <dl class="detail-grid">
            <div>
                <dt>Payment mode</dt>
                <dd>Manual verification</dd>
            </div>
            <div>
                <dt>Booking hold</dt>
                <dd>{{ config('transpolink.hold_minutes') }} minutes</dd>
            </div>
            <div>
                <dt>Booking / cancellation cutoff</dt>
                <dd>
                    {{ config('transpolink.cutoff_minutes') }}
                    minutes before departure
                </dd>
            </div>
            <div>
                <dt>Stale GPS threshold</dt>
                <dd>{{ config('transpolink.stale_seconds') }} seconds</dd>
            </div>
        </dl>

        <p class="muted">
            The project README explains how to configure these values
            in .env. Automatic online payment is not connected in this release.
        </p>
    </section>

    <section class="card">
        <h2>Passenger Account Access</h2>

        @foreach($users->where('role', 'passenger') as $user)
            <div class="record row">
                <div>
                    <strong>{{ $user->name }}</strong>
                    <small>{{ $user->email }}</small>
                </div>

                <form method="post"
                      action="/admin/accounts/{{ $user->id }}">
                    @csrf

                    <input type="hidden" name="status"
                           value="{{ $user->status === 'active'
                               ? 'inactive'
                               : 'active' }}">

                    <button class="button outline small">
                        {{ $user->status === 'active'
                            ? 'Deactivate'
                            : 'Activate' }}
                    </button>
                </form>
            </div>
        @endforeach
    </section>

@elseif($page === 'profile')
    @if($role === 'passenger')
    <div class="pp-page">
        <div class="pp-heading"><p class="pp-breadcrumb">Account / Profile</p><h1>Your profile</h1><p>Manage your account details and password.</p></div>
        <section class="pp-identity" aria-label="Passenger account">
            <span class="pp-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
            <div><h2>{{ auth()->user()->name }}</h2><p>Passenger account</p></div>
        </section>
        <form method="post" action="/profile" class="pp-form">
            @csrf
            <section class="pp-card">
                <header><span aria-hidden="true">{!! icon('profile') !!}</span><div><h2>Account details</h2><p>Keep your personal information up to date.</p></div></header>
                <label for="pp-name">Full name</label>
                <input id="pp-name" name="name" value="{{ old('name', auth()->user()->name) }}" required maxlength="255" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="pp-name-error" @enderror>
                @error('name') <p class="pp-error" id="pp-name-error">{{ $message }}</p> @enderror
                <label for="pp-mobile">Mobile number</label>
                <input id="pp-mobile" name="contact_number" value="{{ old('contact_number', auth()->user()->contact_number) }}" required pattern="09[0-9]{9}" maxlength="11" placeholder="09XXXXXXXXX" autocomplete="tel" inputmode="tel" @error('contact_number') aria-invalid="true" aria-describedby="pp-mobile-error" @enderror>
                @error('contact_number') <p class="pp-error" id="pp-mobile-error">{{ $message }}</p> @enderror
                <div class="pp-actions"><button type="submit">Save changes</button></div>
            </section>
            <section class="pp-card">
                <header><svg aria-hidden="true" viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg><div><h2>Password &amp; security</h2><p>Leave these fields blank to keep your current password.</p></div></header>
                <label for="pp-current">Current password</label>
                <div class="pp-password"><input id="pp-current" type="password" name="current_password" autocomplete="current-password"><button type="button" data-pp-password="pp-current" aria-label="Show current password" aria-pressed="false"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" style="display:block" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/><path data-pp-eye-slash d="M3 3l18 18"/></svg></button></div>
                @error('current_password') <p class="pp-error">{{ $message }}</p> @enderror
                <label for="pp-password">New password</label>
                <div class="pp-password"><input id="pp-password" type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password"><button type="button" data-pp-password="pp-password" aria-label="Show new password" aria-pressed="false"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" style="display:block" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/><path data-pp-eye-slash d="M3 3l18 18"/></svg></button></div>
                @error('password') <p class="pp-error">{{ $message }}</p> @enderror
                <label for="pp-confirm">Confirm new password</label>
                <div class="pp-password"><input id="pp-confirm" type="password" name="password_confirmation" maxlength="72" autocomplete="new-password"><button type="button" data-pp-password="pp-confirm" aria-label="Show confirm password" aria-pressed="false"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" style="display:block" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/><path data-pp-eye-slash d="M3 3l18 18"/></svg></button></div>
                <p class="pp-hint">Use at least 8 characters, including letters and numbers.</p>
                <div class="pp-actions"><button type="submit">Update password</button></div>
            </section>
        </form>
        <p class="pp-notice">Your password is kept private. Never share it with anyone.</p>
    </div>
    <script>
    (() => {
        document.querySelectorAll('[data-pp-password]').forEach(button => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.ppPassword);
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                button.querySelector('[data-pp-eye-slash]').style.display = show ? 'none' : '';
                button.setAttribute('aria-pressed', String(show));
                button.setAttribute('aria-label', (show ? 'Hide ' : 'Show ') + document.querySelector('label[for="' + input.id + '"]').textContent.toLowerCase());
            });
        });
    })();
    </script>
    @else
    <section class="card">
        <h2>Account Details</h2>

        <form method="post"
              action="/profile"
              class="form-grid">
            @csrf

            <label>
                Full name
                <input name="name"
                       value="{{ old(
                           'name',
                           auth()->user()->name
                       ) }}"
                       required maxlength="255">
            </label>

            <label>
                Mobile number
                <input name="contact_number"
                       value="{{ old(
                           'contact_number',
                           auth()->user()->contact_number
                       ) }}"
                       required pattern="09[0-9]{9}"
                       placeholder="09XXXXXXXXX">
            </label>

            <label>
                Current password (to change password)
                <input type="password"
                       name="current_password"
                       autocomplete="current-password">
            </label>

            <label>
                New password (optional)
                <input type="password"
                       name="password"
                       minlength="8" maxlength="72"
                       autocomplete="new-password">
            </label>

            <label>
                Confirm new password
                <input type="password"
                       name="password_confirmation"
                       autocomplete="new-password">
            </label>

            <button class="button">Save profile</button>
        </form>

        <form method="post" action="/logout">
            @csrf
            <button class="button outline">Sign out</button>
        </form>
    </section>
    @endif
@endif

@if($page === 'overview' && $role === 'guest')
    @include('partials.smtc-footer')
@endif

@endsection
