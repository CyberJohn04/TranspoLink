@php
    $driverActive = $trips->firstWhere('status', 'active');

    $driverNext = $trips->firstWhere('status', 'scheduled');

    $driverTrip = $driverActive ?? $driverNext;

    $driverToday = $trips->filter(
        fn($trip) =>
            substr($trip->scheduled_departure, 0, 10)
            === now()->toDateString()
    )->count();
@endphp

<section
    class="hero driver-hero"
    aria-labelledby="driver-welcome"
>
    <div class="driver-hero-copy">
        <span class="eyebrow">
            TRANSPOLINK BY SMTC
        </span>

        <h1 id="driver-welcome">
            Your journey<br>
            starts here.
        </h1>

        <p>
            Drive safely. Keep our community moving.
        </p>

        <small>
            {{ now()->format('D, M j, Y') }}
        </small>
    </div>

    <div class="hero-art" aria-hidden="true">
        <div class="hero-bus"></div>

        <span>
            Moving People.<br>
            Connecting Leyte.
        </span>
    </div>
</section>

<div
    class="stats driver-stats"
    aria-label="Your trip summary"
>
    <div class="stat">
        <svg
            class="icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            aria-hidden="true"
        >
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 6v6l4 2"/>
        </svg>

        <div>
            {{ $driverActive ? 'Trip Departure' : 'Next Departure' }}

            <strong>
                {{
                    $driverTrip
                        ? date(
                            'g:i A',
                            strtotime($driverTrip->scheduled_departure)
                        )
                        : '—'
                }}
            </strong>
        </div>
    </div>

    <div class="stat">
        {!! icon('fleet') !!}

        <div>
            Assigned Bus

            <strong>
                {{ $driverTrip?->unit_number ?? '—' }}
            </strong>
        </div>
    </div>

    <div class="stat">
        {!! icon('tracking') !!}

        <div>
            Today’s Trips

            <strong>
                {{ $driverToday }}
            </strong>
        </div>
    </div>

    <div class="stat green">
        {!! icon('fleet') !!}

        <div>
            Trip Status

            <strong>
                {{
                    $driverActive
                        ? 'On the way'
                        : ($driverNext ? 'Scheduled' : 'No trip')
                }}
            </strong>
        </div>
    </div>
</div>

<div class="driver-dashboard-grid">

    <section class="card driver-assigned">
        <div class="section-head">
            <h2>
                {!! icon('trips') !!}
                Your Assigned Trip
            </h2>

            <a href="/portal/trips">
                View trips
                <span aria-hidden="true">→</span>
            </a>
        </div>

        @if($driverTrip)
            <article class="trip-card">
                <div class="trip-top">
                    <div>
                        <strong class="departure">
                            {{
                                date(
                                    'g:i A',
                                    strtotime(
                                        $driverTrip->scheduled_departure
                                    )
                                )
                            }}
                        </strong>

                        <small>
                            {{
                                date(
                                    'D, M j, Y',
                                    strtotime(
                                        $driverTrip->scheduled_departure
                                    )
                                )
                            }}
                        </small>
                    </div>

                    <div class="trip-route">
                        <strong>
                            {{ $driverTrip->origin }}
                        </strong>

                        <span
                            class="route-connector"
                            aria-hidden="true"
                        ></span>

                        <strong>
                            {{ $driverTrip->destination }}
                        </strong>
                    </div>

                    <div class="fare">
                        <small>Regular fare</small>

                        <strong>
                            ₱{{ number_format($driverTrip->fare, 2) }}
                        </strong>
                    </div>
                </div>

                <div class="trip-bottom">
                    <span>
                        {!! icon('fleet') !!}
                        Bus {{ $driverTrip->unit_number ?? 'Unassigned' }}
                    </span>

                    <span>
                        {{ $driverTrip->available }} slots available
                    </span>

                    <span class="badge {{ $driverTrip->status }}">
                        {{ $driverTrip->status }}
                    </span>
                </div>

                <p class="driver-capacity">
                    Booking capacity
                    {{ $driverTrip->booking_capacity }}
                </p>

                <form
                    method="post"
                    action="/driver/trips/{{ $driverTrip->id }}/action"

                    data-trip-action="{{
                        $driverTrip->status === 'active'
                            ? 'end'
                            : 'start'
                    }}"

                    data-trip-id="{{ $driverTrip->id }}"

                    data-confirm="{{
                        $driverTrip->status === 'active'
                            ? 'End trip and stop GPS sharing?'
                            : 'Start this assigned trip?'
                    }}"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="action"

                        value="{{
                            $driverTrip->status === 'active'
                                ? 'end'
                                : 'start'
                        }}"
                    >

                    <button
                        class="button full {{
                            $driverTrip->status === 'active'
                                ? 'orange'
                                : ''
                        }}"
                        type="submit"
                    >
                        <span
                            class="driver-action-icon {{
                                $driverTrip->status === 'active'
                                    ? 'is-stop'
                                    : 'is-play'
                            }}"
                            aria-hidden="true"
                        ></span>

                        {{
                            $driverTrip->status === 'active'
                                ? 'End Trip'
                                : 'Start Trip'
                        }}
                    </button>
                </form>
            </article>
        @else
            <div class="empty">
                {!! icon('trips') !!}

                <strong>No upcoming assignment</strong>

                <p>
                    Your next assigned trip will appear here.
                    Check My Trips for your trip history.
                </p>

                <a
                    class="button outline small"
                    href="/portal/trips"
                >
                    View My Trips
                </a>
            </div>
        @endif
    </section>

    <section class="card driver-location">
        <div class="section-head">
            <h2>
                {!! icon('tracking') !!}
                Route Map &amp; Location
            </h2>

            <a href="/tracking">
                View live
                <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="driver-map-wrap">
            @include('partials.map')
        </div>

        @if($driverActive)
            <div
                class="gps-controls driver-gps"
                data-trip="{{ $driverActive->id }}"
                data-gps-state="paused"
            >
                <p id="gps-status" role="status">
                    GPS sharing is paused.
                    Enable sharing for this active trip.
                </p>

                <div class="driver-gps-actions">
                    <button
                        class="button small"
                        id="gps-start"
                        type="button"
                    >
                        Enable GPS sharing
                    </button>

                    <button
                        class="button outline small"
                        id="gps-stop"
                        type="button"
                        hidden
                    >
                        Pause sharing
                    </button>
                </div>
            </div>
        @else
            <div class="driver-gps-idle">
                {!! icon('tracking') !!}

                <span>
                    {{
                        $driverNext
                            ? 'Start your assigned trip to enable GPS sharing.'
                            : 'Location sharing is off. No active trip.'
                    }}
                </span>
            </div>
        @endif

        <small class="driver-location-help">
            Keep this page open and your device awake while sharing.
            Sharing stops when the trip ends.
        </small>
    </section>

    <section class="card driver-advisories">
        <div class="section-head">
            <h2>
                {!! icon('advisories') !!}
                Dispatch Advisories
            </h2>

            <a href="/advisories">
                View all
                <span aria-hidden="true">→</span>
            </a>
        </div>

        @include(
            'partials.advisory',
            ['items' => $advisories->take(2)]
        )
    </section>

    <section class="card driver-checklist">
        <div class="section-head">
            <h2>
                {!! icon('bookings') !!}
                Trip Checklist
            </h2>
        </div>

        <div class="driver-check-items">
            <label>
                <input type="checkbox">
                <span>Review your assigned trip.</span>
            </label>

            <label>
                <input type="checkbox">
                <span>Complete the SMTC safety inspection.</span>
            </label>

            <label>
                <input type="checkbox">
                <span>Allow location during your active trip.</span>
            </label>

            <label>
                <input type="checkbox">
                <span>End the trip after arrival.</span>
            </label>
        </div>

        <small class="driver-check-help">
            Personal reminders for this page;
            not saved as inspection records.
        </small>
    </section>

</div>