@php
    $publicAdvTypes = [
        'general' => 'General',
        'weather' => 'Weather',
        'cancellation' => 'Trip cancellation',
        'delay' => 'Delay',
        'route_change' => 'Route change',
    ];

    $publicAdvPriorities = [
        'normal' => 'Normal',
        'important' => 'Important',
        'urgent' => 'Urgent',
    ];

    /*
     * Fetch related records together to avoid a separate query per card.
     */
    $publicAdvItems = collect($items);

    $publicAdvRoutes = \Illuminate\Support\Facades\DB::table('bus_routes')
        ->whereIn(
            'id',
            $publicAdvItems->pluck('bus_route_id')->filter()->unique()
        )
        ->get()
        ->keyBy('id');

    $publicAdvTrips = \Illuminate\Support\Facades\DB::table('trips as t')
        ->leftJoin('vehicles as v', 'v.id', '=', 't.vehicle_id')
        ->whereIn(
            't.id',
            $publicAdvItems->pluck('trip_id')->filter()->unique()
        )
        ->get([
            't.id',
            't.scheduled_departure',
            'v.unit_number',
        ])
        ->keyBy('id');

    $publicAdvIcon = function ($name) {
        $paths = [
            'general' =>
                '<path d="m3 10 14-5v14L3 14z"/><path d="M7 15v5h3v-4M20 9v6"/>',

            'weather' =>
                '<path d="M7 15H6a4 4 0 1 1 .7-7.9A6 6 0 0 1 18 8a3.5 3.5 0 0 1 0 7h-1"/><path d="m8 18-1 3m6-3-1 3m6-3-1 3"/>',

            'cancellation' =>
                '<circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/>',

            'delay' =>
                '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',

            'route_change' =>
                '<path d="M4 6h12l-3-3m3 3-3 3M20 18H8l3-3m-3 3 3 3"/>',

            'calendar' =>
                '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 11h18"/>',

            'clock' =>
                '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',

            'pin' =>
                '<path d="M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        ];

        return '<svg viewBox="0 0 24 24" fill="none"'
            . ' stroke="currentColor" stroke-width="1.7"'
            . ' stroke-linecap="round" stroke-linejoin="round"'
            . ' aria-hidden="true">'
            . ($paths[$name] ?? $paths['general'])
            . '</svg>';
    };
@endphp

@once
<style>
.smtc-public-advisories {
    display: grid;
    gap: 16px;
    min-width: 0;
}

.smtc-public-advisories .smtc-advisory {
    --sa-color: #33649b;
    --sa-bg: #f3f7fc;
    box-sizing: border-box;
    padding: 22px;
    border: 1px solid var(--sa-color);
    border-radius: 12px;
    background: var(--sa-bg);
    color: #10213f;
    min-width: 0;
}

.smtc-public-advisories .smtc-advisory[data-priority="important"] {
    --sa-color: #d6770a;
    --sa-bg: #fff8eb;
}

.smtc-public-advisories .smtc-advisory[data-priority="urgent"] {
    --sa-color: #bc3939;
    --sa-bg: #fff3f3;
}

.smtc-public-advisories svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
    color: var(--sa-color);
}

.smtc-public-advisories .sa-header {
    display: flex;
    gap: 14px;
    align-items: flex-start;
}

.smtc-public-advisories .sa-main-icon svg {
    width: 39px;
    height: 39px;
}

.smtc-public-advisories .sa-heading {
    min-width: 0;
}

.smtc-public-advisories .sa-badges {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

.smtc-public-advisories .sa-badge {
    display: inline-flex;
    padding: 5px 8px;
    border-radius: 6px;
    background: #eaf1fb;
    color: #315c8d;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.4;
}

.smtc-public-advisories [data-priority="important"] .sa-priority {
    background: #fff0d6;
    color: #9a5700;
}

.smtc-public-advisories [data-priority="urgent"] .sa-priority {
    background: #fde4e4;
    color: #af3030;
}

.smtc-public-advisories .sa-heading h3 {
    margin: 0;
    font-size: 19px;
    line-height: 1.4;
    color: #10213f;
    overflow-wrap: anywhere;
}

.smtc-public-advisories .sa-message {
    margin: 18px 0;
    font-size: 14px;
    line-height: 1.7;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    color: #27364b;
}

.smtc-public-advisories .sa-route {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 16px 0;
    border-top: 1px solid #d9dfe6;
    border-bottom: 1px solid #d9dfe6;
    font-size: 13px;
    line-height: 1.6;
}

.smtc-public-advisories .sa-route small {
    display: block;
    color: #64748b;
    margin-top: 3px;
}

.smtc-public-advisories .sa-period {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    padding-top: 17px;
}

.smtc-public-advisories .sa-period > div {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    font-size: 12px;
    line-height: 1.6;
}

.smtc-public-advisories .sa-period small {
    display: block;
    color: #64748b;
}

.smtc-public-advisories .sa-footer {
    margin-top: 17px;
    padding-top: 12px;
    border-top: 1px solid #d9dfe6;
    color: #64748b;
    font-size: 11px;
    line-height: 1.6;
}

.smtc-public-advisories .sa-archive {
    margin-top: 12px;
}

.smtc-public-advisories .sa-archive button {
    border: 1px solid #cad3df;
    border-radius: 7px;
    padding: 8px 12px;
    background: #fff;
    color: #10213f;
    font: inherit;
    cursor: pointer;
}

.smtc-public-advisories .sa-empty {
    padding: 28px 18px;
    text-align: center;
    color: #64748b;
}

.smtc-public-advisories .sa-empty strong {
    color: #10213f;
}

@media (max-width: 600px) {
    .smtc-public-advisories .smtc-advisory {
        padding: 18px;
    }

    .smtc-public-advisories .sa-period {
        grid-template-columns: minmax(0, 1fr);
    }

    .smtc-public-advisories .sa-heading h3 {
        font-size: 17px;
    }
}
/* Shared advisory cards: Overview, driver and public pages. */
html:root[data-user-theme="dark"]
.smtc-public-advisories .smtc-advisory {
    --sa-color: #8bb9f1;
    --sa-bg: #17283f;

    background: var(--sa-bg);
    border-color: var(--sa-color);
    color: #edf3ff;
}

html:root[data-user-theme="dark"]
.smtc-public-advisories .smtc-advisory[data-priority="important"] {
    --sa-color: #efbb70;
    --sa-bg: #352b1f;
}

html:root[data-user-theme="dark"]
.smtc-public-advisories .smtc-advisory[data-priority="urgent"] {
    --sa-color: #f29b9b;
    --sa-bg: #38232d;
}

/* Main text */
html:root[data-user-theme="dark"]
.smtc-public-advisories .sa-heading h3 {
    color: #edf3ff;
}

html:root[data-user-theme="dark"]
.smtc-public-advisories :is(.sa-message, .sa-route, .sa-period) {
    color: #e2eaf7;
}

/* Supporting text */
html:root[data-user-theme="dark"]
.smtc-public-advisories :is(
    .sa-route small,
    .sa-period small,
    .sa-footer,
    .sa-empty
) {
    color: #b5c3d8;
}

html:root[data-user-theme="dark"]
.smtc-public-advisories .sa-empty strong {
    color: #edf3ff;
}

/* Dividers */
html:root[data-user-theme="dark"]
.smtc-public-advisories :is(.sa-route, .sa-footer) {
    border-color: #ffffff26;
}

/* Badges */
html:root[data-user-theme="dark"]
.smtc-public-advisories .sa-badge {
    background: #263e5d;
    color: #c1ddff;
}

html:root[data-user-theme="dark"]
.smtc-public-advisories [data-priority="important"] .sa-priority {
    background: #594021;
    color: #ffdaa0;
}

html:root[data-user-theme="dark"]
.smtc-public-advisories [data-priority="urgent"] .sa-priority {
    background: #5a303b;
    color: #ffc3c3;
}

/* Archive button */
html:root[data-user-theme="dark"]
.smtc-public-advisories .sa-archive button {
    background: #22334d;
    border-color: #526580;
    color: #edf3ff;
}
</style>
@endonce

<div class="smtc-public-advisories">
    @forelse($publicAdvItems as $a)
        @php
            $type = $a->advisory_type ?? 'general';
            $priority = $a->priority ?? 'normal';

            $route = $publicAdvRoutes->get($a->bus_route_id ?? null);
            $trip = $publicAdvTrips->get($a->trip_id ?? null);

            $effective = $a->starts_at ?? $a->created_at;

            $dateLabel = fn ($value) => $value
                ? \Carbon\Carbon::parse($value)->format('M j, Y | g:i A')
                : null;
        @endphp

        <article class="smtc-advisory"
                 data-priority="{{ $priority }}">
            <header class="sa-header">
                <span class="sa-main-icon">
                    {!! $publicAdvIcon($type) !!}
                </span>

                <div class="sa-heading">
                    <div class="sa-badges">
                        <span class="sa-badge">
                            {{ $publicAdvTypes[$type] ?? 'General' }}
                        </span>

                        <span class="sa-badge sa-priority">
                            {{ $publicAdvPriorities[$priority] ?? 'Normal' }}
                        </span>
                    </div>

                    <h3>{{ $a->title }}</h3>
                </div>
            </header>

            <p class="sa-message">{{ $a->body }}</p>

            <div class="sa-route">
                {!! $publicAdvIcon('pin') !!}

                <div>
                    @if($route)
                        {{ $route->origin }} ¡ú {{ $route->destination }}
                    @else
                        All routes
                    @endif

                    <small>
                        @if($trip)
                            {{ $dateLabel($trip->scheduled_departure) }}
                            ¡¤ Bus {{ $trip->unit_number ?? '¡ª' }}
                        @else
                            All trips
                        @endif
                    </small>
                </div>
            </div>

            <div class="sa-period">
                <div>
                    {!! $publicAdvIcon('calendar') !!}

                    <div>
                        <small>Effective from</small>
                        {{ $dateLabel($effective) }}
                    </div>
                </div>

                <div>
                    {!! $publicAdvIcon('clock') !!}

                    <div>
                        <small>Expires</small>
                        {{ $dateLabel($a->ends_at ?? null) ?? 'Until archived' }}
                    </div>
                </div>
            </div>

            <footer class="sa-footer">
                San Miguel Transport Cooperative
&middot; Philippine time (PHT)
            </footer>

            @if(($role ?? 'guest') === 'admin')
                <form method="post"
                      class="sa-archive"
                      action="/admin/advisories/{{ $a->id }}/hide">
                    @csrf

                    <button type="submit">
                        Archive advisory
                    </button>
                </form>
            @endif
        </article>
    @empty
        <div class="sa-empty">
            <strong>No service advisories</strong>
            <p>Check here for SMTC updates before your trip.</p>
        </div>
    @endforelse
</div>