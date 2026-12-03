<form method="post" action="/admin/trips" class="form-grid">
    @csrf

    @if($trip)
        <input type="hidden" name="id" value="{{ $trip->id }}">
    @endif

    <label>
        Route
        <select name="bus_route_id" required>
            @foreach($routes as $r)
                <option
                    value="{{ $r->id }}"
                    @selected(($trip?->bus_route_id ?? old('bus_route_id')) == $r->id)
                >
                    {{ $r->origin }} → {{ $r->destination }}
                </option>
            @endforeach
        </select>
    </label>

    <label>
        Active bus
        <select name="vehicle_id" required>
            <option value="">Choose a bus</option>

            @foreach($vehicles->where('status', 'active') as $v)
                <option
                    value="{{ $v->id }}"
                    @selected(($trip?->vehicle_id ?? old('vehicle_id')) == $v->id)
                >
                    {{ $v->unit_number }} · {{ $v->capacity }} capacity
                </option>
            @endforeach
        </select>
    </label>

    <label>
        Assigned driver
        <select name="driver_id" required>
            <option value="">Choose a driver</option>

            @foreach($drivers->where('status', 'active') as $d)
                <option
                    value="{{ $d->id }}"
                    @selected(($trip?->driver_id ?? old('driver_id')) == $d->id)
                >
                    {{ $d->name }}
                </option>
            @endforeach
        </select>
    </label>

    <label>
        Scheduled departure
        <input
            type="datetime-local"
            name="scheduled_departure"
            required
            value="{{ $trip ? date('Y-m-d\TH:i', strtotime($trip->scheduled_departure)) : old('scheduled_departure') }}"
        >
    </label>

    <label>
        Expected arrival
        <input
            type="datetime-local"
            name="scheduled_arrival"
            required
            value="{{ $trip ? date('Y-m-d\TH:i', strtotime($trip->scheduled_arrival)) : old('scheduled_arrival') }}"
        >
    </label>

    <label>
        Regular fare (PHP)
        <input
            name="fare"
            type="number"
            min="0"
            max="99999"
            step="0.01"
            required
            value="{{ old('fare', $trip?->fare ?? 84) }}"
        >
    </label>

    <label>
        Online booking capacity
        <input
            name="booking_capacity"
            type="number"
            min="1"
            max="200"
            required
            value="{{ $trip?->booking_capacity ?? old('booking_capacity') }}"
        >
    </label>

    <label class="checkbox">
        <input
            type="checkbox"
            name="is_published"
            value="1"
            @checked($trip?->is_published ?? old('is_published'))
        >
        Publish for passengers
    </label>

    <button class="button">
        {{ $trip ? 'Save schedule' : 'Create trip' }}
    </button>
</form>