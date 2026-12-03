<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Confirm booking · TranspoLink by SMTC</title>

    <link rel="icon" href="/assets/smtc-favicon-v3.png">
    <link rel="stylesheet" href="/assets/booking-flow.css?v=5">

    <style>
        .bc-page {
            width: min(1260px, calc(100% - 48px));
            margin: 22px auto 64px;
            color: #142647;
        }

        .bc-page,
        .bc-page * {
            box-sizing: border-box;
        }

        .bc-progress {
            display: flex;
            align-items: center;
            gap: 24px;
            min-height: 76px;
            padding: 18px 28px;
            border: 1px solid #e3e5e8;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 5px 16px rgb(16 28 54 / 9%);
        }

        .bc-back {
            flex: none;
            color: #1557c3;
            font-weight: 700;
            text-decoration: none;
        }

        .bc-steps {
            display: flex;
            flex: 1;
            align-items: center;
            justify-content: space-around;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .bc-steps li {
            display: flex;
            align-items: center;
            gap: 9px;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 700;
        }

        .bc-steps .bc-dot {
            display: grid;
            flex: none;
            place-items: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #123264;
            color: #fff;
            font-weight: 800;
        }

        .bc-steps li.current .bc-dot {
            background: #e3640a;
        }

        .bc-steps li.current {
            color: #d75608;
        }

        .bc-caption {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin: 23px 8px 11px;
        }

        .bc-caption h1 {
            margin: 0;
            color: #9f3008;
            font-size: 17px;
            font-weight: 750;
        }

        .bc-timer {
            color: #174aab;
            font-size: 15px;
            font-weight: 800;
            white-space: nowrap;
        }

        .bc-card {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 0;
            padding: 30px 22px;
            border: 1px solid #e2e4e8;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 7px 20px rgb(16 28 54 / 10%);
        }

        .bc-left {
            min-width: 0;
            padding: 0 24px 0 0;
        }

        .bc-right {
            min-width: 0;
            padding: 0 0 0 24px;
            border-left: 1px solid #d6d9df;
        }

        .bc-card h2 {
            margin: 0 0 29px;
            color: #101c35;
            font-size: clamp(21px, 2vw, 27px);
            line-height: 1.2;
        }

        .bc-route {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 112px minmax(0, 1fr);
            align-items: center;
            gap: 6px;
            margin: 40px 0 50px;
        }

        .bc-place {
            min-width: 0;
        }

        .bc-place:last-child {
            text-align: right;
        }

        .bc-place small {
            display: block;
            margin-bottom: 4px;
            color: #6e7787;
            font-size: 11px;
            text-transform: uppercase;
        }

        .bc-place strong {
            color: #112749;
            font-size: 28px;
            line-height: 1;
        }

        .bc-route svg {
            display: block;
            width: 100%;
            height: 30px;
            color: #1b2c48;
        }

        .bc-facts {
            display: grid;
            gap: 11px;
            margin: 0;
        }

        .bc-facts div {
            display: grid;
            grid-template-columns: 155px minmax(0, 1fr);
            gap: 12px;
            align-items: start;
        }

        .bc-facts dt {
            color: #647188;
            font-size: 13px;
        }

        .bc-facts dd {
            margin: 0;
            color: #142647;
            font-size: 13px;
            font-weight: 700;
            text-align: right;
        }

        .bc-seat-title {
            margin: 22px 0 9px;
            color: #192a46;
            font-size: 14px;
            font-weight: 800;
        }

        .bc-seat-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .bc-seat {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 10px;
            border-radius: 7px;
            background: #edf2f8;
            color: #152b4f;
            font-size: 12px;
        }

        .bc-seat b {
            display: inline-grid;
            place-items: center;
            min-width: 25px;
            height: 25px;
            padding: 0 4px;
            border-radius: 5px;
            background: #266088;
            color: #fff;
        }

        .bc-divider {
            height: 1px;
            margin: 24px 0;
            border: 0;
            background: #e5c7bb;
        }

        .bc-section-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 9px 0 20px;
            color: #707986;
            font-size: 13px;
            white-space: nowrap;
        }

        .bc-section-label::before,
        .bc-section-label::after {
            flex: 1;
            height: 1px;
            background: #d9dce1;
            content: "";
        }

        .bc-method {
            width: fit-content;
            margin: 0 auto 15px;
            padding: 10px 16px;
            border: 1px solid #df681c;
            border-radius: 9px;
            color: #173257;
            font-size: 12px;
            font-weight: 750;
            text-align: center;
        }

        .bc-payment-note {
            margin: 0 0 15px;
            color: #667186;
            font-size: 12px;
            line-height: 1.5;
            text-align: center;
        }

        .bc-right h3 {
            margin: 20px 0 13px;
            color: #122644;
            font-size: 15px;
        }

        .bc-fares {
            display: grid;
            gap: 12px;
        }

        .bc-fare {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            color: #4d5b70;
            font-size: 13px;
        }

        .bc-fare strong {
            color: #13294b;
            white-space: nowrap;
        }

        .bc-total {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding-top: 3px;
            color: #102647;
            font-size: 18px;
            font-weight: 800;
        }

        .bc-reference {
            margin: 16px 0 0;
            color: #69768a;
            font-size: 11px;
        }

        .bc-confirm {
            display: grid;
            gap: 12px;
            margin-top: 24px;
        }

        .bc-confirm label {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #273c5a;
            font-size: 13px;
            line-height: 1.45;
            cursor: pointer;
        }

        .bc-confirm input {
            flex: none;
            width: 17px;
            height: 17px;
            margin: 1px 0 0;
            accent-color: #d95c09;
        }

        .bc-submit {
            display: block;
            width: 100%;
            min-height: 49px;
            margin-top: 14px;
            padding: 12px 20px;
            border: 0;
            border-radius: 9px;
            background: linear-gradient(115deg, #ed790e, #d65a06 55%, #b83d05);
            box-shadow: 0 7px 14px rgb(191 75 4 / 16%);
            color: #fff;
            font: inherit;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
        }

        .bc-submit:hover {
            filter: brightness(1.05);
        }

        .bc-submit:focus-visible,
        .bc-back:focus-visible {
            outline: 3px solid #176ae6;
            outline-offset: 3px;
        }

        .bc-expired {
            margin: 12px 0 0;
            color: #a53723;
            font-size: 12px;
            font-weight: 700;
        }

        .bc-errors {
            margin: 0 0 15px;
            padding: 13px 16px;
            border: 1px solid #efc2b8;
            border-radius: 10px;
            background: #fff2ee;
            color: #8b2d1a;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .bc-progress {
                align-items: flex-start;
                flex-direction: column;
            }

            .bc-steps {
                width: 100%;
                flex-wrap: wrap;
                justify-content: flex-start;
            }

            .bc-card {
                grid-template-columns: 1fr;
            }

            .bc-left {
                padding: 0;
            }

            .bc-right {
                margin-top: 28px;
                padding: 25px 0 0;
                border-top: 1px solid #d6d9df;
                border-left: 0;
            }
        }

        @media (max-width: 540px) {
            .bc-page {
                width: calc(100% - 24px);
            }

            .bc-card {
                padding: 20px 16px;
            }

            .bc-progress {
                padding: 15px;
            }

            .bc-steps li {
                font-size: 11px;
            }

            .bc-route {
                grid-template-columns: minmax(0, 1fr) 70px minmax(0, 1fr);
                margin: 30px 0;
            }

            .bc-place strong {
                font-size: 23px;
            }

            .bc-facts div {
                grid-template-columns: 110px minmax(0, 1fr);
            }
        }
                                        .bc-terms-choice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: #273c5a;
    font-size: 13px;
    line-height: 1.45;
}

.bc-terms-choice > input {
    flex: none;
    width: 17px;
    height: 17px;
    margin: 1px 0 0;
    accent-color: #d95c09;
}

.bc-terms-choice > label {
    display: inline;
    cursor: pointer;
}

.bc-terms-link {
    display: inline;
    padding: 0;
    border: 0;
    background: none;
    color: #b94b07;
    font: inherit;
    font-weight: 800;
    text-decoration: underline;
    text-underline-offset: 2px;
    cursor: pointer;
}

.bc-terms-link:focus-visible,
.bc-terms-close:focus-visible,
.bc-terms-accept:focus-visible {
    outline: 3px solid #176ae6;
    outline-offset: 3px;
}

.bc-terms-dialog {
    box-sizing: border-box;
    width: min(1050px, calc(100% - 32px));
    max-width: 1050px;
    max-height: min(85vh, 760px);
    padding: 0;
    overflow: hidden;
    border: 0;
    border-radius: 9px;
    background: #fff;
    color: #19253b;
    box-shadow: 0 22px 80px rgb(0 0 0 / 25%);
}

.bc-terms-dialog::backdrop {
    background: rgb(0 0 0 / 57%);
}

.bc-terms-dialog[open] {
    display: flex;
    flex-direction: column;
}

.bc-terms-header {
    display: flex;
    flex: none;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 20px 22px 15px;
    background: #fff;
}

.bc-terms-header h2 {
    margin: 0;
    color: #142647;
    font-size: 18px;
    line-height: 1.3;
}

.bc-terms-close {
    display: grid;
    flex: none;
    place-items: center;
    width: 34px;
    height: 34px;
    padding: 0;
    border: 0;
    background: transparent;
    color: #354158;
    font-size: 30px;
    line-height: 1;
    cursor: pointer;
}

.bc-terms-body {
    min-height: 0;
    padding: 8px 22px 20px;
    overflow-y: auto;
    overscroll-behavior: contain;
    color: #273248;
    font-size: 14px;
    line-height: 1.6;
}

.bc-terms-body h3 {
    margin: 23px 0 6px;
    color: #142647;
    font-size: 15px;
}

.bc-terms-body p {
    margin: 0 0 12px;
}

.bc-terms-footer {
    flex: none;
    padding: 12px 22px 20px;
    background: #fff;
}

.bc-terms-accept {
    width: 100%;
    min-height: 44px;
    padding: 10px 16px;
    border: 0;
    border-radius: 5px;
    background: linear-gradient(115deg, #ed790e, #d65a06 55%, #b83d05);
    color: #fff;
    font: inherit;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
}

.bc-terms-accept:hover {
    filter: brightness(1.05);
}

@media (max-width: 540px) {
    .bc-terms-dialog {
        width: calc(100% - 20px);
        max-height: 90vh;
    }

    .bc-terms-header,
    .bc-terms-footer {
        padding-right: 16px;
        padding-left: 16px;
    }

    .bc-terms-body {
        padding-right: 16px;
        padding-left: 16px;
        font-size: 13px;
    }
}
    </style>
</head>

<body>
@php
    $origin = $booking->origin === 'San Miguel Terminal'
        ? 'San Miguel'
        : $booking->origin;

    $destination = $booking->destination === 'San Miguel Terminal'
        ? 'San Miguel'
        : $booking->destination;

    $originCode = str_contains(strtolower($origin), 'san miguel')
        ? 'SM'
        : 'RM';

    $destinationCode = str_contains(strtolower($destination), 'san miguel')
        ? 'SM'
        : 'RM';
@endphp

<header class="bf-header">
    <a href="/" class="bf-brand">
        <strong>SMTC</strong>
        <span>San Miguel Transport Cooperative</span>
    </a>

    <nav aria-label="Account navigation">
        <a href="/portal/bookings">My Bookings</a>
        <a href="/advisories">Advisories</a>
        <a class="bf-outline" href="/dashboard">Dashboard</a>
    </nav>
</header>

<nav class="bf-tabs" aria-label="Booking navigation">
    <a class="active" href="/schedules" aria-current="page">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="5" y="3" width="14" height="16" rx="3"/>
            <path d="M5 11h14M8 19v3M16 19v3M8 15h1M15 15h1"/>
        </svg>
        Book Trip
    </a>

    <a href="/schedules?mode=timetable">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path d="M7 2v6M17 2v6M3 11h18M7 15h3M14 15h3"/>
        </svg>
        Trip Schedule
    </a>
</nav>

<main class="bc-page">
    @if(session('success'))
        <div class="bf-notice" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bc-errors" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <nav class="bc-progress" aria-label="Booking progress">
        <a class="bc-back"
           href="/bookings/{{ $booking->id }}/passengers">
            ← Back
        </a>

        <ol class="bc-steps">
            <li><span class="bc-dot">✓</span> Select Trip</li>
            <li><span class="bc-dot">✓</span> Passenger Details</li>
            <li><span class="bc-dot">✓</span> Select Seats</li>
            <li class="current" aria-current="step">
                <span class="bc-dot">4</span> Payment
            </li>
        </ol>
    </nav>

    <div class="bc-caption">
        <h1>Confirmation</h1>

        <span class="bc-timer"
              id="bc-timer"
              data-expires="{{ strtotime($booking->expires_at) * 1000 }}"
              aria-live="off">
            Reservation ends:
            {{ date('g:i A', strtotime($booking->expires_at)) }}
        </span>
    </div>

    <div class="bc-card">
        <section class="bc-left" aria-labelledby="bc-details-title">
            <h2 id="bc-details-title">Booking Details</h2>

            <div class="bc-route">
                <div class="bc-place">
                    <small>{{ $origin }}</small>
                    <strong>{{ $originCode }}</strong>
                </div>

                <svg viewBox="0 0 120 34"
                     aria-hidden="true"
                     focusable="false">
                    <circle cx="5" cy="20" r="2.5" fill="currentColor"/>
                    <path d="M11 20H110"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="1"
                          stroke-dasharray="1 3"
                          opacity=".6"/>
                    <path d="M110 17L116 20L110 23Z"
                          fill="currentColor"/>
                    <g fill="#fff"
                       stroke="currentColor"
                       stroke-width="1.2">
                        <path d="M35 10H74L84 19V26H35Z"/>
                        <path d="M39 13H45V19H39Z"/>
                        <path d="M49 13H55V19H49Z"/>
                        <path d="M59 13H65V19H59Z"/>
                        <path d="M69 13H73L79 19H69Z"/>
                        <circle cx="45" cy="26" r="3"/>
                        <circle cx="74" cy="26" r="3"/>
                    </g>
                </svg>

                <div class="bc-place">
                    <small>{{ $destination }}</small>
                    <strong>{{ $destinationCode }}</strong>
                </div>
            </div>

            <dl class="bc-facts">
                <div>
                    <dt>Departure Date:</dt>
                    <dd>
                        {{ date('d M Y - D', strtotime($booking->scheduled_departure)) }}
                    </dd>
                </div>
                <div>
                    <dt>Scheduled Time:</dt>
                    <dd>
                        {{ date('g:i A', strtotime($booking->scheduled_departure)) }}
                    </dd>
                </div>
                <div>
                    <dt>Passengers:</dt>
                    <dd>
                        {{ $booking->passengers }}
                        {{ (int) $booking->passengers === 1
                            ? 'Passenger'
                            : 'Passengers' }}
                    </dd>
                </div>
            </dl>

            <h3 class="bc-seat-title">Selected Seats</h3>

            <div class="bc-seat-list">
                @forelse($members as $index => $member)
                    <span class="bc-seat">
                        Passenger {{ $index + 1 }}:
                        <b>{{ $member['seat'] ?? '—' }}</b>
                    </span>
                @empty
                    <span>No seat details recorded.</span>
                @endforelse
            </div>

            <hr class="bc-divider">

            <p class="bc-reference">
                Booking reference: {{ $booking->reference }}
            </p>
        </section>

        <section class="bc-right" aria-labelledby="bc-payment-title">
            <div class="bc-section-label" id="bc-payment-title">
                Payment Method
            </div>

            <div class="bc-method">GCash / Maya<br>QR payment</div>

            <p class="bc-payment-note">
                Choose GCash or Maya on the next screen.
                Payment is confirmed after SMTC verifies your reference.
            </p>

            <div class="bc-section-label">Departure</div>

            <h3>Fare Breakdown</h3>

            <div class="bc-fares">
                @foreach($members as $index => $member)
                    <div class="bc-fare">
                        <span>
                            Passenger {{ $index + 1 }}
                            · {{ ucfirst($member['fare_type'] ?? 'regular') }}
                        </span>
                        <strong>
                            ₱{{ number_format((float) ($member['fare'] ?? 0), 2) }}
                        </strong>
                    </div>
                @endforeach
            </div>

            <hr class="bc-divider">

            <div class="bc-total">
                <span>Total Fare:</span>
                <span>₱{{ number_format((float) $booking->amount, 2) }}</span>
            </div>

            <form class="bc-confirm"
                  method="post"
                  action="/bookings/{{ $booking->id }}/confirm">
                @csrf

                <label>
                    <input type="checkbox"
                           name="confirm_details"
                           value="1"
                           required>
                    <span>I confirm that the travel details are correct.</span>
                </label>

                <div class="bc-terms-choice">
    <input type="checkbox"
           id="bc-accept-terms"
           name="accept_terms"
           value="1"
           @checked(old('accept_terms'))
           required>

    <label for="bc-accept-terms">
        I confirm that I have read, understood, and accept the
        <button type="button"
                class="bc-terms-link"
                id="bc-open-terms"
                aria-haspopup="dialog"
                aria-controls="bc-terms-dialog">
            Terms and Conditions
        </button>.
    </label>
</div>

                <button class="bc-submit"
                        type="submit"
                        id="bc-submit">
                    Proceed to Payment →
                </button>
            </form>

            <p class="bc-expired" id="bc-expired" hidden>
                This reservation has expired. Please book another trip.
            </p>
        </section>
    </div>
                                        <dialog id="bc-terms-dialog"
        class="bc-terms-dialog"
        aria-labelledby="bc-terms-title">
    <div class="bc-terms-header">
        <h2 id="bc-terms-title">
            TranspoLink Terms and Conditions
        </h2>

        <button type="button"
                class="bc-terms-close"
                id="bc-close-terms"
                aria-label="Close Terms and Conditions">
            ×
        </button>
    </div>

    <div class="bc-terms-body" id="bc-terms-body" tabindex="0">
        <p>
            Please review these terms before proceeding with a booking
            through TranspoLink by San Miguel Transport Cooperative
            (SMTC).
        </p>

        <h3>1. Trip and passenger details</h3>
        <p>
            Check the route, departure schedule, passenger names,
            passenger types, contact numbers, selected seats, and total
            fare before proceeding. The details submitted in the booking
            will be used by SMTC when reviewing the reservation and
            assisting passengers.
        </p>

        <h3>2. Seat reservation</h3>
        <p>
            Seats selected in TranspoLink are held temporarily for the
            booking shown on this screen. The reservation has an
            expiration time displayed on the Confirmation page. If that
            time expires, the booking may no longer proceed to payment
            and the seats may become available for another booking.
            Opening or reading these terms does not extend the hold.
        </p>

        <h3>3. Fares and discounts</h3>
        <p>
            The fare breakdown shown on the Confirmation page is based
            on each passenger type selected during booking. Passengers
            using a student, senior citizen, or PWD fare must provide
            the required ID information and present a valid supporting
            ID when requested by SMTC. SMTC will verify eligibility
            for a discounted fare.
        </p>

        <h3>4. Payment and verification</h3>
        <p>
            After confirming the booking details, the passenger may
            choose the available GCash or Maya payment option shown on
            the payment screen. Check the recipient and the exact amount
            before sending money. Enter the correct transaction
            reference; a receipt image may also be uploaded if
            available.
        </p>
        <p>
            Submitting a transaction reference or payment receipt does
            not automatically mark a booking as paid or confirmed.
            Payment remains subject to SMTC verification. Keep the
            transaction record until verification is complete.
        </p>

        <h3>5. Changes, cancellation, and trip updates</h3>
        <p>
            Bookings and trips are subject to the schedules and
            availability published by SMTC. If a trip is changed or
            cancelled, or if a passenger needs help with a booking,
            check the booking status and service advisories in
            TranspoLink and contact SMTC through its official
            communication channels. Any refund request is subject
            to SMTC review and the actual payment status.
        </p>

        <h3>6. Location information</h3>
        <p>
            Bus locations displayed in TranspoLink are based on the
            latest location received from the driver’s device. The
            displayed position may be delayed or unavailable when the
            device has limited GPS signal, internet connectivity, or
            battery power. Use the published schedule and official
            advisories when planning your trip.
        </p>

        <h3>7. Personal information</h3>
        <p>
            TranspoLink uses the account, contact, passenger, booking,
            and payment reference information submitted through the
            system to process reservations, identify passengers,
            verify payments, provide trip updates, and address
            booking concerns. Only provide information you are
            authorized to submit. Contact SMTC through its official
            channels for questions about your information.
        </p>

        <h3>8. Your confirmation</h3>
        <p>
            By selecting “Accept Terms &amp; Conditions,” you confirm
            that you have reviewed the information above and agree
            to continue with the booking details and reservation
            deadline currently displayed. Your booking is still
            subject to payment verification by SMTC.
        </p>
    </div>

    <div class="bc-terms-footer">
        <button type="button"
                id="bc-terms-accept"
                class="bc-terms-accept">
            Accept Terms &amp; Conditions
        </button>
    </div>
</dialog>
</main>

<footer class="bf-footer">
    <span>San Miguel Transport Cooperative</span>
    <span>Moving people. Connecting Leyte.</span>
</footer>

<script>
(() => {
    const timer = document.getElementById('bc-timer');
    const button = document.getElementById('bc-submit');
    const expired = document.getElementById('bc-expired');

    if (!timer || !button) return;

    const expiresAt = Number(timer.dataset.expires);

    function updateCountdown() {
        const remaining = Math.max(
            0,
            Math.ceil((expiresAt - Date.now()) / 1000)
        );

        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        timer.textContent = remaining > 0
            ? `Reservation expires in ${minutes}:${String(seconds).padStart(2, '0')}`
            : 'Reservation expired';

        if (remaining === 0) {
            button.disabled = true;
            button.style.opacity = '.55';
            button.style.cursor = 'not-allowed';
            expired.hidden = false;
        }
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
})();
</script>
                                <script>
(() => {
    const dialog = document.getElementById('bc-terms-dialog');
    const openButton = document.getElementById('bc-open-terms');
    const closeButton = document.getElementById('bc-close-terms');
    const acceptButton = document.getElementById('bc-terms-accept');
    const checkbox = document.getElementById('bc-accept-terms');

    if (!dialog || !openButton || !closeButton ||
        !acceptButton || !checkbox) return;

    let lastFocused = null;

    function openTerms() {
        lastFocused = document.activeElement;
        dialog.showModal();
    }

    function closeTerms() {
        dialog.close();

        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
        }
    }

    openButton.addEventListener('click', openTerms);
    closeButton.addEventListener('click', closeTerms);

    acceptButton.addEventListener('click', () => {
        checkbox.checked = true;
        checkbox.dispatchEvent(new Event('change', { bubbles: true }));
        dialog.close();
        checkbox.focus();
    });

    dialog.addEventListener('click', event => {
        if (event.target === dialog) closeTerms();
    });

    dialog.addEventListener('close', () => {
        if (document.activeElement === document.body && lastFocused) {
            lastFocused.focus();
        }
    });

    // Clicking the checkbox itself opens the terms first.
    // Only the modal's Accept button checks it.
    checkbox.addEventListener('click', event => {
        if (!checkbox.checked) return;

        event.preventDefault();
        checkbox.checked = false;
        openTerms();
    });
})();
</script>
</body>
</html>