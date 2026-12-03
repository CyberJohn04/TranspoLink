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

    <meta name="referrer" content="no-referrer">

    <title>
        @yield('title', 'Booking') · TranspoLink
    </title>

    <link
        rel="icon"
        href="/assets/smtc-favicon-v3.png"
    >

    <link
        rel="stylesheet"
        href="/assets/booking-pass.css?v=1"
    >
</head>

<body class="bp-shell">
    <header class="bp-header">
        <a href="/" aria-label="SMTC home">
            <img
                src="/assets/smtc-footer-logo.png?v=1"
                alt="San Miguel Transport Cooperative"
            >
        </a>

        <nav aria-label="Account navigation">
            @if(auth()->user()?->role === 'passenger')
                <a href="/portal/bookings">
                    My Bookings
                </a>
            @endif

            <a href="/advisories">Advisories</a>

            <a class="bp-outline" href="/dashboard">
                Dashboard
            </a>
        </nav>
    </header>

    <nav class="bp-nav" aria-label="Booking navigation">
        @if(auth()->user()?->role === 'passenger')
            <a href="/schedules">Book Trip</a>

            <a href="/schedules?mode=timetable">
                Trip Schedule
            </a>
        @else
            <span>
                SMTC · Authorized boarding verification
            </span>
        @endif
    </nav>

    <main class="bp-app">
        @if(session('success'))
            <p
                class="bp-message bp-good"
                role="status"
            >
                {{ session('success') }}
            </p>
        @endif

        @if($errors->any())
            <div
                class="bp-message bp-bad"
                role="alert"
            >
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bp-footer">
        <strong>
            San Miguel Transport Cooperative
        </strong>

        <span>
            Moving people. Connecting Leyte.
        </span>
    </footer>

    <script
        src="/assets/booking-pass.js?v=1"
        defer
    ></script>

    @stack('scripts')
</body>
</html>