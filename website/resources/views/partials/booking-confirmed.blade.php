@php
    $bpJson = \Illuminate\Support\Facades\DB::table('booking_manifests')
        ->where('booking_id', $booking->id)
        ->value('passengers_json');

    $bpDecoded = json_decode($bpJson ?? '[]', true);

    $bpMembers = is_array($bpDecoded)
        ? array_values(array_filter($bpDecoded, 'is_array'))
        : [];

    $bpDemo = \App\Http\Controllers\BookingPassController::isDemo($booking);

    $bpPaid = ($booking->payment_status ?? '') === 'paid';

    $bpChecked = ($booking->status ?? '') === 'checked_in';

    $bpConfirmed = in_array(
        $booking->status ?? '',
        ['confirmed', 'checked_in'],
        true
    );

    $bpShowConfirmed = $bpPaid && $bpConfirmed;

    $bpCanPass = $bpShowConfirmed && !$bpDemo;

    $bpContact = !empty($booking->passenger_name)
        ? $booking->passenger_name
        : ($booking->account_name ?? 'Passenger');

    $bpDeparture = !empty($booking->scheduled_departure)
        ? date('d M Y · g:i A', strtotime($booking->scheduled_departure))
        : '—';

    $bpPassUrl = url('/bookings/' . $booking->id . '/pass');

    $bpStatusTitle = $bpShowConfirmed
        ? ($bpChecked ? 'Checked in' : 'Booking confirmed')
        : 'Booking needs review';

    $bpStatusText = $bpShowConfirmed
        ? ($bpChecked
            ? 'Check-in has been recorded for this booking.'
            : ($bpDemo
                ? 'Your booking has completed the payment testing flow.'
                : 'Your payment is verified. Your seat is reserved.'))
        : 'Contact SMTC to verify the payment and booking status.';

    $bpPaymentLabel = $bpPaid
        ? ($bpDemo ? 'Payment completed' : 'Paid')
        : 'Under review';
@endphp

<style>
    .smtc-confirmed {
        --sc-navy: #102947;
        --sc-orange: #ec6900;
        --sc-border: #dce3ec;
        --sc-muted: #596a7e;
        width: 100%;
        min-width: 0;
        padding-bottom: 12px;
        color: var(--sc-navy);
    }

    .smtc-confirmed,
    .smtc-confirmed * {
        box-sizing: border-box;
    }

    .smtc-confirmed .sc-back {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        margin-bottom: 12px;
        color: var(--sc-navy);
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .smtc-confirmed .sc-title {
        margin: 0 0 8px;
        color: var(--sc-navy);
        font-size: clamp(27px, 3vw, 38px);
        font-weight: 800;
        line-height: 1.2;
    }

    .smtc-confirmed .sc-reference {
        margin: 0 0 24px;
        color: var(--sc-muted);
        font-size: 15px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .smtc-confirmed .sc-reference strong {
        color: var(--sc-navy);
    }

    .smtc-confirmed .sc-status {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 20px;
        padding: 24px;
        border: 1px solid #b9e4c5;
        border-radius: 16px;
        background: #e9f8ed;
    }

    .smtc-confirmed .sc-status.sc-warning {
        border-color: #efd5a4;
        background: #fff6e6;
    }

    .smtc-confirmed .sc-symbol {
        display: grid;
        flex: 0 0 48px;
        place-items: center;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #21883c;
        color: #fff;
        font-size: 28px;
        font-weight: 800;
    }

    .smtc-confirmed .sc-warning .sc-symbol {
        background: #a65c00;
    }

    .smtc-confirmed .sc-status-copy {
        flex: 1;
        min-width: 0;
    }

    .smtc-confirmed .sc-status h2,
    .smtc-confirmed .sc-ready h2 {
        margin: 0 0 6px;
        color: var(--sc-navy);
        font-size: clamp(20px, 2.2vw, 27px);
        font-weight: 800;
        line-height: 1.25;
    }

    .smtc-confirmed .sc-status p,
    .smtc-confirmed .sc-ready p {
        margin: 0;
        font-size: 15px;
        line-height: 1.6;
    }

    .smtc-confirmed .sc-badge {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        padding: 7px 16px;
        border-radius: 999px;
        background: #d9f2df;
        color: #16652b;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.3;
        text-align: center;
    }

    .smtc-confirmed .sc-warning .sc-badge {
        background: #ffe5b3;
        color: #814500;
    }

    .smtc-confirmed .sc-testing-note {
        display: block;
        margin-top: 7px;
        color: var(--sc-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .smtc-confirmed .sc-ready {
        display: grid;
        grid-template-columns: 64px minmax(0, 1fr) auto;
        align-items: center;
        gap: 22px;
        margin-bottom: 22px;
        padding: 26px;
        border: 1px solid var(--sc-border);
        border-left: 7px solid var(--sc-orange);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(16, 41, 71, .06);
    }

    .smtc-confirmed .sc-ticket {
        display: grid;
        place-items: center;
        width: 64px;
        height: 64px;
        border-radius: 14px;
        background: #fff0e2;
        color: var(--sc-orange);
    }

    .smtc-confirmed .sc-ticket svg {
        width: 38px;
        height: 38px;
    }

    .smtc-confirmed .sc-ready-copy {
        min-width: 0;
    }

    .smtc-confirmed .sc-ready small {
        display: block;
        margin-top: 5px;
        color: var(--sc-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .smtc-confirmed .sc-actions {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        min-width: 230px;
    }

    .smtc-confirmed .sc-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        width: 100%;
        min-height: 50px;
        margin: 0;
        padding: 13px 20px;
        border: 1px solid #d85c00;
        border-radius: 10px;
        background: var(--sc-orange);
        color: #fff;
        font-family: inherit;
        font-size: 16px;
        font-weight: 800;
        line-height: 1.4;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
    }

    .smtc-confirmed a.sc-primary:hover {
        background: #d85c00;
    }

    .smtc-confirmed .sc-disabled:disabled {
        background: var(--sc-orange);
        color: #fff;
        opacity: .65;
        cursor: not-allowed;
    }

    .smtc-confirmed .sc-print {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 44px;
        color: var(--sc-navy);
        font-size: 14px;
        line-height: 1.5;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .smtc-confirmed .sc-print svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .smtc-confirmed .sc-print-disabled {
        color: #68778a;
        text-decoration: none;
    }

    .smtc-confirmed .sc-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
        align-items: start;
        gap: 22px;
    }

    .smtc-confirmed .sc-card {
        min-width: 0;
        padding: 25px;
        border: 1px solid var(--sc-border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(16, 41, 71, .04);
    }

    .smtc-confirmed .sc-card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .smtc-confirmed .sc-heading-label {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .smtc-confirmed .sc-heading-label svg {
        flex: 0 0 25px;
        width: 25px;
        height: 25px;
        color: var(--sc-navy);
    }

    .smtc-confirmed .sc-card-heading h2 {
        margin: 0;
        color: var(--sc-navy);
        font-size: 22px;
        font-weight: 800;
        line-height: 1.35;
    }

    .smtc-confirmed .sc-facts {
        margin: 0;
    }

    .smtc-confirmed .sc-row {
        display: grid;
        grid-template-columns: minmax(110px, .7fr) minmax(0, 1.3fr);
        align-items: start;
        gap: 14px;
        padding: 13px 0;
        border-bottom: 1px solid #e5eaf0;
    }

    .smtc-confirmed .sc-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .smtc-confirmed .sc-row dt {
        margin: 0;
        color: var(--sc-muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .smtc-confirmed .sc-row dd {
        min-width: 0;
        margin: 0;
        color: var(--sc-navy);
        font-size: 14px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .smtc-confirmed .sc-row dd.sc-total {
        color: var(--sc-orange);
        font-size: 30px;
        font-weight: 800;
        line-height: 1.2;
    }

    .smtc-confirmed .sc-verified {
        color: #197233;
    }

    .smtc-confirmed .sc-person-meta {
        display: block;
        margin-top: 3px;
        color: var(--sc-muted);
        font-size: 13px;
        font-weight: 400;
    }

    .smtc-confirmed .sc-person-check {
        display: block;
        margin-top: 4px;
        color: #197233;
        font-size: 12px;
        font-weight: 600;
    }

    .smtc-confirmed .sc-links {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 28px;
        margin-top: 18px;
    }

    .smtc-confirmed .sc-links a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 44px;
        color: var(--sc-navy);
        font-size: 14px;
        line-height: 1.5;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .smtc-confirmed .sc-links svg {
        flex: 0 0 20px;
        width: 20px;
        height: 20px;
    }

    .smtc-confirmed a:focus-visible,
    .smtc-confirmed button:focus-visible {
        outline: 3px solid #2363bf;
        outline-offset: 4px;
    }

    @media (max-width: 1000px) {
        .smtc-confirmed .sc-ready {
            grid-template-columns: 56px minmax(0, 1fr);
        }

        .smtc-confirmed .sc-ticket {
            width: 56px;
            height: 56px;
        }

        .smtc-confirmed .sc-actions {
            grid-column: 1 / -1;
            width: 100%;
            min-width: 0;
        }

        .smtc-confirmed .sc-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 600px) {
        .smtc-confirmed .sc-reference {
            margin-bottom: 18px;
            font-size: 13px;
        }

        .smtc-confirmed .sc-status {
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px;
            border-radius: 13px;
        }

        .smtc-confirmed .sc-symbol {
            flex-basis: 36px;
            width: 36px;
            height: 36px;
            font-size: 23px;
        }

        .smtc-confirmed .sc-status-copy {
            flex-basis: calc(100% - 48px);
        }

        .smtc-confirmed .sc-status > .sc-badge {
            margin-left: 48px;
        }

        .smtc-confirmed .sc-status p,
        .smtc-confirmed .sc-ready p {
            font-size: 14px;
        }

        .smtc-confirmed .sc-ready {
            gap: 14px;
            padding: 18px;
            border-left-width: 5px;
            border-radius: 13px;
        }

        .smtc-confirmed .sc-ready h2 {
            font-size: 20px;
        }

        .smtc-confirmed .sc-card {
            padding: 18px;
            border-radius: 13px;
        }

        .smtc-confirmed .sc-card-heading {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .smtc-confirmed .sc-card-heading h2 {
            font-size: 20px;
        }

        .smtc-confirmed .sc-row {
            grid-template-columns: minmax(90px, .8fr) minmax(0, 1.2fr);
            gap: 12px;
            padding: 12px 0;
        }

        .smtc-confirmed .sc-row dt,
        .smtc-confirmed .sc-row dd {
            font-size: 13px;
        }

        .smtc-confirmed .sc-row dd.sc-total {
            font-size: 27px;
        }

        .smtc-confirmed .sc-links {
            flex-direction: column;
            gap: 0;
        }
    }

    @media (max-width: 360px) {
        .smtc-confirmed .sc-row {
            grid-template-columns: minmax(0, 1fr);
            gap: 3px;
        }

        .smtc-confirmed .sc-ready {
            grid-template-columns: minmax(0, 1fr);
        }

        .smtc-confirmed .sc-actions {
            grid-column: auto;
        }
    }
</style>

<div class="smtc-confirmed">
    <a class="sc-back" href="{{ url('/portal/bookings') }}">
        ← Back to My Bookings
    </a>

    <h1 class="sc-title">Booking details</h1>

    <p class="sc-reference">
        Booking reference:
        <strong>{{ $booking->reference }}</strong>
    </p>

    <section
        class="sc-status {{ $bpShowConfirmed ? '' : 'sc-warning' }}"
        aria-label="Booking status"
    >
        <span class="sc-symbol" aria-hidden="true">
            {{ $bpShowConfirmed ? '✓' : '!' }}
        </span>

        <div class="sc-status-copy">
            <h2>{{ $bpStatusTitle }}</h2>

            <p>{{ $bpStatusText }}</p>

            @if($bpDemo)
                <small class="sc-testing-note">
                    Payment testing · No actual charge or boarding entitlement.
                </small>
            @endif
        </div>

        <span class="sc-badge">
            {{ $bpPaymentLabel }}
        </span>
    </section>

    @if($bpShowConfirmed)
        <section class="sc-ready" aria-label="Booking pass">
            <div class="sc-ticket" aria-hidden="true">
                <svg
                    viewBox="0 0 48 48"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.6"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M7 12h34v9a4 4 0 0 0 0 8v7H7v-7a4 4 0 0 0 0-8z"/>
                    <path d="M29 13v4m0 5v4m0 5v4"/>
                </svg>
            </div>

            <div class="sc-ready-copy">
                <h2>
                    {{ $bpDemo
                        ? 'Your booking pass'
                        : ($bpChecked
                            ? 'Your boarding record'
                            : 'Your booking pass is ready') }}
                </h2>

                <p>
                    {{ $bpDemo
                        ? 'Boarding passes become available after a verified live payment.'
                        : ($bpChecked
                            ? 'Your recorded check-in is available on your pass.'
                            : 'Present your pass to SMTC staff at the terminal.') }}
                </p>

                <small>
                    {{ $bpChecked
                        ? 'A checked-in pass cannot be used for another passenger.'
                        : 'Staff will verify each passenger before check-in.' }}
                </small>
            </div>

            <div class="sc-actions">
                @if($bpCanPass)
                    <a class="sc-primary" href="{{ $bpPassUrl }}">
                        View Booking Pass
                        <span aria-hidden="true">→</span>
                    </a>

                    <a class="sc-print" href="{{ $bpPassUrl }}?print=1">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M6 9V3h12v6"/>
                            <path d="M6 17H4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2"/>
                            <path d="M6 14h12v7H6z"/>
                            <path d="M18 12h.01"/>
                        </svg>

                        Print pass
                    </a>
                @else
                    <button
                        class="sc-primary sc-disabled"
                        type="button"
                        disabled
                    >
                        View Booking Pass
                        <span aria-hidden="true">→</span>
                    </button>

                    <span class="sc-print sc-print-disabled">
                        Print pass
                    </span>
                @endif
            </div>
        </section>
    @endif

    <div class="sc-grid">
        <section class="sc-card">
            <div class="sc-card-heading">
                <div class="sc-heading-label">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <rect x="5" y="3" width="14" height="16" rx="3"/>
                        <path d="M5 10h14M8 19v2m8-2v2M9 6h6"/>
                        <path d="M8 14h.01M16 14h.01"/>
                    </svg>

                    <h2>Trip information</h2>
                </div>
            </div>

            <dl class="sc-facts">
                <div class="sc-row">
                    <dt>Route</dt>

                    <dd>
                        {{ $booking->origin }}
                        →
                        {{ $booking->destination }}
                    </dd>
                </div>

                <div class="sc-row">
                    <dt>Departure</dt>
                    <dd>{{ $bpDeparture }}</dd>
                </div>

                <div class="sc-row">
                    <dt>Booking contact</dt>
                    <dd>{{ $bpContact }}</dd>
                </div>

                <div class="sc-row">
                    <dt>Passengers</dt>
                    <dd>{{ $booking->passengers }}</dd>
                </div>

                @foreach($bpMembers as $person)
                    <div class="sc-row">
                        <dt>Passenger / Seat</dt>

                        <dd>
                            {{ $person['name'] ?? 'Passenger' }}

                            <span class="sc-person-meta">
                                Seat {{ $person['seat'] ?? '—' }}
                                ·
                                {{ ucfirst($person['fare_type'] ?? 'regular') }}
                            </span>

                            @if(!empty($person['bp_checked_at']))
                                <span class="sc-person-check">
                                    ✓ Checked in
                                    {{
                                        date(
                                            'M j, g:i A',
                                            strtotime($person['bp_checked_at'])
                                        )
                                    }}
                                </span>
                            @elseif($bpChecked)
                                <span class="sc-person-check">
                                    ✓ Check-in recorded by SMTC
                                </span>
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="sc-card">
            <div class="sc-card-heading">
                <div class="sc-heading-label">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <rect x="3" y="5" width="18" height="14" rx="3"/>
                        <path d="M3 10h18M7 15h4"/>
                    </svg>

                    <h2>Payment summary</h2>
                </div>

                <span class="sc-badge">
                    {{ $bpPaymentLabel }}
                </span>
            </div>

            <dl class="sc-facts">
                <div class="sc-row">
                    <dt>Booking total</dt>

                    <dd class="sc-total">
                        ₱{{ number_format((float) $booking->amount, 2) }}
                    </dd>
                </div>

                <div class="sc-row">
                    <dt>Payment method</dt>

                    <dd>
                        {{ $booking->payment_method ?? '—' }}
                    </dd>
                </div>

                <div class="sc-row">
                    <dt>Transaction reference</dt>

                    <dd>
                        {{ $booking->payment_reference ?? '—' }}
                    </dd>
                </div>

                <div class="sc-row">
                    <dt>Payment verification</dt>

                    <dd>
                        @if($bpDemo)
                            <span class="sc-verified">
                                ✓ Verified
                            </span>
                        @elseif($bpCanPass)
                            <span class="sc-verified">
                                ✓ Verified by SMTC
                            </span>
                        @else
                            Requires SMTC review
                        @endif
                    </dd>
                </div>
            </dl>
        </section>
    </div>

    <div class="sc-links">
        <a href="{{ url('/bookings/' . $booking->id . '/passengers') }}">
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                <path d="M14 3v6h6M8 13h8M8 17h6"/>
            </svg>

            View passenger details / submitted proof
        </a>

        <a href="{{ url('/advisories') }}">
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M4 10v4h4l9 5V5l-9 5z"/>
                <path d="M8 14l2 7H7l-2-7M20 9v6"/>
            </svg>

            SMTC service updates
        </a>
    </div>
</div>