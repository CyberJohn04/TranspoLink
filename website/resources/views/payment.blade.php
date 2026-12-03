@extends('layout')

@section('content')
<style>
body:has(#tl-payment) {
    background: #eaf3ff !important;
}

body:has(#tl-payment) .topbar,
body:has(#tl-payment) .navigation,
body:has(#tl-payment) .shell main > footer {
    display: none !important;
}

body:has(#tl-payment) .shell,
body:has(#tl-payment) .shell main {
    width: 100% !important;
    max-width: none !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    background: transparent !important;
}

body:has(#tl-payment) .shell main > .notice {
    max-width: 1200px;
    margin: 12px auto !important;
}

#tl-payment {
    --ink: #172b50;
    --navy: #1d3079;
    --orange: #fa7419;
    --muted: #667791;

    position: relative;
    min-height: 100vh;
    padding: 28px 24px 70px;
    color: var(--ink);
    font-family: 'DM Sans', 'Avenir Next', Arial, sans-serif;

    background:
        radial-gradient(
            circle at 12% 78%,
            rgba(255, 178, 114, .72),
            transparent 30%
        ),
        radial-gradient(
            circle at 90% 8%,
            rgba(255, 179, 118, .74),
            transparent 29%
        ),
        radial-gradient(
            circle at 51% 14%,
            rgba(136, 192, 251, .83),
            transparent 48%
        ),
        linear-gradient(
            125deg,
            #e8f3ff,
            #dceafa 66%,
            #f5f7fb
        );
}

#tl-payment,
#tl-payment *,
#tl-payment *::before,
#tl-payment *::after {
    box-sizing: border-box;
}

#tl-payment [hidden] {
    display: none !important;
}

#tl-payment .wrap {
    width: min(1200px, 100%);
    margin: 0 auto;
}

#tl-payment .top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 23px;
}

#tl-payment a,
#tl-payment .text-button {
    color: var(--ink);
    text-decoration: none;
}

#tl-payment a:hover,
#tl-payment .text-button:hover {
    text-decoration: underline;
}

#tl-payment .back {
    font-size: 13px;
    white-space: nowrap;
}

#tl-payment .tl-logo {
    color: var(--navy);
    font-size: 27px;
    font-style: italic;
    font-weight: 900;
    letter-spacing: -.06em;
    line-height: 1;
}

#tl-payment .tl-logo span {
    color: var(--orange);
}

#tl-payment .tl-logo small {
    display: block;
    margin-top: 6px;
    color: #3e526f;
    font-size: 10px;
    font-style: normal;
    font-weight: 600;
    letter-spacing: .01em;
}

#tl-payment .progress {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 8px;
    margin: 0 0 28px;
    padding: 14px 19px;
    border: 1px solid rgba(255, 255, 255, .8);
    border-radius: 13px;
    background: rgba(255, 255, 255, .53);
    box-shadow: 0 8px 22px rgba(34, 55, 91, .08);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
}

#tl-payment .step {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    color: #667993;
    font-size: 13px;
    font-weight: 650;
}

#tl-payment .step::after {
    flex: 1;
    height: 2px;
    min-width: 8px;
    margin: 0 10px;
    background: #d8e2ee;
    content: '';
}

#tl-payment .step:last-child::after {
    display: none;
}

#tl-payment .step-number {
    display: grid;
    flex: 0 0 32px;
    width: 32px;
    height: 32px;
    place-items: center;
    border-radius: 50%;
    background: #edf2f7;
    color: #687d98;
    font-size: 12px;
    font-weight: 800;
}

#tl-payment .step.done .step-number {
    background: var(--navy);
    color: #fff;
}

#tl-payment .step.current {
    color: var(--ink);
    font-weight: 800;
}

#tl-payment .step.current .step-number {
    background: var(--orange);
    color: #fff;
}

#tl-payment .columns {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: clamp(28px, 5vw, 72px);
    align-items: start;
}

#tl-payment .column-head {
    display: flex;
    flex-direction: column;
    justify-content: end;
    min-height: 76px;
    padding-bottom: 14px;
}

#tl-payment h1 {
    margin: 0;
    color: #111c30;
    font-size: clamp(25px, 2.4vw, 32px);
    letter-spacing: -.04em;
    line-height: 1.17;
}

#tl-payment .subhead {
    margin: 5px 0 0;
    color: #4e627f;
    font-size: 13px;
}

#tl-payment .merchant {
    align-items: center;
    text-align: center;
    justify-content: center;
}

#tl-payment .merchant-mark {
    display: grid;
    width: 37px;
    height: 37px;
    place-items: center;
    margin-bottom: 5px;
    border: 1px solid rgba(255, 255, 255, .85);
    border-radius: 8px;
    background: rgba(255, 255, 255, .48);
    color: var(--navy);
    font-size: 16px;
    font-weight: 900;
    box-shadow: 0 4px 11px rgba(24, 43, 77, .13);
}

#tl-payment .merchant-name {
    margin: 0;
    font-size: 11px;
    font-weight: 850;
    letter-spacing: .015em;
}

#tl-payment .glass {
    border: 1px solid rgba(255, 255, 255, .85);
    border-radius: 13px;
    background: rgba(255, 255, 255, .46);
    box-shadow:
        0 10px 23px rgba(28, 49, 84, .12),
        inset 0 1px 0 rgba(255, 255, 255, .6);
    backdrop-filter: blur(17px);
    -webkit-backdrop-filter: blur(17px);
}

#tl-payment h2 {
    margin: 0;
    color: #17243b;
    font-size: 18px;
    letter-spacing: -.02em;
}

#tl-payment p {
    line-height: 1.5;
}

#tl-payment .method-card {
    padding: 21px 20px 25px;
}

#tl-payment .wallets {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-top: 18px;
}

#tl-payment .wallet {
    display: grid;
    min-height: 66px;
    place-items: center;
    padding: 7px 5px;
    border: 1px solid rgba(255, 255, 255, .95);
    border-radius: 8px;
    background: rgba(255, 255, 255, .52);
    box-shadow: 0 4px 10px rgba(25, 45, 75, .12);
    font: inherit;
    cursor: pointer;
    transition: transform .18s ease, background .18s ease;
}

#tl-payment .wallet:hover,
#tl-payment .wallet:focus-visible {
    transform: translateY(-2px);
    background: #fff;
}

#tl-payment .wallet strong {
    display: block;
    font-size: clamp(15px, 1.6vw, 20px);
    white-space: nowrap;
}

#tl-payment .wallet small {
    display: block;
    font-size: 9px;
}

#tl-payment .maya {
    color: #0ca870;
}

#tl-payment .qrph {
    color: #2450a1;
}

#tl-payment .gcash {
    color: #075bc9;
}

#tl-payment .instruction {
    margin-top: 15px;
    padding: 17px 20px;
}

#tl-payment .instruction p {
    margin: 6px 0 0;
    font-size: 12px;
}

#tl-payment .notice-pay {
    margin: 16px 0 0;
    padding: 13px 16px;
    border-radius: 8px;
    background: rgba(255, 235, 215, .7);
    color: #704c31;
    font-size: 12px;
    line-height: 1.55;
}

#tl-payment .hint {
    margin: 19px 0;
    font-size: 13px;
    font-weight: 750;
}

#tl-payment .qr-card {
    padding: 19px 20px;
}

#tl-payment .caption {
    margin: 5px 0 14px;
    color: #52647e;
    font-size: 12px;
}

#tl-payment .qr-area {
    display: flex;
    justify-content: center;
    margin-bottom: 15px;
}

#tl-payment .qr-window {
    position: relative;
    flex: 0 0 242px;
    width: 242px;
    height: 242px;
    overflow: hidden;
    border: 5px solid #fff;
    border-radius: 9px;
    background: #fff;
    box-shadow: 0 6px 14px rgba(24, 47, 83, .16);
}

#tl-payment .qr-window img {
    position: absolute;
    top: -306px;
    left: -177px;
    display: block;
    width: 588px !important;
    height: 1307px !important;
    max-width: none !important;
    object-fit: fill;
}

#tl-payment .qr-error {
    max-width: 300px;
    padding: 25px;
    border-radius: 8px;
    background: #fff;
    color: #9d321a;
    font-size: 13px;
    text-align: center;
}

#tl-payment .amount {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 4px 0 12px;
    border-bottom: 1px solid rgba(29, 48, 79, .17);
    font-size: 13px;
}

#tl-payment .amount strong {
    color: var(--navy);
    font-size: 21px;
}

#tl-payment .qr-foot {
    margin: 11px 0 0;
    font-size: 12px;
}

#tl-payment .action {
    display: block;
    width: 100%;
    min-height: 46px;
    margin-top: 13px;
    padding: 10px 16px;
    border: 0;
    border-radius: 9px;
    background: var(--orange);
    box-shadow: 0 6px 13px rgba(244, 105, 18, .28);
    color: #fff;
    font: inherit;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
}

#tl-payment .action:hover {
    background: #e8640d;
}

#tl-payment .action:disabled {
    opacity: .55;
    box-shadow: none;
    cursor: not-allowed;
}

#tl-payment .text-button {
    margin-top: 17px;
    padding: 0;
    border: 0;
    background: transparent;
    font: inherit;
    font-size: 13px;
    cursor: pointer;
}

#tl-payment button:focus-visible,
#tl-payment input:focus-visible,
#tl-payment a:focus-visible {
    outline: 3px solid #f9a46a;
    outline-offset: 3px;
}

#tl-payment .reference-card {
    padding: 21px;
}

#tl-payment .reference-card p {
    margin: 7px 0 18px;
    font-size: 13px;
}

#tl-payment .reference-card label {
    display: block;
    font-size: 13px;
    font-weight: 750;
}

#tl-payment .reference-card input {
    display: block;
    width: 100%;
    min-height: 46px;
    margin-top: 8px;
    padding: 10px 12px;
    border: 1px solid #b9c9db;
    border-radius: 8px;
    background: rgba(255, 255, 255, .87);
    color: var(--ink);
    font: inherit;
}

#tl-payment .reference-card .fine {
    margin: 14px 0 0;
    font-size: 12px;
}

#tl-payment .order {
    padding: 21px 20px;
}

#tl-payment .order h2 {
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(25, 48, 83, .18);
}

#tl-payment .route-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 17px 0;
    border-bottom: 1px solid rgba(25, 48, 83, .18);
    font-size: 12px;
}

#tl-payment .route-row strong {
    display: block;
}

#tl-payment .route-row small {
    display: block;
    margin-top: 5px;
    color: #526881;
    font-size: 11px;
}

#tl-payment .route-row .route-price {
    white-space: nowrap;
}

#tl-payment .price-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 6px 0;
    font-size: 12px;
}

#tl-payment .prices {
    padding: 14px 0 7px;
}

#tl-payment .price-row strong {
    text-align: right;
}

#tl-payment .total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 0 12px;
    border-top: 1px solid rgba(25, 48, 83, .18);
    font-size: 16px;
    font-weight: 800;
}

#tl-payment .total strong {
    font-size: 23px;
}

#tl-payment .booking-ref {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 0;
    font-size: 11px;
}

#tl-payment .booking-ref strong {
    max-width: 65%;
    overflow-wrap: anywhere;
    text-align: right;
}

#tl-payment .hold {
    margin-top: 8px;
    padding: 15px 16px;
    border: 1px solid rgba(255, 255, 255, .87);
    border-radius: 9px;
    background: rgba(255, 225, 191, .73);
    box-shadow: 0 4px 10px rgba(129, 82, 38, .11);
}

#tl-payment .hold small {
    display: block;
    margin-bottom: 4px;
    color: #7e502d;
    font-size: 10px;
    font-weight: 750;
}

#tl-payment .hold strong {
    font-size: 14px;
}

#tl-payment .foot {
    margin: 17px 0;
    text-align: center;
    font-size: 11px;
}

@media (max-width: 850px) {
    #tl-payment .columns {
        gap: 22px;
    }

    #tl-payment .progress {
        padding: 12px 10px;
    }

    #tl-payment .step {
        font-size: 11px;
        gap: 6px;
    }

    #tl-payment .step::after {
        margin: 0 3px;
    }
}

@media (max-width: 720px) {
    #tl-payment {
        padding: 20px 14px 50px;
    }

    #tl-payment .wrap {
        max-width: 520px;
    }

    #tl-payment .columns {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    #tl-payment .top {
        align-items: flex-start;
    }

    #tl-payment .tl-logo {
        font-size: 22px;
        text-align: right;
    }

    #tl-payment .tl-logo small {
        max-width: 160px;
        font-size: 8px;
    }

    #tl-payment .column-head {
        min-height: 0;
        padding: 0 0 14px;
    }

    #tl-payment .progress {
        margin-bottom: 25px;
    }

    #tl-payment .step {
        flex-direction: column;
        gap: 5px;
        text-align: center;
    }

    #tl-payment .step::after {
        display: none;
    }

    #tl-payment .step-number {
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
    }

    #tl-payment .merchant {
        padding-top: 8px;
    }
}

@media (max-width: 380px) {
    #tl-payment .wallets {
        gap: 5px;
    }

    #tl-payment .wallet strong {
        font-size: 13px;
    }

    #tl-payment .method-card,
    #tl-payment .order {
        padding: 16px 12px;
    }

    #tl-payment .step {
        font-size: 9px;
    }
}

@media (prefers-reduced-motion: reduce) {
    #tl-payment .wallet {
        transition: none;
    }
}
</style>

<div id="tl-payment">
    <div class="wrap">
        <header class="top">
            <a
                class="back"
                href="/bookings/{{ $booking->id }}"
            >
                ← &nbsp;Back to booking
            </a>

            <div class="tl-logo">
                Transpo<span>Link</span>
                <small>
                    by SAN MIGUEL TRANSPORT COOPERATIVE
                </small>
            </div>
        </header>

        <nav class="progress" aria-label="Booking progress">
            <div class="step done">
                <span class="step-number">✓</span>
                <span>Passenger details</span>
            </div>

            <div class="step done">
                <span class="step-number">✓</span>
                <span>Review booking</span>
            </div>

            <div class="step current" aria-current="step">
                <span class="step-number">03</span>
                <span>Payment</span>
            </div>

            <div class="step">
                <span class="step-number">04</span>
                <span>Status</span>
            </div>
        </nav>

        <div class="columns">
            <div class="left">
                <div class="column-head">
                    <h1 id="payment-title">
                        Choose a payment method
                    </h1>

                    <p class="subhead">
                        Complete your booking with the payment method
                        you prefer.
                    </p>
                </div>

                <form
                    id="tl-payment-form"
                    method="post"
                    action="/bookings/{{ $booking->id }}/payment"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="payment_method"
                        id="tl-method"
                        value="{{ old('payment_method') }}"
                    >

                    <section
                        id="tl-choose"
                        aria-label="Choose a payment method"
                    >
                        <div class="glass method-card">
                            <h2>QR and e-Wallets</h2>

                            <div
                                class="wallets"
                                role="group"
                                aria-label="Available payment methods"
                            >
                                <button
                                    class="wallet"
                                    type="button"
                                    data-wallet="Maya"
                                >
                                    <span>
                                        <strong class="maya">
                                            maya
                                        </strong>
                                    </span>
                                </button>

                                <button
                                    class="wallet"
                                    type="button"
                                    data-wallet="QR Ph"
                                >
                                    <span>
                                        <strong class="qrph">
                                            ▣ QR Ph
                                        </strong>
                                        <small>other banks</small>
                                    </span>
                                </button>

                                <button
                                    class="wallet"
                                    type="button"
                                    data-wallet="GCash"
                                >
                                    <span>
                                        <strong class="gcash">
                                            ◉ GCash
                                        </strong>
                                    </span>
                                </button>
                            </div>
                        </div>

                        <div class="glass instruction">
                            <h2>Payment instructions</h2>
                            <p>
                                Select an e-wallet to view the QR
                                supplied for this booking.
                            </p>
                        </div>

                        <div class="notice-pay">
                            Check the recipient name shown in your wallet
                            before sending money. SMTC verifies the
                            transaction before confirming your booking.
                        </div>

                        <p class="hint">
                            Select a payment method to continue →
                        </p>
                    </section>

                    <section
                        id="tl-scan"
                        aria-label="Scan payment QR"
                        hidden
                    >
                        <div class="glass qr-card">
                            <h2>Scan the QR</h2>

                            <p class="caption">
                                Open <span id="wallet-label"></span>
                                and enter the exact amount.
                            </p>

                            <div class="qr-area">
                                <div
                                    class="qr-window"
                                    id="qr-window"
                                >
                                    <img
 <img
    src="/assets/smtc-payment-qr.png?v=1"
    id="tl-qr-image"
    width="921"
    height="2048"
    alt="InstaPay QR supplied for this payment flow"
>
                                </div>

                                <div
                                    class="qr-error"
                                    id="qr-error"
                                    hidden
                                >
                                    Payment QR is unavailable. Contact SMTC
                                    for verified payment details before
                                    sending money.
                                </div>
                            </div>

                            <div class="amount">
                                <span>Amount to send</span>
                                <strong>
                                    ₱{{ number_format($booking->amount, 2) }}
                                </strong>
                            </div>

                            <p class="qr-foot">
                                Confirm the recipient displayed by your
                                wallet. Submit the real transaction
                                reference after paying.
                            </p>
                        </div>

                        <button
                            class="action"
                            type="button"
                            id="tl-paid"
                        >
                            I have paid &nbsp;→
                        </button>

                        <button
                            class="text-button"
                            type="button"
                            id="tl-change"
                        >
                            ← &nbsp;Change payment method
                        </button>
                    </section>

                    <section
                        id="tl-reference"
                        aria-label="Submit transaction reference"
                        hidden
                    >
                        <div class="glass reference-card">
                            <h2>Submit your payment reference</h2>

                            <p>
                                Copy the reference from your completed
                                <span id="reference-wallet"></span>
                                transaction.
                            </p>

                            <label>
                                Actual transaction reference

                                <input
                                    id="tl-reference-input"
                                    name="payment_reference"
                                    type="text"
                                    value="{{ old('payment_reference') }}"
                                    minlength="4"
                                    maxlength="100"
                                    autocomplete="off"
                                    placeholder="Reference shown in your wallet"
                                    required
                                    disabled
                                >
                            </label>

                            <p class="fine">
                                Submitting a reference starts SMTC
                                verification. It does not automatically
                                confirm your booking.
                            </p>
                        </div>

                        <button
                            class="action"
                            type="submit"
                            id="tl-submit"
                        >
                            Submit for verification &nbsp;→
                        </button>

                        <button
                            class="text-button"
                            type="button"
                            id="tl-back-qr"
                        >
                            ← &nbsp;Back to QR
                        </button>
                    </section>
                </form>
            </div>

            <aside class="right" aria-label="Order summary">
                <div class="column-head merchant">
                    <div class="merchant-mark" aria-hidden="true">
                        TL
                    </div>

                    <p class="merchant-name">
                        SAN MIGUEL TRANSPORT COOPERATIVE
                    </p>
                </div>

                <div class="glass order">
                    <h2>Order Summary</h2>

                    <div class="route-row">
                        <div>
                            <strong>
                                {{ $booking->origin }}
                                →
                                {{ $booking->destination }}
                            </strong>

                            <small>
                                {{
                                    date(
                                        'M j, Y · g:i A',
                                        strtotime($booking->scheduled_departure)
                                    )
                                }}

                                @if(!empty($booking->unit_number))
                                    · Bus {{ $booking->unit_number }}
                                @endif
                            </small>
                        </div>

                        <strong class="route-price">
                            ₱{{ number_format($booking->amount, 2) }}
                        </strong>
                    </div>

                    <div class="prices">
                        <div class="price-row">
                            <span>Fare category</span>
                            <strong>
                                {{ ucfirst($booking->fare_type ?? 'regular') }}
                                · {{ $booking->passengers }}
                                {{
                                    (int) $booking->passengers === 1
                                        ? 'passenger'
                                        : 'passengers'
                                }}
                            </strong>
                        </div>

                        <div class="price-row">
                            <span>Subtotal</span>
                            <strong>
                                ₱{{ number_format($booking->amount, 2) }}
                            </strong>
                        </div>
                    </div>

                    <div class="total">
                        <span>Total Amount</span>
                        <strong>
                            ₱{{ number_format($booking->amount, 2) }}
                        </strong>
                    </div>

                    <div class="booking-ref">
                        <span>Booking reference</span>
                        <strong>{{ $booking->reference }}</strong>
                    </div>

                    <div class="hold">
                        <small>RESERVATION HOLD</small>
                        <strong id="tl-timer">
                            Calculating time…
                        </strong>
                    </div>
                </div>

                <p class="foot">TranspoLink by SMTC</p>
            </aside>
        </div>
    </div>
</div>

<script>
(function () {
    const form = document.getElementById('tl-payment-form');
    if (!form) return;

    const title = document.getElementById('payment-title');
    const method = document.getElementById('tl-method');
    const choose = document.getElementById('tl-choose');
    const scan = document.getElementById('tl-scan');
    const reference = document.getElementById('tl-reference');
    const referenceInput = document.getElementById(
        'tl-reference-input'
    );

    const wallets = Array.from(
        document.querySelectorAll('#tl-payment .wallet')
    );

    const expiry = {{ strtotime($booking->expires_at) * 1000 }};
    const paidButton = document.getElementById('tl-paid');
    const submitButton = document.getElementById('tl-submit');
    const qrImage = document.getElementById('tl-qr-image');

    let qrAvailable = true;

    function show(stage) {
        choose.hidden = stage !== 'choose';
        scan.hidden = stage !== 'scan';
        reference.hidden = stage !== 'reference';
        referenceInput.disabled = stage !== 'reference';

        title.textContent = stage === 'choose'
            ? 'Choose a payment method'
            : stage === 'scan'
                ? 'Pay with ' + method.value
                : 'Payment reference';

        if (
            window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches
        ) {
            window.scrollTo(0, 0);
        } else {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    }

    function select(wallet) {
        method.value = wallet;

        document.getElementById(
            'wallet-label'
        ).textContent = wallet === 'QR Ph'
            ? 'a QR Ph compatible wallet'
            : wallet;

        document.getElementById(
            'reference-wallet'
        ).textContent = wallet;

        show('scan');
    }

    wallets.forEach(button => {
        button.addEventListener('click', () => {
            select(button.dataset.wallet);
        });
    });

    document.getElementById('tl-change')
        .addEventListener('click', () => {
            show('choose');
        });

    document.getElementById('tl-back-qr')
        .addEventListener('click', () => {
            show('scan');
        });

    paidButton.addEventListener('click', () => {
        if (qrAvailable && Date.now() < expiry) {
            show('reference');
            referenceInput.focus();
        }
    });

    function qrFailed() {
        qrAvailable = false;

        document.getElementById('qr-window').hidden = true;
        document.getElementById('qr-error').hidden = false;

        paidButton.disabled = true;
    }

    qrImage.addEventListener('error', qrFailed);

    if (qrImage.complete && qrImage.naturalWidth === 0) {
        qrFailed();
    }

    function updateTimer() {
        const seconds = Math.max(
            0,
            Math.floor((expiry - Date.now()) / 1000)
        );

        document.getElementById('tl-timer').textContent = seconds
            ? Math.floor(seconds / 60)
                + ' min '
                + String(seconds % 60).padStart(2, '0')
                + ' sec remaining'
            : 'Reservation expired';

        paidButton.disabled = !seconds || !qrAvailable;
        submitButton.disabled = !seconds;
    }

    updateTimer();
    setInterval(updateTimer, 1000);

    form.addEventListener('submit', event => {
        if (
            reference.hidden
            || !['Maya', 'GCash', 'QR Ph'].includes(method.value)
            || Date.now() >= expiry
        ) {
            event.preventDefault();
        } else {
            submitButton.disabled = true;
        }
    });

    @if($errors->any())
        if (
            ['Maya', 'GCash', 'QR Ph'].includes(method.value)
        ) {
            select(method.value);
            show('reference');
        }
    @endif
})();
</script>
@endsection