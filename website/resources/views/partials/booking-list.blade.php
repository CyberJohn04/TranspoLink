@forelse($items as $b)
    <a class="booking-card" href="/bookings/{{ $b->id }}">
        <div class="row">
            <strong>{{ $b->reference }}</strong>

            <span class="badge {{ $b->status }}">
                {{ str_replace('_', ' ', $b->status) }}
            </span>
        </div>

        <p>{{ $b->origin }} → {{ $b->destination }}</p>

        <div class="row muted">
            <span>
                {{ date('M j · g:i A', strtotime($b->scheduled_departure)) }}
                · {{ $b->passengers }} passenger(s)
            </span>

            <strong>₱{{ number_format($b->amount, 2) }}</strong>
        </div>

        <small class="payment-status payment-{{ $b->payment_status }}">
            @if($role === 'admin')
                {{ $b->passenger_name ?: $b->account_name }} ·
            @endif

            Payment: {{ str_replace('_', ' ', $b->payment_status) }}
        </small>
    </a>
@empty
    <div class="empty">
        {!! icon('bookings') !!}

        <strong>No bookings yet</strong>

        <p>
            {{ $role === 'guest'
                ? 'Sign in to see your bookings.'
                : 'Booking history will appear here.' }}
        </p>
    </div>
@endforelse