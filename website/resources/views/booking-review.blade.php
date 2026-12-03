@extends('layout')

@section('content')
<link rel="stylesheet" href="/assets/booking-review.css?v=2">

@if(!$selected)
    <section class="hero br-admin-hero">
        <div>
            <span class="eyebrow">TRANSPOLINK BY SMTC</span>
            <h1>Booking Management</h1>
            <p>
                Review payment proofs and manage
                passenger reservations.
            </p>
        </div>

        <div class="hero-art" aria-hidden="true">
            <div class="hero-bus"></div>
        </div>
    </section>
@endif

<div class="br-workspace">
    @if(!$selected)
        <section class="br-queue-card">
            <div class="br-heading">
                <div>
                    <h2>Payment review queue</h2>
                </div>

                <a
                    class="br-pill br-attention"
                    href="/admin/bookings?tab=review"
                >
                    {{ $reviewCount }} payments need review
                </a>
            </div>

            <nav class="br-tabs" aria-label="Booking filters">
                @foreach([
                    'review' => 'Needs review',
                    'confirmed' => 'Confirmed',
                    'all' => 'All bookings'
                ] as $key => $label)
                    <a
                        href="/admin/bookings?tab={{ $key }}"
                        class="{{ $tab === $key ? 'active' : '' }}"
                        @if($tab === $key)
                            aria-current="page"
                        @endif
                    >
                        {{ $label }}

                        @if($key === 'review')
                            <span>{{ $reviewCount }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <form
                class="br-search"
                action="/admin/bookings"
                method="get"
            >
                <input
                    type="hidden"
                    name="tab"
                    value="{{ $tab }}"
                >

                <label for="br-search">Find a booking</label>

                <input
                    id="br-search"
                    name="q"
                    value="{{ $q }}"
                    maxlength="80"
                    placeholder="Passenger, booking or transaction reference"
                >

                <button class="br-primary" type="submit">
                    Search
                </button>
            </form>

            <p class="br-muted">
                Active reservations with the earliest deadlines
                appear first. Expired payments needing resolution
                remain in the review queue.
            </p>

            <div class="br-table-wrap">
                <table class="br-table">
                    <thead>
                        <tr>
                            <th>Passenger / Booking</th>
                            <th>Trip / Departure</th>
                            <th>Payment proof</th>
                            <th>Amount</th>
                            <th>Review</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rows as $b)
                            @php
                                $held =
                                    $b->status === 'pending'
                                    && $b->trip_status === 'scheduled'
                                    && strtotime($b->expires_at) > time();

                                $review = in_array(
                                    $b->payment_status,
                                    ['submitted', 'review_required'],
                                    true
                                );
                            @endphp

                            <tr>
                                <td>
                                    <strong>
                                        {{
                                            $b->passenger_name
                                                ?: $b->account_name
                                        }}
                                    </strong>

                                    <small>{{ $b->reference }}</small>
                                </td>

                                <td>
                                    {{ $b->origin }}
                                    →
                                    {{ $b->destination }}

                                    <small>
                                        {{
                                            date(
                                                'M j · g:i A',
                                                strtotime(
                                                    $b->scheduled_departure
                                                )
                                            )
                                        }}
                                    </small>
                                </td>

                                <td>
                                    <div class="br-proof-cell">
                                        @if($b->receipt_path)
                                            <a
                                                href="/bookings/{{ $b->id }}/proof"
                                                target="_blank"
                                                rel="noopener"
                                            >
                                                <img
                                                    class="br-thumb"
                                                    src="/bookings/{{ $b->id }}/proof"
                                                    alt="Receipt thumbnail"
                                                    loading="lazy"
                                                >
                                            </a>
                                        @endif

                                        <div>
                                            <strong>
                                                {{
                                                    $b->payment_reference
                                                        ?: 'No payment submitted'
                                                }}
                                            </strong>

                                            <small>
                                                {{
                                                    $b->payment_method
                                                        ?: '—'
                                                }}

                                                @if($b->submitted_at)
                                                    ·
                                                    {{
                                                        date(
                                                            'M j g:i A',
                                                            strtotime(
                                                                $b->submitted_at
                                                            )
                                                        )
                                                    }}
                                                @endif
                                            </small>

                                            @if($b->receipt_path)
                                                <a
                                                    href="/bookings/{{ $b->id }}/proof"
                                                    target="_blank"
                                                    rel="noopener"
                                                >
                                                    View receipt ↗
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        ₱{{ number_format($b->amount, 2) }}
                                    </strong>
                                </td>

                                <td>
                                    <span
                                        class="br-pill {{
                                            $review
                                                ? 'br-attention'
                                                : ''
                                        }}"
                                    >
                                        {{
                                            $review
                                                ? (
                                                    $held
                                                        ? 'Awaiting verification'
                                                        : 'Needs resolution'
                                                )
                                                : ucfirst(
                                                    str_replace(
                                                        '_',
                                                        ' ',
                                                        $b->status
                                                    )
                                                )
                                        }}
                                    </span>

                                    @if($review)
                                        <small>
                                            {{
                                                $held
                                                    ? 'Review before '
                                                        . date(
                                                            'g:i A',
                                                            strtotime(
                                                                $b->expires_at
                                                            )
                                                        )
                                                    : 'Seat hold closed'
                                            }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    <a
                                        class="br-primary"
                                        href="/admin/bookings/{{ $b->id }}"
                                    >
                                        {{
                                            $review
                                                ? 'Review payment'
                                                : 'View details'
                                        }}
                                        →
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="br-empty">
                                        <strong>
                                            No bookings in this view
                                        </strong>

                                        <p>
                                            New submitted payment proofs
                                            appear in Needs review.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="br-pagination">
                <span>
                    {{ $rows->total() }} booking(s)
                    · Page {{ $rows->currentPage() }}
                </span>

                @if($rows->previousPageUrl())
                    <a href="{{ $rows->previousPageUrl() }}">
                        ← Previous
                    </a>
                @endif

                @if($rows->nextPageUrl())
                    <a href="{{ $rows->nextPageUrl() }}">
                        Next →
                    </a>
                @endif
            </div>
        </section>
    @else
        @php($b = $selected)

        <a href="/admin/bookings?tab=review" class="br-back">
            ← Back to booking management
        </a>

        <div class="br-heading">
            <div>
                <p class="br-eyebrow">ADMIN PAYMENT REVIEW</p>

                <h1>Review payment</h1>

                <p>
                    {{ $b->reference }}
                    ·
                    {{ $b->passenger_name ?: $b->account_name }}
                </p>
            </div>

            <span class="br-pill br-attention">
                {{
                    ucfirst(
                        str_replace('_', ' ', $b->payment_status)
                    )
                }}
            </span>
        </div>

        @if(in_array(
            $b->payment_status,
            ['submitted', 'review_required'],
            true
        ))
            <div class="br-banner">
                @if($canApprove)
                    Verify the actual incoming GCash transaction
                    before approving.

                    <strong>
                        Review deadline:
                        {{
                            date(
                                'M j, g:i A',
                                strtotime($b->expires_at)
                            )
                        }}.
                    </strong>
                @else
                    This payment needs resolution.
                    Approval is unavailable because the reservation
                    is closed. Do not restore released seats.
                @endif
            </div>
        @endif

        <div class="br-review-grid">
            <section class="br-card">
                <h2>Uploaded payment receipt</h2>

                <p class="br-muted">
                    Open the original to zoom.
                    Download is optional.
                </p>

                @if($b->receipt_path)
                    <a
                        href="/bookings/{{ $b->id }}/proof"
                        target="_blank"
                        rel="noopener"
                        class="br-proof-link"
                    >
                        <img
                            class="br-proof"
                            src="/bookings/{{ $b->id }}/proof"
                            alt="Payment receipt for {{ $b->reference }}"
                        >
                    </a>

                    <div class="br-links">
                        <a
                            href="/bookings/{{ $b->id }}/proof"
                            target="_blank"
                            rel="noopener"
                        >
                            Open full-size receipt ↗
                        </a>

                        <a href="/bookings/{{ $b->id }}/receipt">
                            Download original
                        </a>
                    </div>
                @else
                    <div class="br-empty">
                        No receipt image is available
                        for this booking.
                    </div>
                @endif
            </section>

            <div class="br-review-column">
                <section class="br-card">
                    <h2>Verify payment</h2>

                    <dl class="br-facts">
                        <div>
                            <dt>Booking amount</dt>

                            <dd class="br-amount">
                                ₱{{ number_format($b->amount, 2) }}
                            </dd>
                        </div>

                        <div>
                            <dt>Payment method</dt>
                            <dd>{{ $b->payment_method ?: '—' }}</dd>
                        </div>

                        <div>
                            <dt>Transaction reference</dt>

                            <dd>
                                <code>
                                    {{
                                        $b->payment_reference
                                            ?: 'Not submitted'
                                    }}
                                </code>

                                @if($b->payment_reference)
                                    <button
                                        type="button"
                                        class="br-copy"
                                        data-copy="{{ $b->payment_reference }}"
                                    >
                                        Copy
                                    </button>
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt>Submitted</dt>

                            <dd>
                                {{
                                    $b->submitted_at
                                        ? date(
                                            'M j, Y · g:i A',
                                            strtotime($b->submitted_at)
                                        )
                                        : '—'
                                }}
                            </dd>
                        </div>
                    </dl>

                    @if($canApprove)
                        <form
                            action="/admin/bookings/{{ $b->id }}/decision"
                            method="post"
                            data-br-confirm="Confirm this payment and reservation?"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="action"
                                value="approve"
                            >

                            <label class="br-check">
                                <input
                                    type="checkbox"
                                    name="payment_verified"
                                    value="1"
                                    required
                                >

                                <span>
                                    I matched the actual incoming
                                    GCash transaction, reference,
                                    recipient and exact amount.
                                </span>
                            </label>

                            <button
                                type="submit"
                                class="br-primary br-full"
                            >
                                Approve payment &amp; confirm booking
                            </button>
                        </form>
                    @endif

                    @if(
                        in_array(
                            $b->payment_status,
                            ['submitted', 'review_required'],
                            true
                        )
                        && $b->refund_status !== 'refunded'
                    )
                        <details class="br-reject">
                            <summary>Reject payment proof</summary>

                            <form
                                action="/admin/bookings/{{ $b->id }}/decision"
                                method="post"
                                data-br-confirm="Reject this proof? A pending booking will be cancelled and its seats released."
                            >
                                @csrf

                                <input
                                    type="hidden"
                                    name="action"
                                    value="reject"
                                >

                                <label>
                                    Reason shown to passenger

                                    <textarea
                                        name="note"
                                        maxlength="500"
                                        required
                                        placeholder="Explain why payment could not be verified"
                                    >{{ old('note') }}</textarea>
                                </label>

                                <button
                                    type="submit"
                                    class="br-danger"
                                >
                                    Reject proof
                                </button>

                                <p class="br-muted">
                                    This does not refund any money.
                                    If funds were received,
                                    resolve them separately.
                                </p>
                            </form>
                        </details>
                    @endif

                    @if($b->review_note)
                        <p class="br-muted">
                            <strong>Latest review note:</strong>
                            {{ $b->review_note }}
                        </p>
                    @endif
                </section>

                <section class="br-card">
                    <h2>Reservation details</h2>

                    <dl class="br-facts">
                        <div>
                            <dt>Route</dt>

                            <dd>
                                {{ $b->origin }}
                                →
                                {{ $b->destination }}
                            </dd>
                        </div>

                        <div>
                            <dt>Departure</dt>

                            <dd>
                                {{
                                    date(
                                        'M j, Y · g:i A',
                                        strtotime($b->scheduled_departure)
                                    )
                                }}
                            </dd>
                        </div>

                        <div>
                            <dt>Passengers</dt>
                            <dd>{{ $b->passengers }}</dd>
                        </div>

                        <div>
                            <dt>Booking status</dt>

                            <dd>
                                {{
                                    ucfirst(
                                        str_replace('_', ' ', $b->status)
                                    )
                                }}
                            </dd>
                        </div>

                        <div>
                            <dt>Contact</dt>

                            <dd>
                                {{ $b->passenger_contact ?: $b->email }}
                            </dd>
                        </div>
                    </dl>

                    <div class="br-members">
                        @foreach($members as $member)
                            <p>
                                <strong>
                                    {{ $member['name'] ?? 'Passenger' }}
                                </strong>

                                · Seat {{ $member['seat'] ?? '—' }}
                                ·
                                {{
                                    ucfirst(
                                        $member['fare_type'] ?? 'regular'
                                    )
                                }}
                            </p>
                        @endforeach
                    </div>
                </section>

                @if(
                    in_array(
                        $b->status,
                        ['cancelled', 'expired'],
                        true
                    )
                    && in_array(
                        $b->payment_status,
                        ['paid', 'review_required'],
                        true
                    )
                    && $b->refund_status !== 'refunded'
                )
                    <section class="br-card">
                        <h2>Resolve received payment</h2>

                        <p class="br-muted">
                            Process the refund outside TranspoLink first.
                            This form records a completed refund;
                            it does not transfer money.
                        </p>

                        <form
                            action="/admin/bookings/{{ $b->id }}/decision"
                            method="post"
                            data-br-confirm="Record an already completed refund?"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="action"
                                value="refund"
                            >

                            <label>
                                Refund transaction reference

                                <input
                                    name="refund_reference"
                                    maxlength="100"
                                    required
                                >
                            </label>

                            <label>
                                Resolution note

                                <textarea
                                    name="note"
                                    maxlength="500"
                                    required
                                ></textarea>
                            </label>

                            <button class="br-primary" type="submit">
                                Record completed refund
                            </button>
                        </form>
                    </section>
                @endif

                @if($b->status === 'confirmed')
                    <section class="br-card">
                        <h2>Trip operations</h2>

                        <div class="br-links">
                            @foreach([
                                'checkin' => 'Check in passenger',
                                'noshow' => 'Mark no-show'
                            ] as $action => $label)
                                <form
                                    action="/admin/bookings/{{ $b->id }}/decision"
                                    method="post"
                                    data-br-confirm="{{ $label }}?"
                                >
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="{{ $action }}"
                                    >

                                    <button
                                        class="br-secondary"
                                        type="submit"
                                    >
                                        {{ $label }}
                                    </button>
                                </form>
                            @endforeach
                        </div>

                        <p class="br-muted">
                            Check-in opens two hours before departure.
                            No-show is available after departure.
                        </p>
                    </section>
                @endif
            </div>
        </div>
    @endif
</div>

<script src="/assets/booking-review.js?v=1" defer></script>
@endsection