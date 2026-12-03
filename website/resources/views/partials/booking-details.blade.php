@php
    $bookingStatus = $booking->status;
    $paymentStatus = $booking->payment_status;
    $holdActive = strtotime($booking->expires_at) > time();

    $canPay = $role === 'passenger'
        && $bookingStatus === 'pending'
        && $holdActive
        && in_array($paymentStatus, ['unpaid', 'rejected'], true);

    $hasPaymentToReview = in_array(
        $paymentStatus,
        ['submitted', 'review_required', 'paid'],
        true
    );

    [$statusTitle, $statusMessage, $statusTone] = match (true) {
        $bookingStatus === 'cancelled' && $hasPaymentToReview => [
            'Booking cancelled',
            'This reservation is no longer active. A submitted or received payment still needs SMTC review.',
            'red',
        ],

        $bookingStatus === 'cancelled' => [
            'Booking cancelled',
            'This reservation is no longer active. No payment is required for this booking.',
            'red',
        ],

        $bookingStatus === 'expired' && $hasPaymentToReview => [
            'Reservation expired',
            'The seat hold ended. Any submitted or received payment needs separate SMTC review.',
            'red',
        ],

        $bookingStatus === 'expired' => [
            'Reservation expired',
            'The seat hold ended before the booking was confirmed. Choose another available trip.',
            'red',
        ],

        $bookingStatus === 'checked_in' => [
            'Checked in',
            'Your booking was confirmed and your check-in was recorded by SMTC.',
            'green',
        ],

        $bookingStatus === 'confirmed' => [
            'Booking confirmed',
            'SMTC verified the payment and confirmed this reservation.',
            'green',
        ],

        $bookingStatus === 'no_show' => [
            'Marked as no-show',
            'This trip has been marked as a no-show. Contact SMTC if you need assistance.',
            'neutral',
        ],

        $bookingStatus === 'pending'
            && in_array(
                $paymentStatus,
                ['submitted', 'review_required'],
                true
            ) => [
                'Awaiting SMTC verification',
                'Your reference was submitted. SMTC must check the actual payment before confirming this booking.',
                'orange',
            ],

        $canPay => [
            'Payment needed',
            'Your seats are held temporarily. Complete payment and submit the transaction reference before the hold ends.',
            'orange',
        ],

        default => [
            'Booking pending',
            'Check the booking and payment information below for the latest status.',
            'orange',
        ],
    };
@endphp

<style>
#tl-booking-details {
    --navy: #1d3079;
    --ink: #172b50;
    --muted: #667791;
    --line: #e1e8f1;

    width: min(1280px, 100%);
    margin: 0 auto 65px;
    color: var(--ink);
    font-family: 'DM Sans', 'Avenir Next', Arial, sans-serif;
}

#tl-booking-details,
#tl-booking-details *,
#tl-booking-details *::before,
#tl-booking-details *::after {
    box-sizing: border-box;
}

#tl-booking-details .back-link {
    display: inline-block;
    margin: 5px 0 22px;
    color: #5b7493;
    font-size: 14px;
    text-decoration: none;
}

#tl-booking-details .back-link:hover {
    text-decoration: underline;
}

#tl-booking-details h1 {
    margin: 0;
    color: #142c56;
    font-size: clamp(30px, 3.2vw, 39px);
    letter-spacing: -.045em;
    line-height: 1.15;
}

#tl-booking-details .intro {
    margin: 6px 0 27px;
    color: var(--muted);
    font-size: 15px;
}

#tl-booking-details .status {
    display: flex;
    align-items: center;
    gap: 18px;
    min-height: 124px;
    padding: 22px 25px;
    border: 1px solid #f1cbd2;
    border-radius: 16px;
    background: #fff7f7;
}

#tl-booking-details .status.red {
    border-color: #f1cbd2;
    background: #fff7f7;
}

#tl-booking-details .status.orange {
    border-color: #f7dfba;
    background: #fff9f0;
}

#tl-booking-details .status.green {
    border-color: #c3e8d3;
    background: #f1fbf5;
}

#tl-booking-details .status.neutral {
    border-color: #dbe2eb;
    background: #f8fafc;
}

#tl-booking-details .status-icon {
    display: grid;
    flex: 0 0 44px;
    width: 44px;
    height: 44px;
    place-items: center;
    border-radius: 50%;
    background: #fce4e8;
    color: #af344b;
    font-size: 26px;
    font-weight: 800;
}

#tl-booking-details .orange .status-icon {
    background: #ffead6;
    color: #b75e15;
}

#tl-booking-details .green .status-icon {
    background: #d9f3e3;
    color: #188354;
}

#tl-booking-details .neutral .status-icon {
    background: #e9edf3;
    color: #546780;
}

#tl-booking-details .status-copy {
    flex: 1;
    min-width: 0;
}

#tl-booking-details .status h2 {
    margin: 0 0 5px;
    color: #ad344a;
    font-size: 23px;
    line-height: 1.2;
}

#tl-booking-details .status.orange h2 {
    color: #a95d19;
}

#tl-booking-details .status.green h2 {
    color: #197e53;
}

#tl-booking-details .status.neutral h2 {
    color: #334761;
}

#tl-booking-details .status p {
    margin: 0;
    color: #635e68;
    font-size: 14px;
    line-height: 1.5;
}

#tl-booking-details .status .ref {
    margin-top: 8px;
    color: #685b67;
    font-size: 13px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

#tl-booking-details .status-action {
    flex: none;
}

#tl-booking-details .status-action a {
    display: inline-block;
    padding: 11px 16px;
    border: 1px solid #efbdc6;
    border-radius: 9px;
    background: #fff;
    color: #ae344c;
    font-size: 13px;
    font-weight: 750;
    text-decoration: none;
}

#tl-booking-details .status.orange .status-action a {
    border-color: #fa7419;
    background: #fa7419;
    color: #fff;
}

#tl-booking-details .status-action a:hover {
    filter: brightness(.97);
}

#tl-booking-details .detail-columns {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(300px, 1fr);
    gap: 24px;
    margin-top: 25px;
    align-items: stretch;
}

#tl-booking-details .detail-card {
    min-width: 0;
    padding: 26px;
    border: 1px solid var(--line);
    border-radius: 17px;
    background: #fff;
}

#tl-booking-details .detail-card h2 {
    margin: 0 0 22px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--line);
    font-size: 21px;
    letter-spacing: -.025em;
}

#tl-booking-details .locations {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    padding: 0 0 21px;
    border-bottom: 1px solid var(--line);
}

#tl-booking-details .label {
    display: block;
    margin-bottom: 7px;
    color: #7a8ba3;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .075em;
    text-transform: uppercase;
}

#tl-booking-details .place {
    display: block;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.3;
}

#tl-booking-details .details-list {
    display: grid;
    gap: 0;
    margin: 13px 0 0;
}

#tl-booking-details .details-list > div {
    display: grid;
    grid-template-columns: 180px minmax(0, 1fr);
    gap: 14px;
    padding: 10px 0;
    font-size: 14px;
}

#tl-booking-details dt {
    margin: 0;
    color: #6b7c92;
}

#tl-booking-details dd {
    margin: 0;
    font-weight: 750;
    overflow-wrap: anywhere;
}

#tl-booking-details .money-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 19px;
    font-size: 14px;
}

#tl-booking-details .money-row span {
    color: #697b92;
}

#tl-booking-details .money-row strong {
    color: var(--navy);
    font-size: 17px;
}

#tl-booking-details .payment-state {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    align-items: center;
    padding-bottom: 22px;
    border-bottom: 1px solid var(--line);
    font-size: 14px;
}

#tl-booking-details .payment-state > span {
    color: #697b92;
}

#tl-booking-details .payment-pill {
    padding: 8px 14px;
    border-radius: 9px;
    background: #f0f3f7;
    color: #556880;
    font-size: 12px;
    font-weight: 750;
    text-transform: capitalize;
}

#tl-booking-details .payment-pill.paid {
    background: #e3f6e9;
    color: #15754b;
}

#tl-booking-details .payment-pill.submitted,
#tl-booking-details .payment-pill.review_required {
    background: #fff0d9;
    color: #985a17;
}

#tl-booking-details .total-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 22px 0 8px;
    font-size: 18px;
    font-weight: 850;
}

#tl-booking-details .total-row strong {
    color: var(--navy);
    font-size: 24px;
}

#tl-booking-details .payment-note {
    margin-top: 25px;
    padding: 15px 17px;
    border-radius: 10px;
    background: #f6f8fb;
    color: #586b83;
    font-size: 13px;
    line-height: 1.55;
}

#tl-booking-details .payment-note strong {
    display: block;
    margin-bottom: 4px;
    color: #71849e;
    font-size: 11px;
    letter-spacing: .04em;
}

#tl-booking-details .extra-card {
    margin-top: 23px;
    padding: 20px 24px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: #fff;
}

#tl-booking-details .extra-card h2 {
    margin: 0 0 13px;
    font-size: 18px;
}

#tl-booking-details .extra-card p {
    margin: 8px 0;
    color: #52677f;
    font-size: 13px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

#tl-booking-details .extra-card .button {
    margin-top: 10px;
}

#tl-booking-details .bottom-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-top: 26px;
    padding: 19px 24px;
    border-radius: 12px;
    background: #e8f0fb;
    color: #445f80;
    font-size: 14px;
}

#tl-booking-details .bottom-link a {
    color: var(--navy);
    font-weight: 800;
    text-decoration: none;
    white-space: nowrap;
}

#tl-booking-details .bottom-link a:hover {
    text-decoration: underline;
}

@media (max-width: 760px) {
    #tl-booking-details {
        padding: 0 15px;
    }

    #tl-booking-details .status {
        align-items: flex-start;
        flex-wrap: wrap;
        padding: 19px;
    }

    #tl-booking-details .status-action {
        width: 100%;
        padding-left: 62px;
    }

    #tl-booking-details .detail-columns {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    #tl-booking-details .detail-card {
        padding: 21px;
    }

    #tl-booking-details .bottom-link {
        flex-wrap: wrap;
    }
}

@media (max-width: 450px) {
    #tl-booking-details .locations {
        gap: 12px;
    }

    #tl-booking-details .place {
        font-size: 14px;
    }

    #tl-booking-details .details-list > div {
        grid-template-columns: 125px minmax(0, 1fr);
        gap: 9px;
        font-size: 13px;
    }

    #tl-booking-details .status h2 {
        font-size: 20px;
    }

    #tl-booking-details .status-action {
        padding-left: 0;
    }
}
</style>

<div id="tl-booking-details">
    <a class="back-link" href="/portal/bookings">
        ← &nbsp;Back to My Bookings
    </a>

    <h1>Booking details</h1>

    <p class="intro">
        Your trip, payment, and booking status in one place.
    </p>

    <section
        class="status {{ $statusTone }}"
        aria-labelledby="tl-booking-status"
    >
        <div class="status-icon" aria-hidden="true">
            {{
                $statusTone === 'red'
                    ? '×'
                    : ($statusTone === 'green' ? '✓' : '!')
            }}
        </div>

        <div class="status-copy">
            <h2 id="tl-booking-status">
                {{ $statusTitle }}
            </h2>

            <p>{{ $statusMessage }}</p>

            <p class="ref">
                Booking reference &nbsp; {{ $booking->reference }}
            </p>
        </div>

        @if($canPay)
            <div class="status-action">
                <a href="/bookings/{{ $booking->id }}/payment">
                    Continue to payment →
                </a>
            </div>
        @elseif(
            in_array(
                $bookingStatus,
                ['cancelled', 'expired'],
                true
            ) && $role === 'passenger'
        )
            <div class="status-action">
                <a href="/schedules">
                    Find another trip →
                </a>
            </div>
        @endif
    </section>

    <div class="detail-columns">
        <section
            class="detail-card"
            aria-labelledby="tl-trip-heading"
        >
            <h2 id="tl-trip-heading">
                Trip information
            </h2>

            <div class="locations">
                <div>
                    <span class="label">From</span>
                    <strong class="place">
                        {{ $booking->origin }}
                    </strong>
                </div>

                <div>
                    <span class="label">To</span>
                    <strong class="place">
                        {{ $booking->destination }}
                    </strong>
                </div>
            </div>

            <dl class="details-list">
                <div>
                    <dt>Departure</dt>
                    <dd>
                        {{
                            date(
                                'M j, Y · g:i A',
                                strtotime($booking->scheduled_departure)
                            )
                        }}
                    </dd>
                </div>

                <div>
                    <dt>Passengers</dt>
                    <dd>
                        {{ $booking->passengers }}
                        {{
                            (int) $booking->passengers === 1
                                ? 'passenger'
                                : 'passengers'
                        }}
                        · {{ ucfirst($booking->fare_type ?? 'regular') }}
                        fare
                    </dd>
                </div>

                <div>
                    <dt>Passenger</dt>
                    <dd>
                        {{
                            $booking->passenger_name
                                ?: $booking->account_name
                        }}
                    </dd>
                </div>

                <div>
                    <dt>Contact</dt>
                    <dd>
                        {{
                            $booking->passenger_contact
                                ?: (
                                    $booking->contact_number
                                        ?: '—'
                                )
                        }}
                    </dd>
                </div>

                @if($role === 'admin' && $booking->discount_id)
                    <div>
                        <dt>Discount ID</dt>
                        <dd>{{ $booking->discount_id }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <section
            class="detail-card"
            aria-labelledby="tl-payment-heading"
        >
            <h2 id="tl-payment-heading">
                Payment summary
            </h2>

            <div class="money-row">
                <span>Fare total</span>
                <strong>
                    ₱{{ number_format($booking->amount, 2) }}
                </strong>
            </div>

            <div class="payment-state">
                <span>Payment status</span>
                <strong class="payment-pill {{ $paymentStatus }}">
                    {{ str_replace('_', ' ', $paymentStatus) }}
                </strong>
            </div>

            <div class="total-row">
                <span>Total</span>
                <strong>
                    ₱{{ number_format($booking->amount, 2) }}
                </strong>
            </div>

            <div class="payment-note">
                @if(
                    $bookingStatus === 'cancelled'
                    && $paymentStatus === 'unpaid'
                )
                    <strong>PAYMENT NOTE</strong>
                    No payment was submitted for this cancelled booking.

                @elseif(
                    in_array(
                        $bookingStatus,
                        ['cancelled', 'expired'],
                        true
                    ) && $hasPaymentToReview
                )
                    <strong>PAYMENT REVIEW</strong>
                    Contact SMTC about the submitted or received payment.
                    Any refund must be processed and recorded separately.

                @elseif(
                    $bookingStatus === 'pending'
                    && $paymentStatus === 'submitted'
                )
                    <strong>UNDER REVIEW</strong>
                    SMTC must independently verify receipt. Your seat hold
                    ends {{
                        date(
                            'M j, Y · g:i A',
                            strtotime($booking->expires_at)
                        )
                    }}.

                @elseif($canPay)
                    <strong>PAYMENT DEADLINE</strong>
                    Complete payment before {{
                        date(
                            'M j, Y · g:i A',
                            strtotime($booking->expires_at)
                        )
                    }}.

                @elseif($paymentStatus === 'paid')
                    <strong>VERIFIED PAYMENT</strong>
                    SMTC recorded this payment as verified.

                @else
                    <strong>PAYMENT NOTE</strong>
                    Check with SMTC if you have questions about this
                    payment status.
                @endif
            </div>
        </section>
    </div>

    @if(
        $booking->payment_reference
        || $booking->review_note
        || $booking->refund_status !== 'none'
    )
        <section
            class="extra-card"
            aria-label="Payment and review details"
        >
            <h2>Additional details</h2>

            @if($booking->payment_reference)
                <p>
                    Submitted transaction reference:
                    <strong>
                        {{ $booking->payment_reference }}
                    </strong>
                    · {{ $booking->payment_method }}
                </p>
            @endif

            @if($booking->review_note)
                <p>
                    SMTC review note:
                    {{ $booking->review_note }}
                </p>
            @endif

            @if($booking->refund_status !== 'none')
                <p>
                    Refund status:
                    <strong>
                        {{
                            str_replace(
                                '_',
                                ' ',
                                $booking->refund_status
                            )
                        }}
                    </strong>
                </p>
            @endif
        </section>
    @endif

    @if($role === 'admin')
        <section class="extra-card">
            <h2>SMTC booking review</h2>
                        @if(in_array(
                $paymentStatus,
                ['submitted', 'review_required', 'paid'],
                true
            ))
                <p>
                    <a href="/bookings/{{ $booking->id }}/passengers">
                        View passenger details and uploaded receipt →
                    </a>
                </p>

                <p>
                    Match the reference number, recipient and exact fare
                    against the actual GCash transaction history.
                    A screenshot alone does not confirm receipt of payment.
                    If the hold has expired, review the money separately;
                    do not confirm a released seat.
                </p>
            @endif

            <p>
                Verify the actual receipt outside this system before
                approving. The submitted reference alone is not proof
                of payment.
            </p>

            <form
                method="post"
                action="/admin/bookings/{{ $booking->id }}/review"
                class="form-grid"
            >
                @csrf

                <label>
                    Action
                    <select name="action">
                        <option value="approve">
                            Approve verified payment
                        </option>
                        <option value="reject">
                            Reject unverified payment
                        </option>
                        <option value="checkin">
                            Check in passenger
                        </option>
                        <option value="noshow">
                            Mark no-show after departure
                        </option>
                        <option value="refund">
                            Record completed refund
                        </option>
                    </select>
                </label>

                <label>
                    Review note
                    <input name="note" maxlength="500">
                </label>

                <label>
                    Refund transaction reference (refund only)
                    <input
                        name="refund_reference"
                        maxlength="100"
                    >
                </label>

                <button class="button">
                    Save review
                </button>
            </form>
        </section>
    @endif

    @if(in_array($bookingStatus, ['pending', 'confirmed'], true))
        <section class="extra-card">
            <h2>Manage booking</h2>

            <form
                action="/bookings/{{ $booking->id }}/cancel"
                method="post"
                data-confirm="Cancel this booking? Refunds require SMTC review."
            >
                @csrf

                <button class="button outline danger-text">
                    Cancel booking
                </button>
            </form>
        </section>
    @endif

    <div class="bottom-link">
        <span>
            Need another departure? View current trips and create
            a new booking.
        </span>

        <a href="/schedules">
            Find Trips →
        </a>
    </div>
</div>