@extends('layout')

@section('content')
<style>
    #tl-checkout {
        --navy: #1d3079;
        --ink: #172b50;
        --orange: #fa7419;
        --muted: #667791;
        --border: #dfe6f0;
        --surface: #fff;
        box-sizing: border-box;
        max-width: 1280px;
        margin: 0 auto;
        padding: 32px 0 70px;
        color: var(--ink);
        font-family: 'DM Sans', 'Avenir Next', Arial, sans-serif;
    }

    #tl-checkout *,
    #tl-checkout *::before,
    #tl-checkout *::after {
        box-sizing: border-box;
    }

    #tl-checkout [hidden] {
        display: none !important;
    }

    #tl-checkout a {
        color: #41658e;
        text-decoration: none;
    }

    #tl-checkout a:hover {
        text-decoration: underline;
    }

    #tl-checkout .back-link {
        display: inline-block;
        margin-bottom: 17px;
        font-size: 14px;
    }

    #tl-checkout h1 {
        margin: 0;
        font-size: clamp(29px, 3.2vw, 38px);
        line-height: 1.17;
        letter-spacing: -.045em;
    }

    #tl-checkout .route-intro {
        margin: 7px 0 27px;
        color: var(--muted);
        font-size: 16px;
    }

    #tl-checkout .progress {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 25px;
        padding: 16px 22px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: var(--surface);
    }

    #tl-checkout .progress-step {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        color: #8290a6;
        font-size: 14px;
        white-space: nowrap;
    }

    #tl-checkout .progress-step::after {
        flex: 1;
        min-width: 8px;
        height: 2px;
        margin: 0 9px 0 14px;
        background: #e2e8f0;
        content: '';
    }

    #tl-checkout .progress-step:last-child::after {
        display: none;
    }

    #tl-checkout .step-number {
        display: grid;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        place-items: center;
        border-radius: 50%;
        background: #edf1f6;
        color: #74859d;
        font-size: 12px;
        font-weight: 800;
    }

    #tl-checkout .progress-step.is-current {
        color: var(--ink);
        font-weight: 800;
    }

    #tl-checkout .progress-step.is-current .step-number {
        background: var(--orange);
        color: #fff;
    }

    #tl-checkout .progress-step.is-done .step-number {
        background: var(--navy);
        color: #fff;
    }

    #tl-checkout .workspace {
        display: grid;
        grid-template-columns: 345px minmax(0, 1fr);
        gap: 24px;
        align-items: stretch;
    }

    #tl-checkout .card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--surface);
    }

    #tl-checkout .trip-header {
        padding: 18px 25px;
        background: var(--navy);
        color: #fff;
        font-size: 16px;
        font-weight: 850;
        letter-spacing: .03em;
    }

    #tl-checkout .trip-body {
        padding: 24px 25px 21px;
    }

    #tl-checkout .location-label {
        margin: 0 0 7px;
        color: #788aa4;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .075em;
    }

    #tl-checkout .location-value {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        line-height: 1.35;
    }

    #tl-checkout .destination {
        margin-top: 22px;
    }

    #tl-checkout .divider {
        height: 1px;
        margin: 20px 0 13px;
        background: var(--border);
    }

    #tl-checkout .trip-row {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        padding: 7px 0;
        color: var(--muted);
        font-size: 14px;
    }

    #tl-checkout .trip-row strong {
        color: var(--ink);
        font-size: 14px;
        text-align: right;
    }

    #tl-checkout .trip-row.fare-row {
        align-items: center;
    }

    #tl-checkout .trip-row.fare-row strong {
        color: var(--navy);
        font-size: 19px;
    }

    #tl-checkout .fare-note {
        margin: 6px 0 0;
        padding: 7px 12px;
        border-radius: 8px;
        background: #fff2e8;
        color: #b85b16;
        font-size: 11px;
        font-weight: 750;
    }

    #tl-checkout .form-card {
        padding: 27px 30px 30px;
    }

    #tl-checkout h2 {
        margin: 0;
        font-size: 23px;
        line-height: 1.25;
        letter-spacing: -.025em;
    }

    #tl-checkout .section-subtitle {
        margin: 5px 0 17px;
        color: var(--muted);
        font-size: 14px;
    }

    #tl-checkout .form-rule {
        height: 1px;
        margin-bottom: 22px;
        background: var(--border);
    }

    #tl-checkout .fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 27px 19px;
    }

    #tl-checkout .field {
        display: block;
        min-width: 0;
        color: #354b69;
        font-size: 13px;
        font-weight: 800;
    }

    #tl-checkout .field input,
    #tl-checkout .field select {
        display: block;
        width: 100%;
        height: 55px;
        margin-top: 9px;
        padding: 0 15px;
        border: 1px solid #c9d5e5;
        border-radius: 10px;
        outline: none;
        background: #fff;
        color: var(--ink);
        font: inherit;
        font-size: 15px;
        font-weight: 500;
    }

    #tl-checkout .field input:focus,
    #tl-checkout .field select:focus {
        border-color: var(--orange);
        box-shadow: 0 0 0 3px rgba(250, 116, 25, .13);
    }

    #tl-checkout .notice {
        margin-top: 24px;
        padding: 15px 18px;
        border-left: 5px solid var(--orange);
        border-radius: 9px;
        background: #fff8f1;
        color: #775539;
        font-size: 14px;
        line-height: 1.5;
    }

    #tl-checkout .error {
        margin: 0 0 19px;
        padding: 13px 16px;
        border-radius: 9px;
        background: #fff0ed;
        color: #a42520;
        font-size: 14px;
    }

    #tl-checkout .review-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        padding: 12px 0;
        border-bottom: 1px solid #e9edf3;
        font-size: 14px;
    }

    #tl-checkout .review-row span {
        color: var(--muted);
    }

    #tl-checkout .review-row strong {
        text-align: right;
        overflow-wrap: anywhere;
    }

    #tl-checkout .review-total strong {
        color: var(--navy);
        font-size: 20px;
    }

    #tl-checkout .agreement {
        display: flex;
        gap: 11px;
        align-items: flex-start;
        margin-top: 20px;
        font-size: 14px;
        line-height: 1.45;
    }

    #tl-checkout .agreement input {
        flex: none;
        width: 17px;
        height: 17px;
        margin: 2px 0 0;
        accent-color: var(--orange);
    }

    #tl-checkout .bottom-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-top: 24px;
        padding: 14px 25px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: #fff;
    }

    #tl-checkout .bottom-help {
        display: flex;
        align-items: center;
        gap: 32px;
        color: var(--muted);
        font-size: 13px;
    }

    #tl-checkout .bottom-help strong {
        color: #7587a3;
        white-space: nowrap;
    }

    #tl-checkout .bottom-actions {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    #tl-checkout button {
        min-height: 47px;
        padding: 11px 25px;
        border: 0;
        border-radius: 10px;
        background: var(--orange);
        color: #fff;
        font: inherit;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
    }

    #tl-checkout button:hover {
        background: #e76610;
    }

    #tl-checkout button:focus-visible,
    #tl-checkout a:focus-visible {
        outline: 3px solid #f9ad74;
        outline-offset: 3px;
    }

    #tl-checkout .edit-button {
        background: #ecf0f5;
        color: var(--ink);
    }

    #tl-checkout .edit-button:hover {
        background: #dde5ef;
    }

    #tl-checkout .form-card form {
        margin: 0;
    }

    @media (max-width: 1000px) {
        #tl-checkout {
            padding: 25px 16px 60px;
        }

        #tl-checkout .workspace {
            grid-template-columns: 300px minmax(0, 1fr);
            gap: 16px;
        }

        #tl-checkout .fields {
            gap: 18px 14px;
        }

        #tl-checkout .form-card {
            padding: 24px;
        }
    }

    @media (max-width: 760px) {
        #tl-checkout {
            padding: 23px 14px 55px;
        }

        #tl-checkout .workspace {
            grid-template-columns: 1fr;
        }

        #tl-checkout .progress {
            gap: 4px;
            padding: 12px 9px;
        }

        #tl-checkout .progress-step {
            flex-direction: column;
            gap: 6px;
            font-size: 10px;
            text-align: center;
            white-space: normal;
        }

        #tl-checkout .progress-step::after {
            display: none;
        }

        #tl-checkout .trip-body {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 12px;
            padding: 20px;
        }

        #tl-checkout .trip-body .destination {
            margin: 0;
        }

        #tl-checkout .trip-body .divider,
        #tl-checkout .trip-row,
        #tl-checkout .fare-note {
            grid-column: 1 / -1;
        }

        #tl-checkout .trip-header {
            padding: 15px 20px;
        }

        #tl-checkout .bottom-bar {
            align-items: stretch;
            flex-direction: column;
            padding: 17px;
        }

        #tl-checkout .bottom-help {
            gap: 10px;
            flex-wrap: wrap;
        }

        #tl-checkout .bottom-actions {
            justify-content: flex-end;
        }
    }

    @media (max-width: 520px) {
        #tl-checkout .fields {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        #tl-checkout .form-card {
            padding: 21px 18px;
        }

        #tl-checkout .location-value {
            font-size: 14px;
        }

        #tl-checkout .bottom-actions {
            flex-wrap: wrap;
        }

        #tl-checkout .bottom-actions button {
            flex: 1 1 auto;
        }

        #tl-checkout .bottom-help span {
            display: block;
        }
    }

    @media (prefers-reduced-motion: no-preference) {
        #tl-checkout button {
            transition: background .2s ease, transform .2s ease;
        }

        #tl-checkout button:hover {
            transform: translateY(-1px);
        }
    }
</style>

<div id="tl-checkout">
    <a class="back-link" href="/schedules">← &nbsp;Back to departures</a>

    <h1>Complete your booking</h1>
    <p class="route-intro">
        {{ $trip->origin }} &nbsp;→&nbsp; {{ $trip->destination }}
    </p>

    <nav class="progress" aria-label="Booking progress">
        <div class="progress-step is-current" id="tl-step-one" aria-current="step">
            <span class="step-number">01</span>
            <span>Passenger details</span>
        </div>
        <div class="progress-step" id="tl-step-two">
            <span class="step-number">02</span>
            <span>Review booking</span>
        </div>
        <div class="progress-step">
            <span class="step-number">03</span>
            <span>Payment</span>
        </div>
        <div class="progress-step">
            <span class="step-number">04</span>
            <span>Status</span>
        </div>
    </nav>

    <div class="workspace">
        <aside class="card trip-card" aria-label="Your trip and fare summary">
            <div class="trip-header">YOUR TRIP</div>

            <div class="trip-body">
                <div>
                    <p class="location-label">FROM</p>
                    <p class="location-value">{{ $trip->origin }}</p>
                </div>

                <div class="destination">
                    <p class="location-label">TO</p>
                    <p class="location-value">{{ $trip->destination }}</p>
                </div>

                <div class="divider"></div>

                <div class="trip-row">
                    <span>Departure</span>
                    <strong>
                        {{ date('M j, Y · g:i A', strtotime($trip->scheduled_departure)) }}
                    </strong>
                </div>

                <div class="trip-row">
                    <span>Bus</span>
                    <strong>{{ $trip->unit_number ?? 'Assigned bus' }}</strong>
                </div>

                <div class="trip-row">
                    <span>Available seats</span>
                    <strong>{{ $trip->available }}</strong>
                </div>

                <div class="divider"></div>

                <div class="trip-row fare-row">
                    <span>Fare per passenger</span>
                    <strong id="tl-unit">
                        ₱{{ number_format($trip->fare, 2) }}
                    </strong>
                </div>

                <div class="trip-row fare-row">
                    <span>Estimated total</span>
                    <strong id="tl-total">
                        ₱{{ number_format($trip->fare, 2) }}
                    </strong>
                </div>

                <p class="fare-note">
                    Final fare and availability are checked before payment.
                </p>
            </div>
        </aside>

        <div class="card form-card">
            @if($errors->any())
                <div class="error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                id="tl-book-form"
                action="/trips/{{ $trip->id }}/book"
                method="post"
            >
                @csrf

                <section id="tl-details" aria-labelledby="tl-details-heading">
                    <h2 id="tl-details-heading">Passenger details</h2>

                    <p class="section-subtitle">
                        Enter the details of the lead passenger.
                    </p>

                    <div class="form-rule"></div>

                    <div class="fields">
                        <label class="field">
                            Full name
                            <input
                                id="tl-name"
                                name="passenger_name"
                                type="text"
                                maxlength="120"
                                value="{{ old('passenger_name', auth()->user()->name) }}"
                                autocomplete="name"
                                required
                            >
                        </label>

                        <label class="field">
                            Contact number
                            <input
                                id="tl-contact"
                                name="passenger_contact"
                                type="tel"
                                maxlength="30"
                                value="{{ old('passenger_contact', auth()->user()->contact_number) }}"
                                autocomplete="tel"
                                required
                            >
                        </label>

                        <label class="field">
                            Number of passengers
                            <input
                                id="tl-pax"
                                name="passengers"
                                type="number"
                                min="1"
                                max="{{ min(20, $trip->available) }}"
                                value="{{ old('passengers', 1) }}"
                                required
                            >
                        </label>

                        <label class="field">
                            Fare category
                            <select id="tl-fare" name="fare_type" required>
                                <option
                                    value="regular"
                                    @selected(old('fare_type', 'regular') === 'regular')
                                >
                                    Regular fare
                                </option>

                                <option
                                    value="student"
                                    @selected(old('fare_type') === 'student')
                                >
                                    Student (valid ID required)
                                </option>

                                <option
                                    value="senior"
                                    @selected(old('fare_type') === 'senior')
                                >
                                    Senior citizen (valid ID required)
                                </option>

                                <option
                                    value="pwd"
                                    @selected(old('fare_type') === 'pwd')
                                >
                                    PWD (valid ID required)
                                </option>
                            </select>
                        </label>

                        <label class="field" id="tl-id-wrap" hidden>
                            Discount ID number
                            <input
                                id="tl-id"
                                name="discount_id"
                                type="text"
                                maxlength="80"
                                value="{{ old('discount_id') }}"
                                placeholder="Present the original ID when boarding"
                            >
                        </label>
                    </div>

                    <div class="notice">
                        Discounted fare? Bring the original valid ID when boarding.
                        Discounted bookings are limited to one passenger.
                    </div>
                </section>

                <section
                    id="tl-review"
                    aria-labelledby="tl-review-heading"
                    hidden
                >
                    <h2 id="tl-review-heading">Review your booking</h2>

                    <p class="section-subtitle">
                        Check your trip, passenger details, and estimated fare.
                    </p>

                    <div class="form-rule"></div>

                    <div class="review-row">
                        <span>Passenger</span>
                        <strong id="tl-review-name"></strong>
                    </div>

                    <div class="review-row">
                        <span>Contact</span>
                        <strong id="tl-review-contact"></strong>
                    </div>

                    <div class="review-row">
                        <span>Passengers</span>
                        <strong id="tl-review-pax"></strong>
                    </div>

                    <div class="review-row">
                        <span>Fare category</span>
                        <strong id="tl-review-fare"></strong>
                    </div>

                    <div class="review-row" id="tl-review-id-row" hidden>
                        <span>Discount ID</span>
                        <strong id="tl-review-id"></strong>
                    </div>

                    <div class="review-row review-total">
                        <span>Estimated total</span>
                        <strong id="tl-review-total"></strong>
                    </div>

                    <div class="notice">
                        Slots are held only after you confirm. The hold ends
                        before the 30-minute booking cutoff. Payment details
                        require SMTC verification.
                    </div>

                    <label class="agreement">
                        <input
                            type="checkbox"
                            name="agree"
                            value="1"
                            required
                        >
                        <span>
                            I have reviewed the trip, fare, and passenger
                            information.
                        </span>
                    </label>
                </section>
            </form>
        </div>
    </div>

    <div class="bottom-bar">
        <div class="bottom-help">
            <strong id="tl-progress-label">Step 1 of 4</strong>
            <span id="tl-progress-help">
                Your details are reviewed before a booking is reserved.
            </span>
        </div>

        <div class="bottom-actions">
            <button
                class="edit-button"
                type="button"
                id="tl-edit-button"
                hidden
            >
                ← Edit details
            </button>

            <button type="button" id="tl-review-button">
                Review booking &nbsp;→
            </button>

            <button
                type="submit"
                form="tl-book-form"
                id="tl-submit-button"
                hidden
            >
                Reserve slots &nbsp;→
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    const root = document.getElementById('tl-checkout');
    const form = document.getElementById('tl-book-form');

    if (!root || !form) return;

    const name = document.getElementById('tl-name');
    const contact = document.getElementById('tl-contact');
    const pax = document.getElementById('tl-pax');
    const fare = document.getElementById('tl-fare');
    const discountId = document.getElementById('tl-id');
    const details = document.getElementById('tl-details');
    const review = document.getElementById('tl-review');
    const editButton = document.getElementById('tl-edit-button');
    const reviewButton = document.getElementById('tl-review-button');
    const submitButton = document.getElementById('tl-submit-button');

    const baseFare = @json((float) $trip->fare);
    const regularMax = @json(min(20, $trip->available));

    const money = amount =>
        '₱' + amount.toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

    function updateFare() {
        const discounted = fare.value !== 'regular';
        const unit = discounted
            ? Math.round(baseFare * .8)
            : baseFare;

        document.getElementById('tl-id-wrap').hidden = !discounted;
        discountId.required = discounted;
        pax.max = discounted ? '1' : String(regularMax);
        pax.setCustomValidity('');

        document.getElementById('tl-unit').textContent = money(unit);
        document.getElementById('tl-total').textContent =
            money(unit * (Number(pax.value) || 0));

        return unit;
    }

    function showReview() {
        updateFare();

        const inputs = [name, contact, pax, fare];

        if (fare.value !== 'regular') {
            inputs.push(discountId);
        }

        for (const input of inputs) {
            if (!input.reportValidity()) return;
        }

        if (fare.value !== 'regular' && Number(pax.value) !== 1) {
            pax.setCustomValidity(
                'Discounted bookings are limited to one passenger.'
            );
            pax.reportValidity();
            pax.setCustomValidity('');
            return;
        }

        document.getElementById('tl-review-name').textContent =
            name.value.trim();

        document.getElementById('tl-review-contact').textContent =
            contact.value.trim();

        document.getElementById('tl-review-pax').textContent =
            pax.value;

        document.getElementById('tl-review-fare').textContent =
            fare.options[fare.selectedIndex].text;

        document.getElementById('tl-review-id-row').hidden =
            fare.value === 'regular';

        document.getElementById('tl-review-id').textContent =
            discountId.value.trim();

        document.getElementById('tl-review-total').textContent =
            document.getElementById('tl-total').textContent;

        details.hidden = true;
        review.hidden = false;

        document.getElementById('tl-step-one')
            .classList.remove('is-current');

        document.getElementById('tl-step-one')
            .classList.add('is-done');

        document.getElementById('tl-step-one')
            .removeAttribute('aria-current');

        document.getElementById('tl-step-two')
            .classList.add('is-current');

        document.getElementById('tl-step-two')
            .setAttribute('aria-current', 'step');

        editButton.hidden = false;
        reviewButton.hidden = true;
        submitButton.hidden = false;

        document.getElementById('tl-progress-label').textContent =
            'Step 2 of 4';

        document.getElementById('tl-progress-help').textContent =
            'Confirm your details to reserve available slots.';

        root.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function showDetails() {
        review.hidden = true;
        details.hidden = false;

        document.getElementById('tl-step-two')
            .classList.remove('is-current');

        document.getElementById('tl-step-two')
            .removeAttribute('aria-current');

        document.getElementById('tl-step-one')
            .classList.remove('is-done');

        document.getElementById('tl-step-one')
            .classList.add('is-current');

        document.getElementById('tl-step-one')
            .setAttribute('aria-current', 'step');

        editButton.hidden = true;
        reviewButton.hidden = false;
        submitButton.hidden = true;

        document.getElementById('tl-progress-label').textContent =
            'Step 1 of 4';

        document.getElementById('tl-progress-help').textContent =
            'Your details are reviewed before a booking is reserved.';
    }

    fare.addEventListener('change', updateFare);
    pax.addEventListener('input', updateFare);
    reviewButton.addEventListener('click', showReview);
    editButton.addEventListener('click', showDetails);

    form.addEventListener('submit', function (event) {
        if (review.hidden) {
            event.preventDefault();
            showReview();
        }
    });

    updateFare();
})();
</script>
@endsection