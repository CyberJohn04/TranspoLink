@if(auth()->user()?->role === 'admin')
    <link
        rel="stylesheet"
        href="/assets/booking-review.css?v=2"
    >

    @php
        $reviewSnapshot =
            \App\Http\Controllers\BookingReviewController::snapshot();
    @endphp

    <div
        hidden
        id="br-notification-state"
        data-count="{{ $reviewSnapshot['count'] }}"
        data-version="{{ $reviewSnapshot['version'] }}"
        data-url="/admin/bookings/review-count"
    ></div>

    <div
        id="br-queue-notice"
        class="br-queue-notice"
        role="status"
        hidden
    >
        <span>Payment review queue updated.</span>

        <a href="/admin/bookings?tab=review">
            Review payments →
        </a>

        <button
            type="button"
            data-dismiss-review
            aria-label="Dismiss notification"
        >
            ×
        </button>
    </div>

    <script
        src="/assets/booking-review.js?v=1"
        defer
    ></script>
@endif