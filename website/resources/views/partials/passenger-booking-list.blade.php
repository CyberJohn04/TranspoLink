@forelse($items as $b)
    <a class="pb-booking" href="/bookings/{{ $b->id }}" aria-label="View booking {{ $b->reference }}">
        <div class="pb-reference">
            <span class="pb-label">Booking Reference</span>
            <strong>{{ $b->reference }}</strong>
        </div>

        <div class="pb-journey">
            <div class="pb-route">
                <strong>{{ $b->origin }}</strong>
                <span class="pb-route-line" aria-hidden="true"><span></span>{!! icon('trips') !!}<span></span></span>
                <strong>{{ $b->destination }}</strong>
            </div>
            <div class="pb-meta">
                <span>{{ date('M j · g:i A', strtotime($b->scheduled_departure)) }}</span>
                <span aria-hidden="true">·</span>
                <span>{{ $b->passengers }} passenger(s)</span>
            </div>
        </div>

        <div class="pb-result">
            <strong class="pb-amount">₱{{ number_format($b->amount, 2) }}</strong>
            <span class="pb-status pb-status-{{ $b->status }}">{{ str_replace('_', ' ', $b->status) }}</span>
            <span class="pb-payment pb-payment-{{ $b->payment_status }}">Payment: {{ str_replace('_', ' ', $b->payment_status) }}</span>
        </div>
        <span class="pb-view" aria-hidden="true">View details →</span>
    </a>
@empty
    <div class="pb-empty">
        <strong>No bookings yet</strong>
        <p>Booking history will appear here.</p>
    </div>
@endforelse
