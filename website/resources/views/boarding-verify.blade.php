@extends('booking-pass-shell')

@section('title', 'Boarding verification')

@section('content')
<h1>Passenger verification</h1>

<p class="bp-subtitle">
    Signed-in staff:
    {{ auth()->user()->name }}

    ·
    {{ ucfirst(auth()->user()->role) }}
</p>

<section
    class="bp-status {{
        $used
            ? 'bp-warning'
            : ($valid ? 'bp-good' : 'bp-bad')
    }}"
>
    <span class="bp-status-symbol" aria-hidden="true">
        {{ $used ? '!' : ($valid ? '✓' : '×') }}
    </span>

    <div>
        <h2>
            {{
                $used
                    ? 'Already checked in'
                    : (
                        $valid
                            ? 'Verified · Paid'
                            : 'Not valid for boarding'
                    )
            }}
        </h2>

        <p>
            {{
                $used
                    ? 'Do not check this passenger in again.'
                    : (
                        $valid
                            ? 'Match the passenger name and trip before checking in.'
                            : 'The booking or trip is closed, cancelled, unpaid or a test transaction.'
                    )
            }}
        </p>
    </div>
</section>

<section class="bp-card">
    <h2>{{ $person['name'] ?? 'Passenger' }}</h2>

    <dl class="bp-facts">
        <div>
            <dt>Booking reference</dt>
            <dd>{{ $booking->reference }}</dd>
        </div>

        <div>
            <dt>Route</dt>

            <dd>
                {{ $booking->origin }}
                →
                {{ $booking->destination }}
            </dd>
        </div>

        <div>
            <dt>Departure</dt>

            <dd>
                {{
                    date(
                        'd M Y · g:i A',
                        strtotime($booking->scheduled_departure)
                    )
                }}
            </dd>
        </div>

        <div>
            <dt>Seat</dt>

            <dd>
                <span class="bp-seat">
                    {{ $person['seat'] ?? '—' }}
                </span>
            </dd>
        </div>

        @if(!empty($person['bp_checked_at']))
            <div>
                <dt>Check-in recorded</dt>

                <dd>
                    {{
                        date(
                            'd M Y · g:i A',
                            strtotime($person['bp_checked_at'])
                        )
                    }}
                </dd>
            </div>
        @endif
    </dl>

    @if($valid && $windowOpen)
        <form
            method="post"
            action="{{ $verificationUrl }}"
            data-bp-confirm="Record this passenger's check-in?"
        >
            @csrf

            <label class="bp-check">
                <input
                    type="checkbox"
                    name="identity_verified"
                    value="1"
                    required
                >

                <span>
                    I matched the passenger name,
                    seat and trip details.
                </span>
            </label>

            <button class="bp-primary" type="submit">
                Check In Passenger
            </button>
        </form>
    @elseif($valid)
        <p class="bp-message bp-warning">
            Check-in opens two hours before departure
            and closes at the scheduled arrival
            or when the trip closes.

            Payment verification does not override
            the boarding window.
        </p>
    @endif
</section>

<p class="bp-subtitle">
    Scanning only verifies the pass.
    Check-in is recorded only after the staff action succeeds.
</p>
@endsection