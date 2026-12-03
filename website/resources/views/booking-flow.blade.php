<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Booking · TranspoLink by SMTC</title>

    <link
    rel="icon"
    type="image/svg+xml"
    href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ctext x='32' y='40' text-anchor='middle' font-family='Arial,sans-serif' font-weight='900' font-size='21' letter-spacing='-1' fill='%23C65A0A'%3ESMTC%3C/text%3E%3C/svg%3E"
>
    <link rel="stylesheet" href="/assets/booking-flow.css?v=5">
    <script src="/assets/booking-flow.js?v=3" defer></script>

    <style>
        /*
         * Route connectors:
         * SVG replaces the text-based dotted arrows.
         */
        .bf-summary .bf-summary-route {
            display: grid;
            grid-template-columns:
                minmax(0, 1fr)
                minmax(80px, 112px)
                minmax(0, 1fr);
            align-items: center;
            gap: 3px;
        }

        .bf-summary .bf-summary-route > div:first-child,
        .bf-summary .bf-summary-route > div:last-child {
            min-width: 0;
            text-align: center;
        }

        .bf-summary .bf-route-line {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-width: 0;
            color: #252525;
        }

        .bf-summary .bf-route-line .bf-route-art {
            display: block;
            flex: 0 1 auto;
            width: 100%;
            max-width: 120px;
            height: auto;
            margin: 0;
            overflow: visible;
            fill: none;
            stroke: none;
        }

        .bf-trip .bf-trip-route {
            display: grid;
            grid-template-columns:
                minmax(0, 1fr)
                minmax(65px, 115px)
                minmax(0, 1.4fr);
            align-items: center;
            gap: 12px;
        }

        .bf-trip .bf-trip-route > strong:first-child,
        .bf-trip .bf-trip-route > strong:last-child {
            min-width: 0;
            text-align: center;
        }

        .bf-trip .bf-trip-route .bf-trip-connector {
            display: block;
            width: 100%;
            height: 16px;
            margin: 0;
            color: #252525;
            fill: none;
            stroke: none;
        }

        @media (max-width: 480px) {
            .bf-summary .bf-summary-route {
                grid-template-columns:
                    minmax(0, 1fr)
                    92px
                    minmax(0, 1fr);
            }

            .bf-trip .bf-trip-route {
                grid-template-columns:
                    minmax(0, 1fr)
                    65px
                    minmax(0, 1.4fr);
                gap: 7px;
            }
        }
    </style>
        <style>
/* Departure card hover */
html body .bf-card.bf-trip {
    transition:
        translate 250ms cubic-bezier(.22, 1, .36, 1),
        background-color 250ms ease,
        box-shadow 250ms ease !important;
}

@media (hover: hover) and (pointer: fine) {
    html body .bf-card.bf-trip:hover {
        translate: 0 -6px !important;
        background: #ffead9 !important;
        box-shadow:
            0 16px 30px rgba(128, 62, 15, .20),
            0 0 0 2px #e87722 !important;
    }

    html body .bf-card.bf-trip:hover .bf-trip-brand {
        background: #ffddc2 !important;
    }

    html body .bf-card.bf-trip:hover .bf-trip-route {
        background: #ffdfc5 !important;
    }

    html[data-user-theme="dark"] body .bf-card.bf-trip:hover {
        background: #352a25 !important;
    }

    html[data-user-theme="dark"] body
    .bf-card.bf-trip:hover :is(.bf-trip-brand, .bf-trip-route) {
        background: #493326 !important;
    }
}

@media (prefers-reduced-motion: reduce) {
    html body .bf-card.bf-trip {
        transition: none !important;
    }

    html body .bf-card.bf-trip:hover {
        translate: none !important;
    }
}
</style>
    <style>
/* SMTC dark-orange branding */
:root {
    --smtc-wordmark-orange: #c65a0a;
}

/* Upper-left header wordmark */
html body .bf-brand > strong {
    color: var(--smtc-wordmark-orange) !important;
}

/* SMTC wordmark inside departure cards */
html body .bf-trip-brand > strong {
    color: var(--smtc-wordmark-orange) !important;
}

/* Subtle orange background behind card branding */
html body .bf-trip-brand {
    background: #fff0e5 !important;
}

/* Departure / booking section headings */
html body main h1 {
    color: #a94708 !important;
}

/* Preserve readable branding in dark mode */
html[data-user-theme="dark"] body .bf-brand > strong,
html[data-user-theme="dark"] body .bf-trip-brand > strong,
html[data-user-theme="dark"] body main h1 {
    color: #ff9a50 !important;
}

html[data-user-theme="dark"] body .bf-trip-brand {
    background: #38291f !important;
}


</style>
    <style>
    .bf-trip [data-trip-select][hidden],
    .bf-trip [data-trip-unavailable][hidden] {
        display: none !important;
    }

    .bf-trip.bf-trip-clickable {
        cursor: pointer;
    }
</style>
<style>
    /* Booking flow header logo. */
    html body .bf-header > a.bf-brand {
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        flex: 0 1 220px;
        width: 220px;
        max-width: 100%;
        min-width: 0;
        margin: 0;
        padding: 0;
        background: transparent;
        text-decoration: none;
    }

    html body .bf-header > a.bf-brand > img.bf-header-logo {
        display: block;
        width: 100% !important;
        max-width: 220px !important;
        height: auto !important;
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent !important;
        object-fit: contain;
        transform: none !important;
        filter: none !important;
        opacity: 1;
    }

    @media (max-width: 760px) {
        html body .bf-header > a.bf-brand {
            width: 175px;
            flex-basis: 175px;
        }
    }

    @media (max-width: 380px) {
        html body .bf-header > a.bf-brand {
            width: 150px;
            flex-basis: 150px;
        }
    }
</style>

<style>
html body .bf-header.bf-modern-header {
 display:flex!important;align-items:center!important;justify-content:space-between!important;
 gap:24px;width:100%;max-width:none!important;min-height:88px!important;height:auto!important;
 margin:0!important;padding:12px clamp(20px,3vw,44px)!important;
 background:#fff!important;color:#122343!important;border-bottom:1px solid #e5ebf2;box-sizing:border-box;
}
html body .bf-modern-header > a.bf-brand {
 width:220px!important;flex:0 1 220px!important;min-width:0;
}
html body .bf-modern-header > a.bf-brand > img.bf-header-logo {
 width:100%!important;height:auto!important;max-height:64px!important;object-fit:contain!important;filter:none!important;
}
html body .bf-modern-header .bf-modern-actions,
html body .bf-modern-header .bf-modern-links,
html body .bf-modern-header .bf-modern-account {
 display:flex!important;align-items:center!important;justify-content:flex-end;gap:16px;
 margin:0;padding:0;background:transparent;box-sizing:border-box;
}
html body .bf-modern-header .bf-modern-actions {gap:22px;flex:0 1 auto;}
html body .bf-modern-header .bf-modern-links {gap:24px;padding-right:24px;border-right:1px solid #cbd5e1;}
html body .bf-modern-header .bf-modern-actions a {
 display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:9px;
 min-height:46px;margin:0!important;padding:10px 6px;box-sizing:border-box;
 border:0;border-radius:12px;background:transparent;color:#122343;
 font-size:14px;font-weight:600;line-height:1.4;text-decoration:none;white-space:nowrap;
}
html body .bf-modern-header .bf-modern-actions a svg {width:22px;height:22px;flex-shrink:0;fill:none;stroke:currentColor;}
html body .bf-modern-header .bf-modern-actions .bf-modern-signin {
 padding:10px 22px;border:1px solid #18385f;background:#fff;color:#122343;box-shadow:0 1px 3px #1025450a;
}
html body .bf-modern-header .bf-modern-actions .bf-modern-register {
 padding:10px 22px;background:#ff7010;border:1px solid #ff7010;color:#fff;
}
html body .bf-modern-header .bf-modern-actions a:hover {background:#f0f5fb;}
html body .bf-modern-header .bf-modern-actions .bf-modern-register:hover {background:#e85e00;}
html body .bf-modern-header .bf-modern-actions a:focus-visible {outline:3px solid #438ee4;outline-offset:3px;}
@media(max-width:1000px) {
 html body .bf-modern-header .bf-modern-actions {gap:14px;}
 html body .bf-modern-header .bf-modern-links {gap:14px;padding-right:14px;}
 html body .bf-modern-header .bf-modern-account {gap:10px;}
 html body .bf-modern-header .bf-modern-actions a {font-size:13px;}
}
@media(max-width:760px) {
 html body .bf-header.bf-modern-header {padding:12px 16px!important;gap:12px;flex-wrap:wrap;min-height:78px!important;}
 html body .bf-modern-header > a.bf-brand {width:174px!important;flex-basis:174px!important;}
 html body .bf-modern-header .bf-modern-actions {display:contents!important;}
 html body .bf-modern-header .bf-modern-account {margin-left:auto;gap:8px;}
 html body .bf-modern-header .bf-modern-links {order:3;justify-content:center;flex:1 0 100%;padding:8px 0 0;border-right:0;border-top:1px solid #e5ebf2;gap:24px;}
 html body .bf-modern-header .bf-modern-actions a {min-height:40px;font-size:12px;gap:6px;}
 html body .bf-modern-header .bf-modern-actions .bf-modern-signin,
 html body .bf-modern-header .bf-modern-actions .bf-modern-register {padding:9px 12px;}
 html body .bf-modern-header .bf-modern-account svg {width:18px;height:18px;}
 html body .bf-modern-header .bf-modern-account .bf-modern-help {width:36px;padding:6px;}
 html body .bf-modern-header .bf-modern-help span {display:none;}
}
@media(max-width:420px) {
 html body .bf-header.bf-modern-header {padding-inline:12px!important;gap:8px;}
 html body .bf-modern-header > a.bf-brand {width:140px!important;flex-basis:140px!important;}
 html body .bf-modern-header .bf-modern-account {gap:6px;}
 html body .bf-modern-header .bf-modern-actions .bf-modern-signin,
 html body .bf-modern-header .bf-modern-actions .bf-modern-register {padding-inline:9px;}
 html body .bf-modern-header .bf-modern-signin svg,
 html body .bf-modern-header .bf-modern-register svg {display:none;}
}
</style>
<style>
#tl-guest-help {color-scheme:light;width:min(620px,calc(100% - 28px));max-height:calc(100dvh - 32px);padding:0;border:1px solid #e1e7ef;border-radius:20px;background:#fff;color:#142544;box-shadow:0 24px 80px #081b3b40;overflow:auto;font-family:inherit;box-sizing:border-box;}
#tl-guest-help::backdrop {background:rgba(9,25,48,.65);}
#tl-guest-help * {box-sizing:border-box;}
#tl-guest-help .th-inner {padding:26px;}
#tl-guest-help .th-heading {text-align:center;position:relative;padding:4px 32px 22px;}
#tl-guest-help .th-symbol {display:grid;place-items:center;width:48px;height:48px;margin:0 auto 12px;border:2px solid #ff7412;border-radius:50%;font-size:30px;line-height:1;color:#f56b09;}
#tl-guest-help h2 {margin:0 0 6px;font-size:28px;line-height:1.25;color:#122343;}
#tl-guest-help p {margin:0;color:#52637c;font-size:14px;line-height:1.65;}
#tl-guest-help .th-x {position:absolute;right:-12px;top:-10px;width:40px;height:40px;padding:8px;display:grid;place-items:center;border:0;background:transparent;color:#52637c;cursor:pointer;border-radius:8px;}
#tl-guest-help svg {display:block;width:22px;height:22px;flex-shrink:0;}
#tl-guest-help details {border:1px solid #dce3ec;border-radius:10px;margin:0 0 12px;overflow:hidden;background:#fff;}
#tl-guest-help summary {display:flex;align-items:center;gap:12px;padding:17px 18px;cursor:pointer;list-style:none;font-weight:600;font-size:16px;line-height:1.4;color:#122343;}
#tl-guest-help summary::-webkit-details-marker {display:none;}
#tl-guest-help summary::after {content:'';width:9px;height:9px;border-right:2px solid currentColor;border-bottom:2px solid currentColor;transform:rotate(45deg);margin-left:auto;flex-shrink:0;}
#tl-guest-help details[open] summary::after {transform:rotate(225deg);}
#tl-guest-help .th-answer {padding:0 18px 18px 52px;}
#tl-guest-help .th-answer a {display:inline-block;margin-top:10px;color:#d75b00;text-decoration:none;font-size:14px;font-weight:600;}
#tl-guest-help .th-contact {margin-top:16px;padding:20px;background:#eef6ff;border-radius:14px;}
#tl-guest-help h3 {margin:0 0 5px;font-size:18px;color:#122343;}
#tl-guest-help .th-contact-actions {display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:15px;}
#tl-guest-help .th-contact-actions > div {min-width:0;text-align:center;}
#tl-guest-help .th-contact-actions a {display:flex;align-items:center;justify-content:center;gap:9px;min-height:46px;padding:10px;border:1px solid #16355b;border-radius:9px;background:#fff;color:#142544;text-decoration:none;font-weight:600;font-size:14px;}
#tl-guest-help .th-contact-actions .th-email {background:#f9730c;border-color:#f9730c;color:#fff;}
#tl-guest-help small {display:block;margin-top:8px;font-size:11px;line-height:1.5;overflow-wrap:anywhere;color:#465b76;}
#tl-guest-help .th-footer {display:flex;align-items:center;justify-content:space-between;gap:16px;margin-top:20px;padding-top:16px;border-top:1px solid #e0e6ee;}
#tl-guest-help .th-footer small {margin:0;}
#tl-guest-help .th-close {padding:9px 20px;min-height:40px;border:1px solid #637792;background:#fff;color:#142544;border-radius:9px;font:inherit;font-size:14px;cursor:pointer;}
#tl-guest-help :is(a,button,summary):focus-visible {outline:3px solid #438ee4;outline-offset:3px;}
@media(max-width:600px) {
 #tl-guest-help .th-inner {padding:18px;}
 #tl-guest-help h2 {font-size:24px;}
 #tl-guest-help summary {font-size:14px;padding:15px 12px;}
 #tl-guest-help .th-answer {padding-left:16px;}
 #tl-guest-help .th-contact {padding:16px;}
 #tl-guest-help .th-contact-actions {grid-template-columns:1fr;gap:12px;}
}
</style>
<style>
/* Keep the Help popup independent of shared page/card heading styles. */
html:root #tl-guest-help {
 width:620px!important;min-width:0!important;max-width:calc(100vw - 28px)!important;
 max-height:calc(100dvh - 28px)!important;margin:auto!important;padding:0!important;
 border-radius:20px!important;background:#fff!important;color:#142544!important;
}
html:root #tl-guest-help .th-inner {display:block!important;padding:24px!important;}
html:root #tl-guest-help .th-heading {display:block!important;text-align:center!important;padding:0 28px 20px!important;margin:0!important;}
html:root #tl-guest-help .th-heading h2 {display:block!important;width:100%!important;margin:0 0 6px!important;text-align:center!important;font-size:28px!important;line-height:1.25!important;font-weight:700!important;}
html:root #tl-guest-help .th-heading p {display:block!important;text-align:center!important;margin:0!important;}
html:root #tl-guest-help .th-symbol {margin:0 auto 12px!important;}
html:root #tl-guest-help details {display:block!important;margin:0 0 10px!important;padding:0!important;}
html:root #tl-guest-help summary {min-height:52px!important;margin:0!important;padding:14px 16px!important;}
html:root #tl-guest-help details[open] > .th-answer {display:block!important;visibility:visible!important;height:auto!important;max-height:none!important;opacity:1!important;padding:0 16px 16px 50px!important;}
html:root #tl-guest-help details:not([open]) > .th-answer {display:none!important;}
html:root #tl-guest-help .th-contact {margin-top:14px!important;padding:18px!important;}
html:root #tl-guest-help .th-contact h3 {display:block!important;margin:0 0 5px!important;line-height:1.3!important;}
html:root #tl-guest-help .th-footer {display:flex!important;margin-top:16px!important;padding-top:14px!important;}
@media(min-width:601px) and (max-height:800px) {
 html:root #tl-guest-help .th-inner {padding:18px 24px!important;}
 html:root #tl-guest-help .th-heading {padding-bottom:14px!important;}
 html:root #tl-guest-help .th-symbol {width:38px;height:38px;font-size:25px;margin-bottom:8px!important;}
 html:root #tl-guest-help .th-heading h2 {font-size:25px!important;margin-bottom:4px!important;}
 html:root #tl-guest-help p {font-size:13px!important;line-height:1.5!important;}
 html:root #tl-guest-help summary {min-height:46px!important;padding:11px 14px!important;font-size:14px!important;}
 html:root #tl-guest-help details[open] > .th-answer {padding-bottom:12px!important;}
 html:root #tl-guest-help .th-contact {margin-top:10px!important;padding:14px 16px!important;}
 html:root #tl-guest-help .th-contact-actions {margin-top:10px;gap:12px;}
 html:root #tl-guest-help .th-contact-actions a {min-height:40px;padding:8px;font-size:13px;}
 html:root #tl-guest-help small {margin-top:5px;font-size:10px;}
 html:root #tl-guest-help .th-footer {margin-top:12px!important;padding-top:10px!important;}
 html:root #tl-guest-help .th-close {min-height:34px;padding:6px 18px;}
}
@media(max-width:600px) {
 html:root #tl-guest-help .th-inner {padding:18px!important;}
 html:root #tl-guest-help .th-heading h2 {font-size:24px!important;}
 html:root #tl-guest-help details[open] > .th-answer {padding-left:16px!important;}
}
</style>
<style>
html body .bf-modern-header .bf-modern-actions .bf-modern-register {
    background: linear-gradient(110deg, #ef7900, #bd3e00);
    border-color: #c54b00;
    color: #fff;
}

html body .bf-modern-header .bf-modern-actions .bf-modern-register:hover {
    background: linear-gradient(110deg, #d96c00, #a93600);
    border-color: #a93600;
}
</style>
<link rel="stylesheet" href="/assets/manual-gcash.css?v=1">
</head>

<body>
@php
    $label = fn ($value) => $value === 'San Miguel Terminal'
        ? 'San Miguel'
        : $value;

    $context = $booking ?? $trip ?? $selectedRoute;

    $origin = $label($context->origin ?? 'San Miguel');
    $destination = $label(
        $context->destination ?? 'Robinsons Marasbaras'
    );

    $originCode = str_contains(strtolower($origin), 'san miguel')
        ? 'SM'
        : 'RM';

    $destinationCode = str_contains(
        strtolower($destination),
        'san miguel'
    ) ? 'SM' : 'RM';

    $departure = $booking->scheduled_departure
        ?? $trip->scheduled_departure
        ?? null;

    $dateText = $departure
        ? date('d M Y - D', strtotime($departure))
        : date('d M Y - D', strtotime($selectedDate));

    $displayMembers = $phase === 2
        ? old('members', $members)
        : $members;

    $steps = [
        1 => 'Select Trip',
        2 => 'Passenger Details',
        3 => 'Select Seats',
        4 => 'Payment',
    ];

    $backUrl = match ($phase) {
        2 => '/schedules?' . http_build_query([
            'route' => $trip->bus_route_id,
            'date' => substr($trip->scheduled_departure, 0, 10),
            'pax' => $pax,
        ]),
        3 => '/trips/' . $trip->id . '/checkout?' . http_build_query([
            'pax' => $pax,
            'token' => $token,
        ]),
        4, 5 => '/bookings/' . $booking->id,
        default => '/',
    };
@endphp

<header class="bf-header bf-modern-header">
    <a href="/" class="bf-brand" aria-label="SMTC home">
        <img class="bf-header-logo" src="/assets/smtc-footer-logo.png?v=1" alt="SMTC — San Miguel Transport Cooperative" decoding="async">
    </a>
    <nav class="bf-modern-actions" aria-label="Account navigation">
        <div class="bf-modern-links">
            <a href="/portal/bookings"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h18v4a2 2 0 0 0 0 4v4H3v-4a2 2 0 0 0 0-4V7ZM8 7v2m0 4v2m0 2v2"/></svg><span>My Bookings</span></a>
            <a href="/advisories"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 14-6v16L3 14v-4ZM7 16l2 5h3l-2-4M21 8v8"/></svg><span>Advisories</span></a>
        </div>
        <div class="bf-modern-account">
            <a class="bf-modern-help" href="mailto:sanmigueltransportcooperative@gmail.com" data-tl-help-open aria-haspopup="dialog" aria-controls="tl-guest-help"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 0 1 5 .5c0 1.7-2.5 2-2.5 3.5M12 17h.01"/></svg><span>Help</span></a>
            @auth
                <a class="bf-modern-signin" href="/dashboard"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg><span>Dashboard</span></a>
            @else
                <a class="bf-modern-signin" href="/login"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3h5v18h-5M3 12h12m-5-5 5 5-5 5"/></svg><span>Sign in</span></a>
                <a class="bf-modern-register" href="/register"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="7" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2H2M20 7v6m-3-3h6"/></svg><span>Register</span></a>
            @endauth
        </div>
    </nav>
</header>

<nav class="bf-tabs" aria-label="Booking navigation">
    <a href="/schedules"
       class="{{ !$timetable ? 'active' : '' }}"
       @if(!$timetable) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="5" y="3" width="14" height="16" rx="3"/>
            <path d="M5 11h14M8 19v3M16 19v3M8 15h1M15 15h1"/>
        </svg>
        Book Trip
    </a>

    <a href="/schedules?mode=timetable"
       class="{{ $timetable ? 'active' : '' }}"
       @if($timetable) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path d="M7 2v6M17 2v6M3 11h18M7 15h3M14 15h3"/>
        </svg>
        Trip Schedule
    </a>
</nav>

<main class="bf-container">
    @if(session('success'))
        <div class="bf-notice" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bf-error" role="alert">
            <strong>Please check the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($phase === 1)
        <form class="bf-card bf-search" action="/schedules" method="get">
            <input type="hidden"
                   name="mode"
                   value="{{ $timetable ? 'timetable' : 'booking' }}">

            <div class="bf-search-top">
                <span class="bf-chip">One-way</span>

                <label class="bf-pax">
                    Passengers
                    <select name="pax" aria-label="Number of passengers">
                        @for($number = 1; $number <= 25; $number++)
                            <option value="{{ $number }}"
                                    @selected($pax === $number)>
                                {{ $number }}
                                {{ $number === 1 ? 'Passenger' : 'Passengers' }}
                            </option>
                        @endfor
                    </select>
                </label>
            </div>

            <div class="bf-search-fields">
                <label class="bf-control bf-route-select">
                    <span>Route · From → To</span>

                    <select name="route" required id="bf-route">
                        @foreach($routes as $route)
                            <option
                                value="{{ $route->id }}"
                                data-origin="{{ $route->origin }}"
                                data-destination="{{ $route->destination }}"
                                @selected($selectedRoute?->id === $route->id)
                            >
                                {{ $label($route->origin) }}
                                →
                                {{ $label($route->destination) }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <button type="button"
                        class="bf-swap"
                        id="bf-swap"
                        aria-label="Swap origin and destination"
                        hidden>
                    ⇄
                </button>

                <label class="bf-control">
                    <span>Departure</span>
                    <input type="date"
                           name="date"
                           id="bf-date"
                           value="{{ $selectedDate }}"
                           min="{{ now()->toDateString() }}"
                           required>
                </label>

                <button class="bf-button" type="submit">
                    {{ $timetable ? 'View Schedule' : 'Find Trips' }}
                </button>
            </div>
        </form>
    @endif

    <div class="bf-layout">
        <aside class="bf-card bf-summary">
            <h2>Your travel information...</h2>

            <div class="bf-summary-route">
                <div>
                    <small>{{ $origin }}</small>
                    <strong>{{ $originCode }}</strong>
                </div>

                <div class="bf-route-line" aria-hidden="true">
                    <svg class="bf-route-art"
                         viewBox="0 0 120 34"
                         focusable="false">
                        <circle cx="5"
                                cy="20"
                                r="2.5"
                                fill="currentColor"/>

                        <path d="M11 20H110"
                              fill="none"
                              stroke="currentColor"
                              stroke-width="1"
                              stroke-dasharray="1 3"
                              opacity=".55"/>

                        <path d="M110 17L116 20L110 23Z"
                              fill="currentColor"/>

                        <g fill="#fff"
                           stroke="currentColor"
                           stroke-width="1.2"
                           stroke-linejoin="round">
                            <path d="M35 10H74L84 19V26H35Z"/>
                            <path d="M39 13H45V19H39Z"/>
                            <path d="M49 13H55V19H49Z"/>
                            <path d="M59 13H65V19H59Z"/>
                            <path d="M69 13H73L79 19H69Z"/>
                            <path d="M35 22H84"/>
                            <circle cx="45" cy="26" r="3"/>
                            <circle cx="74" cy="26" r="3"/>
                        </g>
                    </svg>
                </div>

                <div>
                    <small>{{ $destination }}</small>
                    <strong>{{ $destinationCode }}</strong>
                </div>
            </div>

            <dl class="bf-facts">
                <div>
                    <dt>Departure Date:</dt>
                    <dd>{{ $dateText }}</dd>
                </div>

                <div>
                    <dt>Scheduled Time:</dt>
                    <dd>
                        {{ $departure
                            ? date('g:i A', strtotime($departure))
                            : 'Select a trip' }}
                    </dd>
                </div>

                <div>
                    <dt>Passengers:</dt>
<dd id="bf-summary-pax">
    {{ $pax }}
    {{ $pax === 1 ? 'Passenger' : 'Passengers' }}
</dd>
                </div>

                @if($booking)
                    <div>
                        <dt>Seats:</dt>
                        <dd>
                            {{ count($members)
                                ? implode(', ', array_column($members, 'seat'))
                                : 'Not assigned' }}
                        </dd>
                    </div>
                @endif
            </dl>

            <div class="bf-summary-divider"></div>

            @if($phase === 1)
                <p class="bf-summary-hint">
                    Select a schedule to access more information.
                </p>
            @else
                <h3>Fare Breakdown</h3>

                <div id="bf-fare-lines">
                    @foreach($members as $index => $member)
                        <div class="bf-price-row">
                            <span>
                                Passenger {{ $index + 1 }}
                                · {{ ucfirst($member['fare_type']) }}
                            </span>
                            <strong>
                                ₱{{ number_format(
                                    $member['fare']
                                    ?? ($member['fare_type'] === 'regular'
                                        ? $trip->fare
                                        : round($trip->fare * .8, 0)),
                                    2
                                ) }}
                            </strong>
                        </div>
                    @endforeach
                </div>

                <div class="bf-total">
                    <strong>Total Fare:</strong>
                    <strong id="bf-total">
                        ₱{{ number_format($total ?? 0, 2) }}
                    </strong>
                </div>

                @if($booking)
                    <small class="bf-muted">
                        Reference: {{ $booking->reference }}
                    </small>
                @endif
            @endif
        </aside>

        <section class="bf-main">
            @if($phase <= 4)
                <nav class="bf-card bf-steps" aria-label="Booking progress">
                    <a href="{{ $backUrl }}" class="bf-back">← Back</a>

                    <ol>
                        @foreach($steps as $number => $step)
                            <li class="{{ $phase === $number
                                ? 'current'
                                : ($phase > $number ? 'complete' : '') }}"
                                @if($phase === $number)
                                    aria-current="step"
                                @endif>
                                <span>{{ $phase > $number ? '✓' : $number }}</span>
                                <strong>{{ $step }}</strong>
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @endif

            @if($phase === 1)
                <h1>
                    {{ $timetable
                        ? 'Trip Schedule'
                        : 'Select Your Departure Trip' }}
                </h1>

                @if($timetable && $trips->count())
                    <div class="bf-card bf-table-wrap">
                        <table class="bf-table">
                            <thead>
                                <tr>
                                    <th>Departure</th>
                                    <th>Route</th>
                                    <th>Available</th>
                                    <th>Fare</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trips as $item)
                                    <tr>
                                        <td>
                                            {{ date('g:i A', strtotime($item->scheduled_departure)) }}
                                        </td>
                                        <td>
                                            {{ $label($item->origin) }}
                                            →
                                            {{ $label($item->destination) }}
                                        </td>
                                        <td>{{ $item->available }}</td>
                                        <td>₱{{ number_format($item->fare, 2) }}</td>
                                        <td>
                                            {{ $item->closed
                                                ? 'Booking closed'
                                                : ($item->available < 1
                                                    ? 'Fully booked'
                                                    : 'Scheduled') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    @forelse($trips as $item)
                        <article
    class="bf-card bf-trip"
    data-trip-id="{{ $item->id }}"
    data-available="{{ (int) $item->available }}"
    data-closed="{{ $item->closed ? 'true' : 'false' }}"
    data-can-book="{{ $canBook ? 'true' : 'false' }}"
>
                            <div class="bf-trip-brand">
                                <strong>SMTC</strong>
                                <span>San Miguel Transport Cooperative</span>
                            </div>

                            <div class="bf-trip-content">
                                <div class="bf-trip-heading">
                                    <h2>
                                        {{ date('g:i A', strtotime($item->scheduled_departure)) }}
                                    </h2>
                                    <span class="bf-chip">
                                        {{ $item->closed
                                            ? 'Booking closed'
                                            : ($item->available < 1
                                                ? 'Fully booked'
                                                : 'Scheduled') }}
                                    </span>
                                </div>

                                <p class="bf-muted">
                                    {{ $item->unit_number ?? 'SMTC' }}
                                    · San Miguel Transport Cooperative
                                </p>

                                <div class="bf-trip-route">
                                    <strong>{{ $label($item->origin) }}</strong>

                                    <svg class="bf-trip-connector"
                                         viewBox="0 0 120 16"
                                         aria-hidden="true"
                                         focusable="false">
                                        <circle cx="5"
                                                cy="8"
                                                r="2.5"
                                                fill="currentColor"/>

                                        <path d="M11 8H110"
                                              fill="none"
                                              stroke="currentColor"
                                              stroke-width="1"
                                              stroke-dasharray="1 3"
                                              opacity=".55"/>

                                        <path d="M110 5L116 8L110 11Z"
                                              fill="currentColor"/>
                                    </svg>

                                    <strong>{{ $label($item->destination) }}</strong>
                                </div>

                                <div class="bf-trip-bottom">
                                    <span>{{ $item->available }} slots available</span>

                                    <div class="bf-fare">
                                        <strong>₱{{ number_format($item->fare, 2) }}</strong>
                                        <small>/ passenger · Regular</small>
                                    </div>

                                    <a
    class="bf-button"
    data-trip-select
    href="/trips/{{ $item->id }}/checkout?pax={{ $pax }}"
    @if($item->closed || $item->available < $pax || !$canBook)
        hidden
    @endif
>
    Select Trip →
</a>

<span
    class="bf-unavailable"
    data-trip-unavailable
    @if(!$item->closed && $item->available >= $pax && $canBook)
        hidden
    @endif
>
    {{ !$canBook
        ? 'Passenger account required'
        : ($item->closed
            ? 'Booking closed'
            : ($item->available < 1
                ? 'Fully booked'
                : 'Not enough slots')) }}
</span>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="bf-card bf-empty">
                            <h2>No trips to display</h2>
                            <p>
                                Check another date or come back when SMTC
                                publishes a schedule.
                            </p>
                            <a href="#bf-date" class="bf-outline">
                                Change departure date
                            </a>
                        </div>
                    @endforelse
                @endif

            @elseif($phase === 2)
                <h1>Passenger Details</h1>

                <form
                    class="bf-card bf-form"
                    id="bf-passenger-form"
                    method="post"
                    action="/trips/{{ $trip->id }}/passengers"
                    data-regular="{{ $trip->fare }}"
                    data-discount="{{ round($trip->fare * .8, 0) }}"
                >
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="pax" value="{{ $pax }}">

                    @if($pax > 1)
                        <label class="bf-check">
                            <input type="checkbox" id="bf-shared-contact">
                            Use the first passenger's mobile number for everyone
                        </label>
                    @endif

                    @for($index = 0; $index < $pax; $index++)
                        @php
                            $member = $displayMembers[$index] ?? [];
                        @endphp

                        <fieldset class="bf-passenger">
                            <legend>Passenger {{ $index + 1 }}</legend>

                            <div class="bf-fields">
                                <label>
                                    Full name
                                    <input
                                        name="members[{{ $index }}][name]"
                                        value="{{ $member['name'] ?? '' }}"
                                        minlength="2"
                                        maxlength="120"
                                        required
                                    >
                                </label>

                                <label>
                                    Passenger type
                                    <select name="members[{{ $index }}][fare_type]"
                                            class="bf-fare-type">
                                        @foreach([
                                            'regular' => 'Regular',
                                            'student' => 'Student',
                                            'senior' => 'Senior citizen',
                                            'pwd' => 'PWD',
                                        ] as $value => $text)
                                            <option value="{{ $value }}"
                                                @selected(($member['fare_type'] ?? 'regular') === $value)>
                                                {{ $text }}
                                                — ₱{{ number_format(
                                                    $value === 'regular'
                                                        ? $trip->fare
                                                        : round($trip->fare * .8, 0),
                                                    2
                                                ) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </label>

                                <label>
                                    Mobile number
                                    <input
                                        class="bf-contact"
                                        type="tel"
                                        name="members[{{ $index }}][contact]"
                                        value="{{ $member['contact'] ?? '' }}"
                                        placeholder="09XXXXXXXXX"
                                        pattern="09[0-9]{9}"
                                        maxlength="11"
                                        inputmode="numeric"
                                        required
                                    >
                                </label>

                                <label>
                                    Discount ID number
                                    <input
                                        class="bf-discount-id"
                                        name="members[{{ $index }}][discount_id]"
                                        value="{{ $member['discount_id'] ?? '' }}"
                                        maxlength="80"
                                        placeholder="Required for discounted passengers"
                                    >
                                </label>
                            </div>
                        </fieldset>
                    @endfor

                    <p class="bf-muted">
                        Student, senior citizen and PWD passengers must
                        present their valid ID for verification.
                    </p>

                    <label class="bf-check">
                        <input type="checkbox"
                               name="agree"
                               value="1"
                               @checked(old('agree'))
                               required>
                        I confirm that the passenger details are correct.
                    </label>

                    <div class="bf-actions">
                        <a class="bf-outline" href="{{ $backUrl }}">← Back</a>
                        <button class="bf-button" type="submit">
                            Continue to Select Seats →
                        </button>
                    </div>
                </form>

            @elseif($phase === 3)
                <h1>Choose your seats</h1>

                @if($unassigned)
                    <div class="bf-error" role="alert">
                        This trip has existing bookings without seat assignments.
                        Please contact SMTC or choose another trip.
                    </div>
                @endif

                <form method="post"
                      action="/trips/{{ $trip->id }}/book"
                      class="bf-card bf-seat-form"
                      id="bf-seat-form"
                      data-pax="{{ $pax }}"
                      data-blocked="{{ $unassigned ? 'true' : 'false' }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="bf-seat-intro">
                        <p>Select {{ $pax }} seats for {{ $pax }} passengers.</p>

                        <div class="bf-seat-legend">
                            <span><i></i> Available</span>
                            <span><i class="selected"></i> Selected</span>
                            <span><i class="booked"></i> Booked</span>
                        </div>

                        <small class="bf-muted">
                            Seats are reserved only after you continue to payment.
                        </small>
                    </div>

                    <div class="bf-seat-layout">
                        <div class="bf-bus">
                            <div class="bf-front-label">FRONT</div>

                            @php
                                $rows = [
                                    ['driver', null, 1, 2],
                                    [3, 4, 'entry', null],
                                    [5, 6, 7, 8],
                                    [9, 10, 11, 12],
                                    [13, 14, 15, 16],
                                    [17, 18, 19, 20],
                                    [21, 22, 23, 24, 25],
                                ];

                                $previousSeats = array_map(
                                    'intval',
                                    (array) old('seats', [])
                                );
                            @endphp

                            @foreach($rows as $row)
                                <div class="bf-seat-row {{ count($row) === 5 ? 'bf-bench' : '' }}">
                                    @foreach($row as $seat)
                                        @if(is_int($seat))
                                            @php
                                                $taken = in_array($seat, $occupied, true);
                                            @endphp

                                            <label class="bf-seat">
                                                <input
                                                    type="checkbox"
                                                    name="seats[]"
                                                    value="{{ $seat }}"
                                                    @disabled($taken || $unassigned)
                                                    @checked(!$taken && in_array($seat, $previousSeats, true))
                                                    aria-label="Seat {{ $seat }}{{ $taken ? ', booked' : '' }}"
                                                >
                                                <span>{{ $seat }}</span>
                                            </label>
                                        @elseif($seat === 'driver')
                                            <div class="bf-driver"
     aria-label="Driver, not a passenger seat">

    <svg class="bf-steering-wheel"
         viewBox="0 0 48 48"
         aria-hidden="true"
         focusable="false">
        <circle cx="24" cy="24" r="18"></circle>
        <circle cx="24" cy="24" r="5"></circle>
        <path d="M7 20h12M29 20h12M21 28l-5 11M27 28l5 11"></path>
    </svg>

    <small>DRIVER</small>
</div>
                                        @elseif($seat === 'entry')
                                            <div class="bf-entry">ENTRY</div>
                                        @else
                                            <div aria-hidden="true"></div>
                                        @endif
                                    @endforeach
                                </div>
                            @endforeach

                            <div class="bf-front-label">REAR</div>
                        </div>

                        <div class="bf-seat-assignment">
                            <h2>Your seat assignment</h2>

                            <p class="bf-muted">
                                25 passenger seats<br>
                                2 front + 23 rear
                            </p>

                            <ol id="bf-assignments">
                                @foreach($members as $member)
                                    <li data-name="{{ $member['name'] }}">
                                        {{ $member['name'] }} — Select a seat
                                    </li>
                                @endforeach
                            </ol>

                            <p id="bf-selection-count" aria-live="polite">
                                Select {{ $pax }} seats.
                            </p>

                            <button class="bf-button"
                                    type="submit"
                                    id="bf-seat-submit"
                                    @disabled($unassigned)>
                                Continue to Payment →
                            </button>

                            <a class="bf-back" href="{{ $backUrl }}">
                                ← Edit passenger details
                            </a>
                        </div>
                    </div>
                </form>

                       @elseif($phase === 4)
                <div class="bf-card bf-form">
                    <div class="bf-payment-heading">
                        <h1>Complete your payment</h1>
                        <span class="bf-chip">Awaiting payment</span>
                    </div>

                    <p class="bf-muted">
                        Choose scan-to-pay with manual verification
                        or secure Xendit checkout.
                    </p>

                    <div class="bf-payment-amount">
                        <small>Amount to pay</small>
                        <strong>
                            ₱{{ number_format($booking->amount, 2) }}
                        </strong>
                    </div>

                    <p class="bf-hold" id="bf-xendit-hold">
                        Reservation expires:
                        {{ date('d M Y, g:i A', strtotime($booking->expires_at)) }}
                    </p>

                    @if(session('error'))
                        <p class="bf-muted" role="alert">
                            {{ session('error') }}
                        </p>
                    @endif

                    @if(!$booking->xendit_session_id)
                        <div class="tl-pay-grid">
                            <section
                                class="tl-pay-panel"
                                aria-labelledby="tl-qr-title"
                            >
                                <h2 id="tl-qr-title">
                                    Scan to pay with GCash
                                </h2>

                                <div class="tl-qr-crop">
                                    <img
                                        src="/assets/gcash-personal-qr.png"
                                        alt="GCash recipient QR code for JO*N BR***N L."
                                    >
                                </div>

                                <p class="tl-recipient">
                                    Recipient:
                                    <strong>JO*N BR***N L.</strong>
                                </p>

                                <p class="tl-qr-amount">
                                    Send exactly
                                    <strong>
                                        ₱{{ number_format($booking->amount, 2) }}
                                    </strong>
                                </p>

                                <p class="bf-muted">
                                    Check the recipient in GCash before sending.
                                    Transfer fees, if shown, are separate
                                    from your fare.
                                </p>

                                <a
                                    href="/assets/gcash-personal-qr.png"
                                    download="TranspoLink-GCash-QR.png"
                                >
                                    Save QR image
                                </a>
                            </section>

                            <section
                                class="tl-pay-panel"
                                aria-labelledby="tl-proof-title"
                            >
                                <h2 id="tl-proof-title">
                                    Submit payment proof
                                </h2>

                                <form
                                    method="post"
                                    action="/bookings/{{ $booking->id }}/payment"
                                    enctype="multipart/form-data"
                                    class="tl-proof-form"
                                >
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="payment_method"
                                        value="GCash"
                                    >

                                    <label for="tl-reference">
                                        GCash reference number *
                                    </label>

                                    <input
                                        id="tl-reference"
                                        name="payment_reference"
                                        type="text"
                                        value="{{ old('payment_reference') }}"
                                        required
                                        minlength="4"
                                        maxlength="100"
                                        placeholder="Enter your transaction reference"
                                        autocomplete="off"
                                    >

                                    <label for="tl-receipt">
                                        Upload payment receipt *
                                    </label>

                                    <input
                                        id="tl-receipt"
                                        name="receipt"
                                        type="file"
                                        accept="image/jpeg,image/png"
                                        required
                                        aria-describedby="tl-file-help"
                                    >

                                    <p id="tl-file-help" class="bf-muted">
                                        JPG or PNG, maximum 2 MB.
                                        Show the reference number,
                                        recipient and amount.
                                    </p>

                                    <button
                                        type="submit"
                                        class="bf-button"
                                    >
                                        Submit Payment Proof
                                    </button>

                                    <p class="bf-muted">
                                        Submitting proof does not confirm payment.
                                        SMTC checks the actual GCash transaction
                                        before approving your booking.
                                        Seats remain held until the booking
                                        cutoff shown after submission.
                                    </p>
                                </form>
                            </section>
                        </div>

                        <div class="tl-pay-divider">
                            Or pay through Xendit
                        </div>

                        <p class="bf-muted">
                            Use one payment method only.
                            Once Xendit checkout starts, this booking
                            uses Xendit payment verification.
                        </p>
                    @else
                        <div class="tl-pay-panel">
                            <h2>Continue your Xendit checkout</h2>

                            <p>
                                A Xendit checkout has already been started
                                for this booking. Continue below or check
                                its payment status. Do not send another
                                payment to the personal QR.
                            </p>
                        </div>
                    @endif

                    <div class="bf-actions">
                        <a class="bf-outline" href="{{ $backUrl }}">
                            Booking details
                        </a>

                        <form
                            method="post"
                            action="/bookings/{{ $booking->id }}/xendit/start"
                        >
                            @csrf

                            <button class="bf-button" type="submit">
                                Continue to GCash →
                            </button>
                        </form>
                    </div>

                    @if($booking->xendit_session_id)
                        <a
                            class="bf-detail-link"
                            href="/bookings/{{ $booking->id }}/xendit/status"
                        >
                            Already paid? Check payment status
                        </a>
                    @endif

                    <a
                        class="bf-detail-link"
                        href="/bookings/{{ $booking->id }}/passengers"
                    >
                        View passenger and seat details
                    </a>
                </div>

            @elseif($phase === 5)
                <div class="bf-card bf-form">
                    <h1>Passenger and seat details</h1>
                    <p class="bf-muted">{{ $booking->reference }}</p>

                    <div class="bf-table-wrap">
                        <table class="bf-table">
                            <thead>
                                <tr>
                                    <th>Passenger</th>
                                    <th>Seat</th>
                                    <th>Fare type</th>
                                    <th>ID number</th>
                                    <th>Fare</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($members as $member)
                                    <tr>
                                        <td>{{ $member['name'] }}</td>
                                        <td>{{ $member['seat'] }}</td>
                                        <td>{{ ucfirst($member['fare_type']) }}</td>
                                        <td>{{ $member['discount_id'] ?: '—' }}</td>
                                        <td>₱{{ number_format($member['fare'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">
                                            This older booking has no recorded seat assignments.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(
                        $manifest?->receipt_path
                        && (
                            auth()->user()->role === 'admin'
                            || (int) auth()->id() === (int) $booking->user_id
                        )
                    )
                        <a class="bf-outline"
                           href="/bookings/{{ $booking->id }}/receipt">
                            Download payment receipt
                        </a>
                    @endif

                    <div class="bf-actions">
                        <a class="bf-outline" href="/dashboard">Dashboard</a>

                        @if(auth()->user()->role !== 'driver')
                            <a class="bf-button"
                               href="/bookings/{{ $booking->id }}">
                                Booking details →
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </section>
    </div>
</main>

<footer class="bf-footer">
    <span>San Miguel Transport Cooperative</span>
    <span>Moving people. Connecting Leyte.</span>
</footer>
                            <script>
(function () {
    function enableTripCards() {
        document.querySelectorAll('.bf-card.bf-trip').forEach(function (card) {
            const link = card.querySelector('a.bf-button[href]');
            if (!link || card.dataset.cardClickable === 'true') return;

            card.dataset.cardClickable = 'true';
            card.classList.add('bf-trip-clickable');

            card.addEventListener('click', function (event) {
                /* Preserve links, buttons and other existing controls. */
                if (event.defaultPrevented || event.button !== 0) return;

                if (event.target.closest(
                    'a, button, input, select, textarea, label, summary, [contenteditable], [role="button"]'
                )) return;

                /* Allow passengers to select and copy card text. */
                const selection = window.getSelection();
                if (selection && selection.toString().trim()) return;

                if (event.ctrlKey || event.metaKey || event.shiftKey) {
                    window.open(link.href, '_blank', 'noopener');
                    return;
                }

                link.click();
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', enableTripCards, {
            once: true
        });
    } else {
        enableTripCards();
    }
})();
</script>
<dialog id="tl-guest-help" aria-labelledby="tl-help-title" aria-describedby="tl-help-intro">
 <div class="th-inner">
  <div class="th-heading">
   <button class="th-x" type="button" data-tl-help-close aria-label="Close Help and Support" autofocus><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
   <span class="th-symbol" aria-hidden="true">?</span>
   <h2 id="tl-help-title">Help &amp; Support</h2>
   <p id="tl-help-intro">How can we help you today?</p>
  </div>
  <details open>
   <summary><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h18v4a2 2 0 0 0 0 4v4H3v-4a2 2 0 0 0 0-4V7ZM8 7v2m0 4v2m0 2v2"/></svg><span>How to book a trip</span></summary>
   <div class="th-answer"><p>Choose your route and departure date, select a trip, and complete your passenger and payment details.</p><a href="/schedules">Find trips &rarr;</a></div>
  </details>
  <details>
   <summary><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="16" rx="3"/><path d="M5 11h14M8 19v2m8-2v2M8 15h.01M16 15h.01"/></svg><span>Track your bus</span></summary>
   <div class="th-answer"><p>Open Live Tracking to view buses sharing their locations. If no buses appear, there may be no active trips or location updates may be unavailable. Locations depend on GPS and internet connectivity and may be delayed.</p><a href="/tracking">Open Live Tracking &rarr;</a></div>
  </details>
  <details>
   <summary><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg><span>Booking &amp; payment concerns</span></summary>
   <div class="th-answer"><p>Sign in and open My Bookings to check your reservation and payment status. If you paid but your booking is not confirmed, contact SMTC with your booking reference and payment transaction reference before making another payment. Never share your OTP, MPIN, or password.</p><a href="/portal/bookings">My Bookings &rarr;</a></div>
  </details>
  <section class="th-contact" aria-labelledby="tl-help-contact">
   <h3 id="tl-help-contact">Need more help?</h3>
   <p>Have your booking reference ready when contacting SMTC.</p>
   <div class="th-contact-actions">
    <div><a href="tel:+639756764341"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h4l2 5-3 2a15 15 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2C10 21 3 14 3 5a2 2 0 0 1 2-2Z"/></svg><span>Call SMTC</span></a><small>09756764341</small></div>
    <div><a class="th-email" href="mailto:sanmigueltransportcooperative@gmail.com?subject=TranspoLink%20booking%20support"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 6 10 7L22 6"/></svg><span>Email SMTC</span></a><small>sanmigueltransportcooperative@gmail.com</small></div>
   </div>
  </section>
  <div class="th-footer"><small>San Miguel Transport Cooperative</small><button class="th-close" type="button" data-tl-help-close>Close</button></div>
 </div>
</dialog>
<script>
(() => {
 const dialog = document.getElementById('tl-guest-help');
 const trigger = document.querySelector('[data-tl-help-open]');
 if (!dialog || !trigger || typeof dialog.showModal !== 'function') return;
 let previousOverflow = '';
 trigger.addEventListener('click', event => {
  event.preventDefault();
  if (dialog.open) return;
  previousOverflow = document.body.style.overflow;
  const firstGuide = dialog.querySelector('details');
  if (firstGuide) firstGuide.open = true;
  dialog.showModal();
  document.body.style.overflow = 'hidden';
 });
 dialog.querySelectorAll('[data-tl-help-close]').forEach(button => {
  button.addEventListener('click', () => dialog.close());
 });
 dialog.addEventListener('click', event => {
  if (event.target !== dialog) return;
  const rect = dialog.getBoundingClientRect();
  if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
 });
 dialog.addEventListener('close', () => {
  document.body.style.overflow = previousOverflow;
  trigger.focus({preventScroll:true});
 });
})();
</script>
@include('partials.trip-selection')
</body>
</html>