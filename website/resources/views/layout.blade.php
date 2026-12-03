@php
    $page = $page ?? 'overview';
    $role = auth()->user()?->role ?? 'guest';

    $isPassengerTracking =
        $role === 'passenger' && $page === 'tracking';

    $isPublicTracking =
        $page === 'tracking'
        && in_array($role, ['guest', 'passenger'], true);

    $usesPassengerHeader =
        (
            $role === 'passenger'
            && in_array(
                $page,
                ['overview', 'bookings', 'tracking', 'profile'],
                true
            )
        )
        || (
            $page === 'advisories'
            && in_array($role, ['guest', 'passenger'], true)
        );

    $usesPassengerNavigation =
        (
            $role === 'passenger'
            && in_array($page, ['overview', 'tracking', 'profile'], true)
        )
        || (
            $page === 'advisories'
            && in_array($role, ['guest', 'passenger'], true)
        );

    $bodyClass = match ($role) {
        'passenger' => match ($page) {
            'profile' => 'passenger-ui passenger-dashboard-ui passenger-profile-ui',
            'bookings' =>
                'passenger-ui passenger-bookings-ui',

            'overview' =>
                'passenger-ui passenger-dashboard-ui',
                'advisories' =>
    'passenger-ui passenger-dashboard-ui',

            'tracking' =>
                'passenger-ui passenger-dashboard-ui tracking-guest-ui tracking-passenger-ui',

            default =>
                'passenger-ui',
        },

        'admin' => 'admin-ui',

        'driver' =>
            'driver-ui driver-clean-ui'
            . (
                $page === 'trips'
                    ? ' driver-trips-ui'
                    : (
                        $page === 'overview'
                            ? ''
                            : ' driver-secondary-ui'
                    )
            ),

        default =>
            auth()->check()
                ? ''
                : (
                    $page === 'tracking'
                        ? 'guest-ui tracking-guest-ui'
                        : 'guest-ui'
                ),
    };

    if (
        $page === 'advisories'
        && in_array($role, ['guest', 'passenger'], true)
    ) {
        $bodyClass .= ' advisory-clean-ui';
    }

    $nav = match ($role) {
        'admin' => [
            'overview' => 'Overview',
            'trips' => 'Trips & Schedules',
            'bookings' => 'Bookings',
            'fleet' => 'Fleet & Drivers',
            'tracking' => 'Live Tracking',
            'advisories' => 'Advisories',
            'reports' => 'Reports',
            'settings' => 'Settings',
        ],

        'driver' => [
            'overview' => 'Dashboard',
            'trips' => 'My Trips',
            'tracking' => 'Route & Tracking',
            'advisories' => 'Advisories',
            'profile' => 'Profile',
        ],

        default => [
            'overview' => 'Overview',
            'trips' => 'Find Trips',
            'bookings' => 'My Bookings',
            'tracking' => 'Live Tracking',
            'advisories' => 'Advisories',
        ],
    };
@endphp

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    @auth
        <script>
            try {
                document.documentElement.dataset.userTheme =
                    localStorage.getItem('transpolink-user-theme') === 'dark'
                        ? 'dark'
                        : 'light';
            } catch (_) {
                document.documentElement.dataset.userTheme = 'light';
            }
        </script>
    @endauth

   <title>{{ request()->is('/') ? 'Home-SMTC,Inc.' : ucwords(str_replace('_', ' ', $page)) . ' | TranspoLink' }}</title>

    <link rel="stylesheet" href="/assets/app.css">

    <link
        rel="icon"
        type="image/png"
        sizes="32x32"
        href="/assets/smtc-favicon-v3.png"
    >

    <link
        rel="apple-touch-icon"
        sizes="180x180"
        href="/assets/smtc-apple-v3.png"
    >

    <link
        rel="manifest"
        href="/assets/transpolink-v3.webmanifest?v=5"
        crossorigin="use-credentials"
    >

    <link rel="stylesheet" href="/assets/leaflet.css">

    @if($role === 'passenger')
        <link
            rel="stylesheet"
            href="/assets/passenger-glass-v1.css?v=2"
        >
    @endif

    @if($role === 'admin')
        <link
            rel="stylesheet"
            href="/assets/admin-glass-v1.css?v=1"
        >
    @endif

    @guest
        <link
            rel="stylesheet"
            href="/assets/guest-glass-v1.css?v=1"
        >
    @endguest

    @if($role === 'driver')
        <link
            rel="stylesheet"
            href="/assets/driver-glass-v1.css?v=1"
        >
    @endif

    @auth
        <link
            rel="stylesheet"
            href="/assets/user-theme-v1.css?v=1"
        >
    @endauth

    <link
        rel="stylesheet"
        href="/assets/liquid-glass.css?v=driver-fix-1"
    >

    <link rel="stylesheet" href="/assets/motion.css?v=1">

    <link
        rel="stylesheet"
        href="/assets/guest-motion.css?v=2"
    >

    <link
        rel="stylesheet"
        href="/assets/admin-layout.css?v=2"
    >

    @if($isPublicTracking)
        <link
            rel="stylesheet"
            href="/assets/guest-tracking.css?v=guest-header-8"
        >
    @endif

    @if(
        $role === 'passenger'
        && in_array($page, ['overview', 'bookings', 'tracking', 'advisories', 'profile'], true)
    )
        <link
            rel="stylesheet"
            href="/assets/passenger-bookings.css?v=profile-4"
        >
    @endif

    @if(
        $page === 'advisories'
        && in_array($role, ['guest', 'passenger'], true)
    )
        <link
            rel="stylesheet"
            href="/assets/advisory-clean.css?v=2"
        >
    @endif

    @if($role === 'admin')
        <link
            rel="stylesheet"
            href="/assets/admin-clean.css?v=2"
        >
    @endif

    @if($role === 'driver')
        <link
            rel="stylesheet"
            href="/assets/driver-clean.css?v=4"
        >
    @endif

    @if($isPassengerTracking)
        <style>
            /*
             * Passenger Tracking header/navigation:
             * same structure and palette as Passenger Overview.
             */
            html:root body.passenger-ui.tracking-passenger-ui {
                background: #f1f2f4;
                color: #142544;
                margin: 0;
                padding: 0;
            }

            html:root body.tracking-passenger-ui > .pb-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 18px;
                width: 100%;
                min-height: 96px;
                margin: 0;
                padding: 20px 30px;
                border: 0;
                border-radius: 0;
                background: #fff;
                color: #142544;
                box-sizing: border-box;
            }

            html:root body.tracking-passenger-ui
            .pb-header .pb-brand {
                display: flex;
                flex-direction: column;
                gap: 5px;
                color: #142544;
                text-decoration: none;
            }

            html:root body.tracking-passenger-ui
            .pb-brand strong {
                color: #142544;
                font-size: 40px;
                font-weight: 900;
                line-height: 1;
                letter-spacing: -.05em;
            }

            html:root body.tracking-passenger-ui
            .pb-brand > span {
                color: #142544;
                font-size: 11px;
                line-height: 1.5;
            }

            html:root body.tracking-passenger-ui
            .pb-header-links {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 20px;
            }

            html:root body.tracking-passenger-ui
            .pb-header-links form {
                margin: 0;
            }

            html:root body.tracking-passenger-ui
            .pb-account {
                display: inline-flex;
                align-items: center;
                gap: 12px;
                color: #142544;
                text-decoration: none;
                font-size: 13px;
            }

            html:root body.tracking-passenger-ui
            .pb-account small {
                display: block;
                margin-top: 4px;
                color: #64748b;
                font-size: 11px;
            }

            html:root body.tracking-passenger-ui
            .pb-avatar {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 42px;
                height: 42px;
                border-radius: 50%;
                background: #edf2f9;
                color: #193b65;
                font-weight: 700;
            }

            html:root body.tracking-passenger-ui
            .pb-signout {
                padding: 10px 0 10px 20px;
                border: 0;
                border-left: 1px solid #dfe5ee;
                background: transparent;
                color: #142544;
                font: inherit;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
            }

            html:root body.tracking-passenger-ui
            .pb-navigation.pb-overview-nav {
                position: relative;
                inset: auto;
                transform: none;
                display: flex;
                align-items: center;
                justify-content: flex-start;
                flex-wrap: wrap;
                gap: 14px;
                width: calc(100% + 48px);
                max-width: none;
                min-height: 82px;
                margin: 0 -24px;
                padding: 12px 24px;
                border: 0;
                border-radius: 0;
                background: #122039;
                box-shadow: none;
                box-sizing: border-box;
            }

            html:root body.tracking-passenger-ui
            .pb-navigation.pb-overview-nav > a {
                position: relative;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                min-height: 48px;
                padding: 12px 24px;
                border: 0;
                border-radius: 8px;
                background: transparent;
                color: #fff;
                font-size: 14px;
                font-weight: 600;
                text-decoration: none;
                white-space: nowrap;
                box-shadow: none;
            }

            html:root body.tracking-passenger-ui
            .pb-navigation.pb-overview-nav > a.selected {
                background: linear-gradient(110deg, #f7851c, #df5c00);
                color: #fff;
                outline: none;
                box-shadow: none;
            }

            html:root body.tracking-passenger-ui
            .pb-navigation.pb-overview-nav > a::after {
                content: none;
            }

            html:root body.tracking-passenger-ui
            .pb-navigation .icon {
                width: 21px;
                height: 21px;
                color: inherit;
            }

            html:root[data-user-theme="dark"]
            body.passenger-ui.tracking-passenger-ui {
                background: #101a2e;
                color: #edf3ff;
            }

            html:root[data-user-theme="dark"]
            body.tracking-passenger-ui > .pb-header {
                background: #1c2a43;
                color: #edf3ff;
            }

            html:root[data-user-theme="dark"]
            body.tracking-passenger-ui :is(
                .pb-brand strong,
                .pb-brand > span,
                .pb-account,
                .pb-signout
            ) {
                color: #edf3ff;
            }

            html:root[data-user-theme="dark"]
            body.tracking-passenger-ui .pb-account small {
                color: #b5c3d8;
            }

            html:root[data-user-theme="dark"]
            body.tracking-passenger-ui .pb-avatar {
                background: #30425c;
                color: #edf3ff;
            }

            html:root[data-user-theme="dark"]
            body.tracking-passenger-ui .pb-signout {
                border-color: #3a4b65;
            }

            @media (max-width: 760px) {
                html:root body.tracking-passenger-ui > .pb-header {
                    padding: 18px 14px;
                }

                html:root body.tracking-passenger-ui
                .pb-header-links {
                    gap: 12px;
                }

                html:root body.tracking-passenger-ui
                .pb-brand strong {
                    font-size: 32px;
                }

                html:root body.tracking-passenger-ui
                .pb-navigation.pb-overview-nav {
                    width: calc(100% + 28px);
                    margin: 0 -14px;
                    padding: 10px 14px;
                    min-height: 68px;
                    gap: 8px;
                    flex-wrap: nowrap;
                    overflow-x: auto;
                    scrollbar-width: thin;
                }

                html:root body.tracking-passenger-ui
                .pb-navigation.pb-overview-nav > a {
                    flex: 0 0 auto;
                    padding: 10px 14px;
                    font-size: 12px;
                }
            }
        </style>
    @endif
    <style>
    /* Consistent centered passenger navigation. */
    @media (min-width: 761px) {
        html:root body.passenger-ui
        .shell > nav.pb-navigation.pb-overview-nav {
            display: flex;
            align-items: center;
            justify-content: center !important;
            flex-wrap: wrap;
            gap: 14px;
            min-height: 82px;
            padding-top: 12px;
            padding-bottom: 12px;
            box-sizing: border-box;
        }

        html:root body.passenger-ui
        .shell > nav.pb-navigation.pb-overview-nav > a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            gap: 10px;
            min-height: 56px;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            white-space: nowrap;
            box-sizing: border-box;
        }

        html:root body.passenger-ui
        .shell > nav.pb-navigation.pb-overview-nav > a .icon {
            width: 21px;
            height: 21px;
            flex-shrink: 0;
        }
    }
</style>
<style>
    /* Shared SMTC header logo. */
    html:root body a.smtc-header-brand {
        display: inline-flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: center !important;
        flex: 0 1 220px;
        gap: 0 !important;

        width: 220px !important;
        max-width: 100% !important;
        min-width: 0 !important;
        height: auto !important;
        min-height: 0 !important;

        margin: 0 !important;
        padding: 8px 10px !important;
        box-sizing: border-box;

        background: #fff !important;
        border: 0 !important;
        border-radius: 8px !important;
        box-shadow: none !important;
        text-decoration: none !important;
        line-height: 1 !important;
        overflow: visible !important;
    }

    html:root body a.smtc-header-brand::before,
    html:root body a.smtc-header-brand::after {
        content: none !important;
        display: none !important;
    }

    html:root body a.smtc-header-brand > img.smtc-header-logo {
        display: block !important;
        position: static !important;
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        max-height: none !important;

        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;

        background: transparent !important;
        object-fit: contain !important;
        transform: none !important;
        filter: none !important;
        opacity: 1 !important;
        visibility: visible !important;
        box-shadow: none !important;
    }

    html:root body a.smtc-header-brand:focus-visible {
        outline: 3px solid #ff850a !important;
        outline-offset: 4px;
    }

    /* Fit the logo inside the narrower admin sidebar. */
    html:root body.admin-ui a.smtc-header-brand {
        width: 210px !important;
        flex-basis: 210px;
    }

    @media (max-width: 760px) {
        html:root body a.smtc-header-brand,
        html:root body.admin-ui a.smtc-header-brand {
            width: 174px !important;
            flex-basis: 174px;
            padding: 6px 8px !important;
        }
    }

    @media (max-width: 380px) {
        html:root body a.smtc-header-brand,
        html:root body.admin-ui a.smtc-header-brand {
            width: 150px !important;
            flex-basis: 150px;
        }
    }
</style>
<style>
    /* Remove the white logo box in every theme. */
    html:root body a.smtc-header-brand {
        background: transparent !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }

    /* Original brand colors in light mode. */
    html:root body a.smtc-header-brand > img.smtc-header-logo {
        filter: none !important;
    }

    /* White logo for dark mode. */
    html:root[data-user-theme="dark"]
    body a.smtc-header-brand > img.smtc-header-logo {
        filter: brightness(0) invert(1) !important;
    }

    /* Admin sidebar is navy even in light mode. */
    html:root body.admin-ui
    .admin-layout-sidebar a.smtc-header-brand > img.smtc-header-logo {
        filter: brightness(0) invert(1) !important;
    }
</style>
<style>
    /* Preserve the original logo colors in every theme. */
    html:root body a.smtc-header-brand > img.smtc-header-logo,
    html:root[data-user-theme="dark"]
    body a.smtc-header-brand > img.smtc-header-logo,
    html:root body.admin-ui
    .admin-layout-sidebar a.smtc-header-brand > img.smtc-header-logo {
        filter: none !important;

        /* Thin outline keeps navy letters visible on dark backgrounds. */
        -webkit-filter: none !important;
        filter:
            drop-shadow(1px 0 0 rgba(255,255,255,.8))
            drop-shadow(-1px 0 0 rgba(255,255,255,.8))
            drop-shadow(0 1px 0 rgba(255,255,255,.8))
            drop-shadow(0 -1px 0 rgba(255,255,255,.8))
            !important;
    }

    /* No outline needed on light headers. */
    html:root:not([data-user-theme="dark"])
    body:not(.admin-ui)
    a.smtc-header-brand > img.smtc-header-logo {
        filter: none !important;
    }
</style>

<style>
/* Shared compact header for guest Tracking and Advisories only. */
html:root body.guest-ui > .tl-compact-guest-header {
    display:flex; align-items:center; justify-content:space-between;
    gap:24px; width:100%; min-height:88px; box-sizing:border-box;
    padding:12px clamp(20px,3vw,44px); margin:0;
    background:#fff; color:#102545; border-bottom:1px solid #e5ebf2;
    position:relative; z-index:20;
}
html:root body.guest-ui .tl-compact-guest-header > a.smtc-header-brand {
    display:flex!important; align-items:center; flex:0 1 220px!important;
    width:220px!important; max-width:100%; padding:0!important; margin:0!important;
    background:transparent!important; border:0!important; box-shadow:none!important;
}
html:root body.guest-ui .tl-compact-guest-header img.smtc-header-logo {
    display:block!important; width:100%!important; height:auto!important;
    max-height:64px!important; object-fit:contain!important; filter:none!important;
}
html:root body.guest-ui .tl-compact-actions {
    display:flex; align-items:center; justify-content:flex-end; gap:16px;
    margin:0; padding:0; background:transparent; flex:0 0 auto;
}
html:root body.guest-ui .tl-compact-actions > a {
    display:inline-flex; align-items:center; justify-content:center; gap:10px;
    min-height:46px; padding:10px 22px; box-sizing:border-box;
    border-radius:12px; font-size:14px; font-weight:600; line-height:1.4;
    text-decoration:none; white-space:nowrap; position:static; transform:none;
    transition:background .15s ease, box-shadow .15s ease;
}
html:root body.guest-ui .tl-compact-actions svg {width:22px;height:22px;flex-shrink:0;}
html:root body.guest-ui .tl-compact-actions > .tl-compact-help {
    color:#102545; padding-inline:6px; background:transparent; border:0;
}
html:root body.guest-ui .tl-compact-actions > .tl-compact-signin {
    color:#102545; background:#fff; border:1px solid #18385f;
    box-shadow:0 1px 3px #1025450a;
}
html:root body.guest-ui .tl-compact-actions > .tl-compact-signin:hover {background:#f0f5fb;}
html:root body.guest-ui .tl-compact-actions > .tl-compact-register {
    color:#fff; background:#ff7010; border:1px solid #ff7010;
}
html:root body.guest-ui .tl-compact-actions > .tl-compact-register:hover {background:#e85e00;}
html:root body.guest-ui .tl-compact-actions > a:focus-visible {
    outline:3px solid #4b96ed; outline-offset:3px;
}
@media(max-width:760px) {
    html:root body.guest-ui > .tl-compact-guest-header {min-height:78px;padding:10px 16px;gap:12px;}
    html:root body.guest-ui .tl-compact-guest-header > a.smtc-header-brand {width:174px!important;flex-basis:174px!important;min-width:0;}
    html:root body.guest-ui .tl-compact-actions {gap:8px;}
    html:root body.guest-ui .tl-compact-actions > .tl-compact-help {display:none;}
    html:root body.guest-ui .tl-compact-actions > a {min-height:42px;padding:9px 12px;font-size:12px;gap:6px;border-radius:10px;}
    html:root body.guest-ui .tl-compact-actions svg {width:18px;height:18px;}
}
@media(max-width:380px) {
    html:root body.guest-ui > .tl-compact-guest-header {padding-inline:12px;gap:10px;}
    html:root body.guest-ui .tl-compact-guest-header > a.smtc-header-brand {width:140px!important;flex-basis:140px!important;}
    html:root body.guest-ui .tl-compact-actions > a {padding-inline:10px;}
    html:root body.guest-ui .tl-compact-actions svg {display:none;}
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
html:root body.guest-ui .tl-compact-actions > .tl-compact-register {
    background: linear-gradient(110deg, #ef7900, #bd3e00);
    border-color: #c54b00;
    color: #fff;
}

html:root body.guest-ui .tl-compact-actions > .tl-compact-register:hover {
    background: linear-gradient(110deg, #d96c00, #a93600);
    border-color: #a93600;
}
</style>
</head>

<body class="{{ $bodyClass }}">

    @if($role === 'guest' && in_array($page, ['tracking', 'advisories'], true))
        <header class="tl-compact-guest-header">
            <a class="smtc-header-brand" href="/" aria-label="SMTC home">
                <img class="smtc-header-logo" src="/assets/smtc-footer-logo.png?v=1" alt="SMTC — San Miguel Transport Cooperative" decoding="async">
            </a>
            <nav class="tl-compact-actions" aria-label="Account and help">
                <a class="tl-compact-help" href="mailto:sanmigueltransportcooperative@gmail.com" data-tl-help-open aria-haspopup="dialog" aria-controls="tl-guest-help"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 0 1 5 .5c0 1.7-2.5 2-2.5 3.5M12 17h.01"/></svg><span>Help</span></a>
                <a class="tl-compact-signin" href="/login"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3h5v18h-5M3 12h12m-5-5 5 5-5 5"/></svg><span>Sign in</span></a>
                <a class="tl-compact-register" href="/register"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="7" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2H2M20 7v6m-3-3h6"/></svg><span>Register</span></a>
            </nav>
        </header>
    @elseif($usesPassengerHeader)
        <header class="pb-header">
            <a
    class="pb-brand smtc-header-brand"
    href="{{ auth()->check() ? '/dashboard' : '/' }}"
    aria-label="SMTC home"
>
    <img
        class="smtc-header-logo"
        src="/assets/smtc-footer-logo.png?v=1"
        alt="SMTC ¡ª San Miguel Transport Cooperative"
        decoding="async"
    >
</a>

            <div class="pb-header-links">
                @if($page === 'bookings')
                    <a
                        href="/portal/bookings"
                        aria-current="page"
                    >
                        My Bookings
                    </a>

                    <a href="/advisories">Advisories</a>
                @endif

                @auth
                    <button
                        id="user-theme-toggle"
                        class="theme-toggle"
                        type="button"
                        aria-label="Switch to dark mode"
                        aria-pressed="false"
                        title="Dark mode"
                    >
                        <svg
                            class="theme-sun"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="4"></circle>
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path>
                        </svg>

                        <svg
                            class="theme-moon"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"></path>
                        </svg>
                    </button>
                @endauth

                @if(
    $role === 'passenger'
    && in_array($page, ['overview', 'tracking', 'advisories', 'profile'], true)
)
    <a class="pb-account" href="/portal/profile">
                        <span class="pb-avatar">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </span>

                        <span>
                            {{ auth()->user()->name }}
                            <small>Passenger</small>
                        </span>
                    </a>

                    <form method="post" action="/logout">
                        @csrf

                        <button class="pb-signout" type="submit">
                            Sign out
                        </button>
                    </form>
                @elseif($role === 'guest')
                    <a href="/login">Sign in</a>
                    <a class="ac-register" href="/register">Register</a>
                @else
                    <a class="pb-dashboard" href="/dashboard">
                        Dashboard
                    </a>
                @endif
            </div>
        </header>
    @else
        @unless($page === 'overview' && $role === 'guest')
            <header class="topbar">
                <a
    class="brand smtc-header-brand"
    href="{{ auth()->check() ? '/dashboard' : '/' }}"
    aria-label="SMTC home"
>
    <img
        class="smtc-header-logo"
        src="/assets/smtc-footer-logo.png?v=1"
        alt="SMTC ¡ª San Miguel Transport Cooperative"
        decoding="async"
    >
</a>

                <div class="header-right">
                    <a
                        class="bell"
                        href="/advisories"
                        aria-label="Service advisories"
                    >
                        {!! icon('advisories') !!}
                    </a>

                    @auth
                        <button
                            id="user-theme-toggle"
                            class="theme-toggle"
                            type="button"
                            aria-label="Switch to dark mode"
                            aria-pressed="false"
                            title="Dark mode"
                        >
                            <svg
                                class="theme-sun"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <circle cx="12" cy="12" r="4"></circle>
                                <path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path>
                            </svg>

                            <svg
                                class="theme-moon"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"></path>
                            </svg>
                        </button>

                        <a class="account" href="/portal/profile">
                            <span class="avatar">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>

                            <span>
                                {{ auth()->user()->name }}

                                <small>
                                    {{
                                        $role === 'admin'
                                            ? 'Admin / Dispatcher'
                                            : ucfirst($role)
                                    }}
                                </small>
                            </span>
                        </a>

                        <form action="/logout" method="post">
                            @csrf

                            <button
                                class="quiet tl-signout-button"
                                type="submit"
                            >
                                <svg
                                    class="tl-signout-icon"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="22"
                                    height="22"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                    focusable="false"
                                >
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <path d="M10 12h11"></path>
                                    <path d="m16 7 5 5-5 5"></path>
                                </svg>

                                <span>Sign out</span>
                            </button>
                        </form>
                    @else
                        <a class="quiet" href="/login">Sign in</a>

                        <a class="button small" href="/register">
                            Register
                        </a>
                    @endauth
                </div>
            </header>
        @endunless
    @endif

    <div class="shell {{
        in_array($role, ['admin', 'driver'], true)
            ? 'with-sidebar'
            : 'passenger-shell'
    }}">

        @if($usesPassengerNavigation)
            <nav
                class="pb-navigation pb-overview-nav"
                aria-label="Main navigation"
            >
                @foreach($nav as $key => $label)
                    @php
                        $url = match ($key) {
                            'overview' =>
                                auth()->check() ? '/dashboard' : '/',

                            'trips' => '/schedules',

                            'tracking' => '/tracking',

                            'advisories' => '/advisories',

                            default => '/portal/' . $key,
                        };
                    @endphp

                    <a
                        class="{{ $key === $page ? 'selected' : '' }}"
                        href="{{ $url }}"
                        @if($key === $page) aria-current="page" @endif
                    >
                        {!! icon($key) !!}
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </nav>
        @elseif($page === 'bookings' && $role === 'passenger')
            <nav
                class="pb-navigation"
                aria-label="Booking navigation"
            >
                <a href="/schedules">Book Trip</a>

                <a
                    class="selected"
                    href="/portal/bookings"
                    aria-current="page"
                >
                    {!! icon('bookings') !!}
                    <span>My Bookings</span>
                </a>

                <a href="/schedules">Trip Schedule</a>
            </nav>
        @elseif(!($page === 'overview' && $role === 'guest'))
            <nav
                class="navigation nav-{{ $role }}"
                aria-label="Main navigation"
            >
                @foreach($nav as $key => $label)
                    @php
                        $url = match ($key) {
                            'overview' =>
                                auth()->check() ? '/dashboard' : '/',

                            'trips' =>
                                in_array($role, ['admin', 'driver'], true)
                                    ? '/portal/trips'
                                    : '/schedules',

                            'tracking' => '/tracking',

                            'advisories' => '/advisories',

                            default => '/portal/' . $key,
                        };
                    @endphp

                    <a
                        class="{{ $page === $key ? 'selected' : '' }}"
                        href="{{ $url }}"
                        @if($page === $key) aria-current="page" @endif
                    >
                        {!! icon($key) !!}

                        <span class="nav-long">
                            {{ $label }}
                        </span>

                        @if($role === 'admin')
                            <span class="nav-short">
                                {{
                                    match ($key) {
                                        'trips' => 'Trips',
                                        'tracking' => 'Tracking',
                                        default => $label,
                                    }
                                }}
                            </span>
                        @endif
                    </a>
                @endforeach

                @if($role === 'admin')
                    <button
                        class="mobile-more"
                        type="button"
                        aria-expanded="false"
                        aria-controls="more-menu"
                    >
                        {!! icon('more') !!}
                        <span>More</span>
                    </button>
                @endif
            </nav>
        @endif

        @if($role === 'admin')
            <div
                id="more-menu"
                class="more-menu"
                hidden
            >
                <a href="/portal/fleet">
                    {!! icon('fleet') !!}
                    Fleet &amp; Drivers
                </a>

                <a href="/advisories">
                    {!! icon('advisories') !!}
                    Advisories
                </a>

                <a href="/portal/reports">
                    {!! icon('reports') !!}
                    Reports
                </a>

                <a href="/portal/settings">
                    {!! icon('settings') !!}
                    Settings
                </a>

                <a href="/portal/profile">
                    {!! icon('profile') !!}
                    Profile &amp; Sign out
                </a>
            </div>
        @endif

        <main>
            @if(session('success'))
                <div class="notice success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="notice danger" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if($role === 'driver' && $page === 'overview')
                @include('partials.driver-dashboard')
            @else
                @yield('content')
            @endif

            <footer>
                San Miguel Transport Cooperative &middot;
                San Miguel &harr; Robinsons Marasbaras

                <span>
                    Moving people. Connecting Leyte.
                </span>
            </footer>
        </main>
    </div>

    <script src="/assets/admin-layout.js?v=4"></script>

    <script src="/assets/leaflet.js"></script>

    <script
        src="/assets/app.js?v=guest-fleet-4"
        defer
    ></script>

    @if($role === 'driver')
        <script
            src="/assets/driver-glass-v1.js?v=1"
            defer
        ></script>
    @endif

    @auth
        <script
            src="/assets/motion.js?v=1"
            defer
        ></script>
    @endauth

    @guest
        <style>
            .guest-ui .guest-panel-column {
                display: flex;
                flex-direction: column;
                gap: 22px;
                min-width: 0;
            }

            .guest-ui .guest-panel-column > .card {
                margin: 0;
            }

            @media (max-width: 760px) {
                .guest-ui .guest-panel-column {
                    display: contents;
                }

                .guest-ui .guest-panel-order-1 {
                    order: 1;
                }

                .guest-ui .guest-panel-order-2 {
                    order: 2;
                }

                .guest-ui .guest-panel-order-3 {
                    order: 3;
                }

                .guest-ui .guest-panel-order-4 {
                    order: 4;
                }
            }
        </style>

        <script>
            (function () {
                const grid = document.querySelector(
                    '.guest-ui .grid.two'
                );

                if (!grid) return;

                const cards = Array.from(grid.children);

                if (
                    cards.length !== 4 ||
                    !cards.every(card => card.classList.contains('card'))
                ) {
                    return;
                }

                cards.forEach((card, index) => {
                    card.classList.add(
                        'guest-panel-order-' + (index + 1)
                    );
                });

                const left = document.createElement('div');
                const right = document.createElement('div');

                left.className = 'guest-panel-column';
                right.className = 'guest-panel-column';

                left.append(cards[0], cards[2]);
                right.append(cards[1], cards[3]);

                grid.append(left, right);

                window.dispatchEvent(new Event('resize'));
            })();
        </script>
    @endguest

    <script
        src="/assets/guest-motion.js?v=2"
        defer
    ></script>

@if($role === 'guest' && in_array($page, ['tracking', 'advisories'], true))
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
@endif
@include('partials.booking-alerts')
</body>
</html>