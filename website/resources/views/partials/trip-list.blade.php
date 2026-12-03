@forelse($items as $t)
    <article class="trip-card">
        <div class="trip-top">
            <div>
                <strong class="departure">
                    {{ date('g:i A', strtotime($t->scheduled_departure)) }}
                </strong>
                <small>
                    {{ date('D, M j, Y', strtotime($t->scheduled_departure)) }}
                </small>
            </div>

            <div class="trip-route">
                <strong>{{ $t->origin }}</strong>
                <span class="route-connector" aria-hidden="true"></span>
                <strong>{{ $t->destination }}</strong>
            </div>

            <div class="fare">
                <small>Regular fare</small>
                <strong>₱{{ number_format($t->fare, 2) }}</strong>
            </div>
        </div>

        <div class="trip-bottom">
            <span>
                {!! icon('fleet') !!}
                {{ $t->unit_number ?? 'Unassigned bus' }}
            </span>
            <span>{{ $t->available }} slots available</span>
            <span class="badge {{ $t->status }}">{{ $t->status }}</span>
        </div>

        @if($role === 'admin')
            <div class="trip-bottom">
                <span>Driver: {{ $t->driver_name ?? 'Unassigned' }}</span>
                <span>
                    {{ $t->is_published ? 'Published' : 'Draft' }}
                    · Capacity {{ $t->booking_capacity }}
                </span>
            </div>

            @if($t->status === 'scheduled')
                <details>
                    <summary>Edit schedule</summary>
                    @include('partials.trip-form', ['trip' => $t])
                </details>

                <form action="/admin/trips/{{ $t->id }}/cancel"
                      method="post"
                      data-confirm="Cancel this trip and all active bookings?">
                    @csrf
                    <button class="button outline danger-text small">
                        Cancel trip
                    </button>
                </form>
            @endif

        @elseif($role === 'driver')
            <p class="muted">
                {{ $t->driver_name }} · Booking capacity
                {{ $t->booking_capacity }}
            </p>

            @if(in_array($t->status, ['scheduled', 'active']))
                <form method="post"
                      action="/driver/trips/{{ $t->id }}/action"
                      data-trip-action="{{ $t->status === 'active' ? 'end' : 'start' }}"
                      data-trip-id="{{ $t->id }}"
                      data-confirm="{{ $t->status === 'active' ? 'End trip and stop GPS sharing?' : 'Start this assigned trip?' }}">
                    @csrf

                    <input type="hidden"
                           name="action"
                           value="{{ $t->status === 'active' ? 'end' : 'start' }}">

                    <button class="button full {{ $t->status === 'active' ? 'orange' : '' }}">
                        {{ $t->status === 'active' ? '■ End Trip' : '▶ Start Trip' }}
                    </button>
                </form>
            @endif

        @elseif($t->status === 'scheduled')
            @php
                $closed = strtotime($t->scheduled_departure) <=
                    now()->addMinutes(
                        config('transpolink.cutoff_minutes')
                    )->timestamp;
            @endphp

            @if($closed)
                <span class="badge">Booking closed</span>
            @elseif($t->available < 1)
                <span class="badge">Fully booked</span>
            @else
                @auth
                    <a class="button small"
                       href="/trips/{{ $t->id }}/checkout">
                        View trip details →
                    </a>
                @else
                    <a class="button small" href="/login">
                        Sign in to book
                    </a>
                @endauth
            @endif
        @endif
    </article>
@empty
    <div class="empty">
        {!! icon('trips') !!}

        <strong>No trips to display</strong>

        <p>
            {{ $role === 'admin'
                ? 'Add a bus, create a driver account, then publish your first schedule.'
                : ($role === 'driver'
                    ? 'Your assigned trips will appear here.'
                    : 'Check another date or come back when SMTC publishes a schedule.') }}
        </p>
    </div>
@endforelse