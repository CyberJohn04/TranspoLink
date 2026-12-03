<aside class="pd-sidebar" aria-label="Passenger sidebar">
    <a class="pd-logo" href="/dashboard" aria-label="SMTC dashboard"><img src="/assets/smtc-footer-logo.png?v=1" alt="SMTC — San Miguel Transport Cooperative"></a>
    <nav class="pd-nav" aria-label="Passenger navigation">
        @foreach(['overview' => ['Overview', '/dashboard'], 'trips' => ['Find Trips', '/schedules'], 'bookings' => ['My Bookings', '/portal/bookings'], 'tracking' => ['Live Tracking', '/tracking'], 'advisories' => ['Advisories', '/advisories']] as $key => $entry)
            <a href="{{ $entry[1] }}" class="{{ $key === 'overview' ? 'is-active' : '' }}" @if($key === 'overview') aria-current="page" @endif>{!! icon($key) !!}<span>{{ $entry[0] }}</span></a>
        @endforeach
    </nav>
    <div class="pd-sidebar-bottom">
        <a href="mailto:sanmigueltransportcooperative@gmail.com">{!! icon('profile') !!}<span>Help &amp; support</span></a>
        <form action="/logout" method="post">@csrf<button type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M10 12h11m-5-5 5 5-5 5"/></svg><span>Sign out</span></button></form>
        <div class="pd-brand-art"><img src="/assets/smtc-bus-v1.png" alt="" decoding="async"><p>Moving people.<br>Connecting Leyte.</p></div>
    </div>
</aside>
<header class="pd-topbar">
    <span class="pd-topbar-title">Passenger dashboard</span>
    <div class="pd-topbar-actions">
        <button id="user-theme-toggle" class="theme-toggle" type="button" aria-label="Switch to dark mode" aria-pressed="false" title="Dark mode">
            <svg class="theme-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2m16 0h2M5 5l1.4 1.4M17.6 17.6 19 19M5 19l1.4-1.4M17.6 6.4 19 5"/></svg>
            <svg class="theme-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"/></svg>
        </button>
        <a class="pd-account" href="/portal/profile"><span class="pd-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><span class="pd-account-name">{{ auth()->user()->name }}</span><span aria-hidden="true">⌄</span></a>
    </div>
</header>
