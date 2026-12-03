@php
    $pdNow = now();
    $pdCutoff = $pdNow->copy()->addMinutes((int) config('transpolink.cutoff_minutes', 0));
    $pdFuture = $trips->filter(fn($t) => $t->status === 'scheduled'
        && (!isset($t->is_published) || $t->is_published)
        && \Carbon\Carbon::parse($t->scheduled_departure)->gt($pdCutoff))
        ->sortBy('scheduled_departure');
    $pdRoute = $routes->firstWhere('id', (int) request('pd_route')) ?? $routes->first();
    $pdRequestedDate = (string) request('pd_date', '');
    $pdDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $pdRequestedDate)
        && strtotime($pdRequestedDate) !== false
        && date('Y-m-d', strtotime($pdRequestedDate)) === $pdRequestedDate
        && $pdRequestedDate >= $pdNow->toDateString()
            ? $pdRequestedDate : $pdNow->toDateString();
    $pdDepartures = $pdFuture->filter(fn($t) => (!$pdRoute || (int) $t->bus_route_id === (int) $pdRoute->id)
        && \Carbon\Carbon::parse($t->scheduled_departure)->toDateString() === $pdDate);
    $pdUpcomingBooking = $bookings->filter(fn($b) => in_array($b->status, ['pending', 'confirmed'], true)
        && !in_array($b->trip_status ?? '', ['cancelled', 'completed'], true)
        && \Carbon\Carbon::parse($b->scheduled_departure)->gte($pdNow))
        ->sortBy('scheduled_departure')->first();
    $pdScheduleUrl = '/schedules?' . http_build_query(['route' => $pdRoute->id ?? '', 'date' => $pdDate]);
    $pdFirstName = explode(' ', trim(auth()->user()->name))[0];
    $pdGreeting = $pdNow->hour < 12 ? 'morning' : ($pdNow->hour < 18 ? 'afternoon' : 'evening');
@endphp
<div id="pd-dashboard">
    <div class="pd-welcome"><div><h1>Good {{ $pdGreeting }}, {{ $pdFirstName }}</h1><p>Your next journey, all in one place.</p></div><time datetime="{{ $pdNow->toDateString() }}">{{ $pdNow->format('D, M j, Y') }}</time></div>
    <section class="pd-panel pd-search-panel" aria-labelledby="pd-search-title">
        <h2 id="pd-search-title">{!! icon('trips') !!} Where are you heading?</h2>
        <form class="pd-search" action="/schedules" method="get">
            <label class="pd-field"><span>Route</span><select name="route" required aria-label="Route">@foreach($routes as $r)<option value="{{ $r->id }}" @selected($pdRoute && (int) $r->id === (int) $pdRoute->id)>{{ $r->origin }} → {{ $r->destination }}</option>@endforeach</select></label>
            <label class="pd-field"><span>Departure</span><input type="date" name="date" value="{{ $pdDate }}" min="{{ $pdNow->toDateString() }}" required></label>
            <button class="pd-button" type="submit" @disabled($routes->isEmpty())>Find trips <span aria-hidden="true">→</span></button>
        </form>
    </section>
    <div class="pd-bento">
        <div class="pd-left-column">
            <section class="pd-booking" aria-labelledby="pd-booking-title">
                <div class="pd-booking-copy"><span class="pd-eyebrow">YOUR BOOKINGS</span>
                @if($pdUpcomingBooking)
                    <h2 id="pd-booking-title">Your next journey</h2>
                    <p>{{ $pdUpcomingBooking->origin }} → {{ $pdUpcomingBooking->destination }}</p>
                    <p class="pd-booking-meta">{{ \Carbon\Carbon::parse($pdUpcomingBooking->scheduled_departure)->format('D, M j · g:i A') }} <span class="pd-badge">{{ ucfirst($pdUpcomingBooking->status) }}</span></p>
                    <a class="pd-button" href="/bookings/{{ $pdUpcomingBooking->id }}">View booking <span aria-hidden="true">→</span></a>
                @else
                    <h2 id="pd-booking-title">No upcoming bookings</h2><p>Find a departure to plan your next trip.</p><a class="pd-button" href="{{ $pdScheduleUrl }}">Book a trip <span aria-hidden="true">→</span></a>
                @endif
                </div>
                <div class="pd-route-art" aria-hidden="true"><svg viewBox="0 0 260 100"><path d="M20 75C80 75 130 0 230 30"/><circle cx="20" cy="75" r="7"/><circle cx="230" cy="30" r="7"/></svg><div><span>San Miguel</span><span>Robinsons<br>Marasbaras</span></div></div>
            </section>
            <section class="pd-panel pd-departures" aria-labelledby="pd-departures-title">
                <div class="pd-section-head"><h2 id="pd-departures-title">{!! icon('trips') !!} Available departures</h2><a href="{{ $pdScheduleUrl }}">View schedules →</a></div>
                <p class="pd-muted">Select a trip to continue your booking.</p>
                <form class="pd-filters" action="/dashboard" method="get"><label><span class="pd-sr-only">Filter route</span><select name="pd_route">@foreach($routes as $r)<option value="{{ $r->id }}" @selected($pdRoute && (int) $r->id === (int) $pdRoute->id)>{{ $r->origin }} → {{ $r->destination }}</option>@endforeach</select></label><label><span class="pd-sr-only">Filter departure date</span><input type="date" name="pd_date" value="{{ $pdDate }}" min="{{ $pdNow->toDateString() }}" required></label><button type="submit">Apply</button></form>
                <div class="pd-trip-list">
                @forelse($pdDepartures->take(3) as $t)
                    <article class="pd-trip"><div class="pd-trip-time"><strong>{{ \Carbon\Carbon::parse($t->scheduled_departure)->format('g:i A') }}</strong><small>{{ \Carbon\Carbon::parse($t->scheduled_departure)->format('D, M j') }}</small></div><div class="pd-trip-route"><span>{{ $t->origin }}</span><span>{{ $t->destination }}</span></div><div class="pd-fare"><small>Regular</small><strong>₱{{ number_format($t->fare, 2) }}</strong></div><div class="pd-capacity {{ $t->available < 1 ? 'is-full' : '' }}">{{ $t->available }} slots<br>available</div>@if($t->available > 0)<a class="pd-button pd-button-small" href="/trips/{{ $t->id }}/checkout">Select trip <span aria-hidden="true">→</span></a>@else<span class="pd-badge">Fully booked</span>@endif</article>
                @empty
                    <div class="pd-empty">{!! icon('trips') !!}<strong>No departures available for this date</strong><p>Choose another date or view the full schedule.</p><a href="{{ $pdScheduleUrl }}">Browse schedules →</a></div>
                @endforelse
                </div>
            </section>
        </div>
        <div class="pd-right-column">
            <section class="pd-panel pd-map-panel" aria-labelledby="pd-map-title"><div class="pd-section-head"><h2 id="pd-map-title">{!! icon('tracking') !!} Live bus map</h2><a href="/tracking">Open Live Tracking →</a></div><div class="live-map" aria-label="Reported active bus locations"></div><div class="map-status" role="status" aria-live="polite">Loading reported bus locations…</div></section>
            <section class="pd-panel pd-advisories" aria-labelledby="pd-advisory-title"><div class="pd-section-head"><h2 id="pd-advisory-title">{!! icon('advisories') !!} Service advisories</h2><a href="/advisories">View all →</a></div>@forelse($advisories->take(2) as $a)<article class="pd-advisory"><span class="pd-advisory-icon" aria-hidden="true">!</span><div><h3>{{ $a->title }}</h3><p>{{ \Illuminate\Support\Str::limit($a->body, 150) }}</p><a href="/advisories">Read advisory →</a></div></article>@empty<div class="pd-advisory"><span class="pd-advisory-icon" aria-hidden="true">i</span><div><h3>No current advisories</h3><p>Check for service updates before travelling.</p></div></div>@endforelse</section>
        </div>
    </div>
    <section class="pd-panel pd-help-strip" aria-label="Route and passenger assistance"><div>{!! icon('tracking') !!}<strong>San Miguel ↔ Robinsons Marasbaras</strong></div><p>Check each departure<br><strong>for its current fare</strong></p><a href="tel:+639756764341">Need help?<strong>Contact SMTC →</strong></a></section>
    <footer class="pd-footer"><span>All times are Philippine time (PHT).</span><span>© {{ $pdNow->year }} SMTC · TranspoLink</span></footer>
</div>
