@extends('booking-pass-shell')

@section('title', 'Your booking pass')

@section('content')
@php
    $preview = $preview
        ?? \App\Http\Controllers\BookingPassController::isDemo($booking);
@endphp

<style>
    .bp-pass-page {
        min-width: 0;
        width: 100%;
    }

    .bp-pass-page,
    .bp-pass-page * {
        box-sizing: border-box;
    }

    .bp-pass-page .bp-pass {
        overflow: hidden;
        margin-bottom: 24px;
    }

    .bp-pass-page .bp-pass-heading {
        flex-wrap: wrap;
        gap: 12px;
    }

    .bp-pass-page .bp-pass-body {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(0, 1fr);
        gap: 28px;
        padding: 28px;
    }

    .bp-pass-page .bp-pass-body > div {
        min-width: 0;
    }

    .bp-pass-page .bp-pass-body h2 {
        margin: 0 0 18px;
        font-size: clamp(20px, 2vw, 25px);
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .bp-pass-page .bp-facts {
        margin: 0;
    }

    .bp-pass-page .bp-facts > div {
        display: grid;
        grid-template-columns: minmax(110px, .7fr) minmax(0, 1.3fr);
        gap: 14px;
        padding: 12px 0;
        border-bottom: 1px solid #dce3ec;
    }

    .bp-pass-page .bp-facts > div:last-child {
        border-bottom: 0;
    }

    .bp-pass-page .bp-facts dt {
        margin: 0;
        color: #596a7e;
        font-size: 14px;
        line-height: 1.6;
    }

    .bp-pass-page .bp-facts dd {
        min-width: 0;
        margin: 0;
        color: #102947;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .bp-pass-page .bp-qr-panel {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 0;
        padding-left: 24px;
        border-left: 1px dashed #b7c5d6;
        text-align: center;
    }

    .bp-pass-page .bp-qr-panel h3 {
        margin: 0 0 18px;
        font-size: 15px;
        line-height: 1.5;
    }

    .bp-pass-page .bp-qr-panel p {
        max-width: 280px;
        font-size: 13px;
        line-height: 1.7;
    }

    .bp-pass-page .bp-qr {
        width: min(100%, 280px);
        min-width: 0;
        padding: 16px;
        background: #fff;
    }

    .bp-pass-page .bp-qr img,
    .bp-pass-page .bp-qr canvas {
        max-width: 100%;
        height: auto;
        margin: auto;
    }

    .bp-pass-page .bp-preview-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 16px;
        width: min(100%, 250px);
        min-height: 220px;
        padding: 24px;
        border: 2px dashed #b9c7d8;
        border-radius: 12px;
        background: #f3f6fa;
        color: #102947;
    }

    .bp-pass-page .bp-preview-placeholder svg {
        width: 76px;
        height: 76px;
        color: #7c8da2;
    }

    .bp-pass-page .bp-preview-placeholder strong {
        font-size: 21px;
        letter-spacing: 2px;
    }

    .bp-pass-page .bp-preview-placeholder small {
        font-size: 13px;
        line-height: 1.5;
    }

    .bp-pass-page .bp-preview-note {
        padding: 15px 22px;
        border-top: 1px solid #f0d7a1;
        background: #fff1d4;
        color: #80500d;
        font-size: 13px;
        line-height: 1.6;
        text-align: center;
    }

    .bp-pass-page .bp-pass-note {
        line-height: 1.7;
    }

    .bp-pass-page .bp-print-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 14px;
    }

    .bp-pass-page .bp-print-actions > a,
    .bp-pass-page .bp-print-actions > button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 48px;
        text-align: center;
    }

    @media (max-width: 760px) {
        .bp-pass-page .bp-pass-body {
            grid-template-columns: minmax(0, 1fr);
            gap: 24px;
            padding: 20px;
        }

        .bp-pass-page .bp-qr-panel {
            padding: 22px 0 0;
            border-left: 0;
            border-top: 1px dashed #b7c5d6;
        }

        .bp-pass-page .bp-print-actions {
            flex-direction: column;
        }

        .bp-pass-page .bp-print-actions > a,
        .bp-pass-page .bp-print-actions > button {
            width: 100%;
        }

        .bp-pass-page .bp-pass-heading > strong {
            font-size: 17px;
        }
    }

    @media (max-width: 400px) {
        .bp-pass-page .bp-pass-body {
            padding: 16px;
        }

        .bp-pass-page .bp-facts > div {
            grid-template-columns: minmax(85px, .8fr) minmax(0, 1.2fr);
            gap: 10px;
        }

        .bp-pass-page .bp-facts dt,
        .bp-pass-page .bp-facts dd {
            font-size: 13px;
        }
    }

    @media (max-width: 340px) {
        .bp-pass-page .bp-facts > div {
            grid-template-columns: minmax(0, 1fr);
            gap: 3px;
        }
    }

    @media print {
        .bp-pass-page .bp-pass {
            break-inside: avoid;
            page-break-inside: avoid;
            margin-bottom: 12mm;
            box-shadow: none;
        }

        .bp-pass-page .bp-print-actions,
        .bp-pass-page > .bp-back,
        .bp-pass-page .bp-screen-only {
            display: none !important;
        }

        .bp-pass-page .bp-pass-body {
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
            gap: 18px;
            padding: 18px;
        }

        .bp-pass-page .bp-qr-panel {
            padding: 0 0 0 16px;
            border-top: 0;
            border-left: 1px dashed #b7c5d6;
        }

        .bp-pass-page .bp-preview-note {
            display: block !important;
        }

        .bp-pass-page .bp-preview-placeholder {
            min-height: 180px;
        }
    }
</style>

<div
    class="bp-pass-page"
    @if($preview) data-pass-preview @endif
>
    <a class="bp-back" href="{{ url('/bookings/' . $booking->id) }}">
        ← Back to booking details
    </a>

    <h1>
        Your booking pass{{ count($cards) > 1 ? 'es' : '' }}
    </h1>

    <p class="bp-subtitle">
        {{ $preview
            ? 'Preview your passenger pass and trip details.'
            : 'Present the matching passenger pass to SMTC staff at the terminal.' }}
    </p>

    @foreach($cards as $card)
        @php
            $person = $card['member'];

            $closed = !in_array(
                $booking->trip_status,
                ['scheduled', 'active'],
                true
            );
        @endphp

        <article class="bp-pass">
            <div class="bp-pass-heading">
                <strong>
                    SMTC
                    <span>BOOKING PASS</span>
                </strong>

                <span class="bp-badge">
                    @if($preview)
                        Preview
                    @elseif($card['used'])
                        Already checked in
                    @elseif($closed)
                        Trip closed · Paid
                    @else
                        Confirmed · Paid
                    @endif
                </span>
            </div>

            <div class="bp-pass-body">
                <div>
                    <h2>
                        {{ $booking->origin }}
                        →
                        {{ $booking->destination }}
                    </h2>

                    <dl class="bp-facts">
                        <div>
                            <dt>Passenger</dt>
                            <dd>{{ $person['name'] ?? 'Passenger' }}</dd>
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
                            <dt>Boarding location</dt>
                            <dd>{{ $booking->origin }}</dd>
                        </div>

                        <div>
                            <dt>Seat</dt>
                            <dd>
                                <span class="bp-seat">
                                    {{ $person['seat'] ?? '—' }}
                                </span>
                            </dd>
                        </div>

                        <div>
                            <dt>Fare type</dt>
                            <dd>
                                {{ ucfirst($person['fare_type'] ?? 'regular') }}
                            </dd>
                        </div>

                        <div>
                            <dt>Booking reference</dt>
                            <dd>{{ $booking->reference }}</dd>
                        </div>

                        <div>
                            <dt>Passenger fare</dt>
                            <dd>
                                ₱{{ number_format(
                                    (float) ($person['fare'] ?? 0),
                                    2
                                ) }}

                                @if(!$preview)
                                    · Verified by SMTC
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="bp-qr-panel">
                    <h3>BOARDING VERIFICATION</h3>

                    @if($preview)
                        <div class="bp-preview-placeholder">
                            <svg
                                viewBox="0 0 64 64"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M23 7H7v16M41 7h16v16M7 41v16h16M57 41v16H41"/>
                                <rect x="20" y="20" width="24" height="24" rx="4"/>
                                <path d="M26 32h12M32 26v12"/>
                            </svg>

                            <strong>PREVIEW</strong>
                            <small>No boarding QR issued</small>
                        </div>

                        <p>Not valid for boarding.</p>
                    @else
                        <div
                            class="bp-qr"
                            data-boarding-qr="{{ $card['url'] }}"
                            aria-label="Passenger booking verification QR"
                        ></div>

                        <p class="bp-qr-error" role="status"></p>

                        <p>
                            Staff scans this code to check the live
                            booking record.
                        </p>
                    @endif
                </div>
            </div>

            @if($preview)
                <div class="bp-preview-note">
                    Payment testing · Preview pass only.
                    No actual charge or boarding entitlement.
                </div>
            @else
                <div class="bp-pass-note">
                    @if($card['used'])
                        Check-in already recorded.
                        This pass cannot check in another passenger.
                    @elseif($closed)
                        This trip is closed.
                        This pass is for your records only.
                    @else
                        Not checked in yet.
                        Staff must match your name and trip
                        before recording check-in.
                    @endif
                </div>
            @endif
        </article>
    @endforeach

    <div class="bp-print-actions">
        <button
            class="bp-primary"
            type="button"
            data-print-pass
        >
            Print / Save as PDF
        </button>

        <a
            class="bp-outline"
            href="{{ url('/bookings/' . $booking->id) }}"
        >
            ← Back to booking details
        </a>
    </div>

    <p class="bp-subtitle bp-screen-only">
        {{ $preview
            ? 'This preview is available for testing the pass layout and printing.'
            : 'Present your pass on your phone or bring a printed copy. Staff needs internet to verify it. Keep the QR private.' }}
    </p>
</div>
@endsection

@push('scripts')
@if(!$preview)
<script
    src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"
    integrity="sha384-3zSEDfvllQohrq0PHL1fOXJuC/jSOO34H46t6UQfobFOmxE5BpjjaIJY5F2/bMnU"
    crossorigin="anonymous"
    defer
></script>
@endif
@endpush