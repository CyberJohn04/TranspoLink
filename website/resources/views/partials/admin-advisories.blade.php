@php
    $advTypes = [
        'general' => 'General',
        'weather' => 'Weather',
        'cancellation' => 'Trip cancellation',
        'delay' => 'Delay',
        'route_change' => 'Route change',
    ];

    $advPriorities = [
        'normal' => 'Normal',
        'important' => 'Important',
        'urgent' => 'Urgent',
    ];

    $advRoutes = \Illuminate\Support\Facades\DB::table('bus_routes')
        ->orderBy('origin')
        ->get();

    /*
     * Include upcoming trips and active trips.
     * Also retain any older trips already linked to an advisory.
     */
    $linkedTripIds = $advisories
        ->pluck('trip_id')
        ->filter()
        ->unique()
        ->values()
        ->all();

    $advTrips = \Illuminate\Support\Facades\DB::table('trips as t')
        ->leftJoin('vehicles as v', 'v.id', '=', 't.vehicle_id')
        ->where(function ($query) use ($linkedTripIds) {
            $query
                ->where('t.scheduled_departure', '>=', now()->startOfDay())
                ->orWhere('t.status', 'active');

            if ($linkedTripIds) {
                $query->orWhereIn('t.id', $linkedTripIds);
            }
        })
        ->orderBy('t.scheduled_departure')
        ->get([
            't.id',
            't.bus_route_id',
            't.scheduled_departure',
            'v.unit_number',
        ]);

    $advIcon = function ($name) {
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

            'edit' =>
                '<path d="m15 5 4 4M4 20l4-1L20 7a2.8 2.8 0 0 0-4-4L4 15z"/>',

            'eye' =>
                '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',

            'archive' =>
                '<path d="M4 8v12h16V8M3 3h18v5H3zM9 12h6"/>',

            'search' =>
                '<circle cx="10" cy="10" r="6"/><path d="m15 15 6 6"/>',

            'info' =>
                '<circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-10v.1"/>',
        ];

        return '<svg viewBox="0 0 24 24" fill="none"'
            . ' stroke="currentColor" stroke-width="1.7"'
            . ' stroke-linecap="round" stroke-linejoin="round"'
            . ' aria-hidden="true">'
            . ($paths[$name] ?? $paths['general'])
            . '</svg>';
    };

    $advStatus = function ($item) {
        if ($item->is_draft) {
            return 'drafts';
        }

        if (
            !$item->is_active ||
            ($item->ends_at && \Carbon\Carbon::parse($item->ends_at)->lte(now()))
        ) {
            return 'archived';
        }

        if (
            $item->starts_at &&
            \Carbon\Carbon::parse($item->starts_at)->gt(now())
        ) {
            return 'scheduled';
        }

        return 'active';
    };

    $advStatusLabels = [
        'active' => 'Active',
        'scheduled' => 'Scheduled',
        'drafts' => 'Drafts',
        'archived' => 'Archived',
    ];

    $advDateInput = fn ($value) => $value
        ? \Carbon\Carbon::parse($value)->format('Y-m-d\TH:i')
        : '';

    $advDateLabel = fn ($value) => $value
        ? \Carbon\Carbon::parse($value)->format('M j, Y · g:i A')
        : null;
@endphp

<style>
/* Scoped exclusively to this Advisory workspace. */
#smtc-advisories {
    --adv-navy: #10213f;
    --adv-muted: #64748b;
    --adv-border: #dfe5ee;
    --adv-orange: #ed7106;
    color: var(--adv-navy);
    padding-bottom: 24px;
    min-width: 0;
}

#smtc-advisories,
#smtc-advisories * {
    box-sizing: border-box;
}

#smtc-advisories [hidden] {
    display: none !important;
}

#smtc-advisories svg {
    width: 19px;
    height: 19px;
    flex-shrink: 0;
    vertical-align: middle;
}

#smtc-advisories .adv-heading {
    margin: 2px 0 24px;
}

#smtc-advisories .adv-heading h1 {
    font-size: clamp(26px, 2.4vw, 34px);
    line-height: 1.2;
    margin: 0 0 8px;
    color: var(--adv-navy);
}

#smtc-advisories .adv-heading p {
    margin: 0;
    color: var(--adv-muted);
    line-height: 1.5;
}

#smtc-advisories .adv-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr);
    gap: 18px;
    align-items: stretch;
}

#smtc-advisories .adv-panel {
    background: #fff;
    border: 1px solid var(--adv-border);
    border-radius: 12px;
    padding: 20px;
    min-width: 0;
    box-shadow: 0 3px 15px #172b4805;
}

#smtc-advisories h2 {
    font-size: 19px;
    line-height: 1.35;
    margin: 0;
    color: var(--adv-navy);
}

#smtc-advisories .adv-panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
}

#smtc-advisories .adv-fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

#smtc-advisories .adv-full {
    grid-column: 1 / -1;
}

#smtc-advisories label {
    display: flex;
    flex-direction: column;
    gap: 7px;
    font-size: 13px;
    font-weight: 500;
    margin: 0;
    min-width: 0;
}

#smtc-advisories input,
#smtc-advisories select,
#smtc-advisories textarea {
    width: 100%;
    min-width: 0;
    margin: 0;
    padding: 10px 11px;
    background: #fff;
    color: var(--adv-navy);
    border: 1px solid #d5deea;
    border-radius: 7px;
    box-shadow: none;
    font: inherit;
    font-size: 13px;
    line-height: 1.5;
}

#smtc-advisories textarea {
    resize: vertical;
    min-height: 100px;
}

#smtc-advisories input:focus,
#smtc-advisories select:focus,
#smtc-advisories textarea:focus {
    outline: 2px solid #f8b477;
    outline-offset: 2px;
}

#smtc-advisories .adv-note {
    display: flex;
    align-items: flex-start;
    gap: 7px;
    margin: 14px 0 0;
    font-size: 12px;
    color: var(--adv-muted);
    line-height: 1.6;
}

#smtc-advisories .adv-form-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 18px;
}

#smtc-advisories button {
    font-family: inherit;
    cursor: pointer;
}

#smtc-advisories .adv-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    border: 1px solid #c9d3e1;
    background: #fff;
    color: var(--adv-navy);
    padding: 10px 15px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    min-height: 42px;
}

#smtc-advisories .adv-primary {
    background: var(--adv-orange);
    border-color: var(--adv-orange);
    color: #fff;
}

#smtc-advisories .adv-btn:hover {
    filter: brightness(.97);
}

#smtc-advisories .adv-btn:disabled {
    opacity: .65;
    cursor: wait;
}

#smtc-advisories .adv-public-label {
    background: #edf5ff;
    color: #25568a;
    border-radius: 6px;
    padding: 5px 9px;
    font-size: 11px;
}

#smtc-advisories .adv-preview {
    --preview-color: #33649b;
    --preview-background: #f3f7fc;
    background: var(--preview-background);
    border: 1px solid var(--preview-color);
    border-radius: 10px;
    padding: 20px;
}

#smtc-advisories .adv-preview[data-priority="important"] {
    --preview-color: #d6770a;
    --preview-background: #fff8eb;
}

#smtc-advisories .adv-preview[data-priority="urgent"] {
    --preview-color: #bc3939;
    --preview-background: #fff3f3;
}

#smtc-advisories .adv-preview-top {
    display: flex;
    align-items: flex-start;
    gap: 13px;
}

#smtc-advisories .adv-preview-icon {
    color: var(--preview-color);
}

#smtc-advisories .adv-preview-icon svg {
    width: 39px;
    height: 39px;
}

#smtc-advisories .adv-badges {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

#smtc-advisories .adv-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border-radius: 6px;
    padding: 5px 8px;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.3;
}

#smtc-advisories .adv-type {
    background: #edf3fb;
    color: #315c8d;
}

#smtc-advisories .adv-priority {
    background: #fff0db;
    color: #a15b00;
}

#smtc-advisories .adv-preview h3 {
    font-size: 19px;
    line-height: 1.4;
    margin: 0;
    overflow-wrap: anywhere;
}

#smtc-advisories .adv-message {
    font-size: 14px;
    line-height: 1.7;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    margin: 18px 0;
}

#smtc-advisories .adv-preview-route {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    border-top: 1px solid #d9dfe6;
    border-bottom: 1px solid #d9dfe6;
    padding: 16px 0;
    font-size: 13px;
    line-height: 1.6;
}

#smtc-advisories .adv-preview-route svg,
#smtc-advisories .adv-period svg {
    color: var(--preview-color);
}

#smtc-advisories .adv-period {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    padding-top: 17px;
}

#smtc-advisories .adv-period > div {
    display: flex;
    gap: 9px;
    align-items: flex-start;
    font-size: 12px;
    line-height: 1.6;
}

#smtc-advisories .adv-period small {
    display: block;
    color: var(--adv-muted);
}

#smtc-advisories .adv-manage {
    margin-top: 18px;
}

#smtc-advisories .adv-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    margin: 18px 0 0;
}

#smtc-advisories .adv-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

#smtc-advisories .adv-tab {
    padding: 12px 11px;
    background: transparent;
    border: 0;
    border-bottom: 3px solid transparent;
    color: var(--adv-muted);
    font-size: 13px;
}

#smtc-advisories .adv-tab[aria-selected="true"] {
    color: #c95c00;
    border-bottom-color: var(--adv-orange);
    font-weight: 700;
}

#smtc-advisories .adv-tab span {
    display: inline-block;
    margin-left: 4px;
    padding: 2px 6px;
    border-radius: 12px;
    background: #edf0f5;
    font-size: 11px;
}

#smtc-advisories .adv-filters {
    display: flex;
    gap: 9px;
    flex-wrap: wrap;
}

#smtc-advisories .adv-filters input {
    width: 230px;
}

#smtc-advisories .adv-filters select {
    width: 145px;
}

#smtc-advisories .adv-table-wrap {
    overflow-x: auto;
}

#smtc-advisories .adv-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 830px;
    margin-top: 8px;
    font-size: 12px;
}

#smtc-advisories .adv-table th,
#smtc-advisories .adv-table td {
    padding: 16px 9px;
    text-align: left;
    border-bottom: 1px solid var(--adv-border);
    vertical-align: top;
    background: transparent;
    white-space: normal;
}

#smtc-advisories .adv-table th {
    color: var(--adv-muted);
    font-weight: 500;
    font-size: 11px;
}

#smtc-advisories .adv-table th:first-child {
    width: 31%;
}

#smtc-advisories .adv-table td p {
    margin: 5px 0 0;
    color: var(--adv-muted);
    line-height: 1.6;
    font-size: 12px;
}

#smtc-advisories .adv-row-title {
    display: flex;
    gap: 10px;
    align-items: flex-start;
}

#smtc-advisories .adv-row-icon {
    padding: 9px;
    background: #f0f5fc;
    border-radius: 8px;
    color: #315c8d;
}

#smtc-advisories .adv-status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    background: #edf0f5;
    color: #58677e;
}

#smtc-advisories .adv-status.active {
    background: #dff6e9;
    color: #146c43;
}

#smtc-advisories .adv-status.scheduled {
    background: #e6efff;
    color: #2858a0;
}

#smtc-advisories .adv-row-actions {
    display: flex;
    gap: 11px;
    flex-wrap: wrap;
}

#smtc-advisories .adv-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    border: 0;
    padding: 2px 0;
    background: transparent;
    color: #2865a1;
    font-size: 12px;
}

#smtc-advisories .adv-link svg {
    width: 15px;
    height: 15px;
}

#smtc-advisories .adv-row-actions form {
    margin: 0;
}

#smtc-advisories .adv-empty {
    text-align: center;
    padding: 35px 15px;
    color: var(--adv-muted);
}

#smtc-advisories .adv-errors {
    border: 1px solid #edb8b8;
    background: #fff2f2;
    color: #9e2929;
    padding: 15px 20px;
    border-radius: 9px;
    margin-bottom: 18px;
}

@media (max-width: 1180px) {
    #smtc-advisories .adv-layout {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 600px) {
    #smtc-advisories .adv-panel {
        padding: 16px;
    }

    #smtc-advisories .adv-fields,
    #smtc-advisories .adv-period {
        grid-template-columns: minmax(0, 1fr);
    }

    #smtc-advisories .adv-filters,
    #smtc-advisories .adv-filters input,
    #smtc-advisories .adv-filters select {
        width: 100%;
    }
}
/* Keep both sections organized without stretching the preview. */
#smtc-advisories .adv-layout {
    align-items: start;
}

#smtc-advisories #adv-preview-panel {
    align-self: start;
}

/* Priority colors: consistent in preview and management list. */
#smtc-advisories .adv-priority {
    background: #eaf1fb;
    color: #315c8d;
}

#smtc-advisories .adv-preview[data-priority="important"] .adv-priority {
    background: #fff0d6;
    color: #9a5700;
}

#smtc-advisories .adv-preview[data-priority="urgent"] .adv-priority {
    background: #fde4e4;
    color: #af3030;
}

#smtc-advisories .adv-table tr[data-priority="normal"] .adv-list-priority {
    color: #315c8d;
    background: #eaf1fb;
}

#smtc-advisories .adv-table tr[data-priority="important"] .adv-list-priority {
    color: #9a5700;
    background: #fff0d6;
}

#smtc-advisories .adv-table tr[data-priority="urgent"] .adv-list-priority {
    color: #af3030;
    background: #fde4e4;
}

#smtc-advisories .adv-list-priority {
    display: inline-flex;
    margin-top: 7px;
    padding: 5px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
}

#smtc-advisories .adv-status.expired {
    background: #f1edf7;
    color: #71558a;
}

#smtc-advisories .adv-table strong {
    line-height: 1.5;
}

#smtc-advisories .adv-row-actions {
    row-gap: 12px;
}

#smtc-advisories .adv-link {
    min-height: 30px;
}

#smtc-advisories .adv-btn:focus-visible,
#smtc-advisories .adv-link:focus-visible,
#smtc-advisories .adv-tab:focus-visible {
    outline: 2px solid #ed7106;
    outline-offset: 3px;
}

/* Keep the preview accessible while scrolling on wide screens. */
@media (min-width: 1181px) {
    #smtc-advisories #adv-preview-panel {
        position: sticky;
        top: 20px;
    }
}
</style>

<div id="smtc-advisories">
    <header class="adv-heading">
        <h1>Service Advisories</h1>
        <p>Publish service updates and keep passengers informed.</p>
    </header>

    @if($errors->any())
        <div class="adv-errors" role="alert">
            <strong>Please check the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="adv-layout">
        <section class="adv-panel">
            <div class="adv-panel-head">
                <h2 id="adv-form-heading">Create advisory</h2>

                <button type="button"
                        class="adv-link"
                        id="adv-new"
                        hidden>
                    Cancel editing
                </button>
            </div>

            <form method="post"
                  action="/admin/advisories"
                  id="adv-form">
                @csrf

                <input type="hidden"
                       name="advisory_id"
                       value="{{ old('advisory_id') }}">

                <div class="adv-fields">
                    <label>
                        Advisory type

                        <select name="advisory_type" required>
                            @foreach($advTypes as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('advisory_type', 'general') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        Priority

                        <select name="priority" required>
                            @foreach($advPriorities as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('priority', 'normal') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label class="adv-full">
                        Title

                        <input name="title"
                               required
                               maxlength="150"
                               placeholder="Enter an advisory title"
                               value="{{ old('title') }}">
                    </label>

                    <label class="adv-full">
                        Message

                        <textarea name="body"
                                  required
                                  rows="4"
                                  maxlength="2000"
                                  placeholder="Explain the update and what passengers should do.">{{ old('body') }}</textarea>
                    </label>

                    <label>
                        Affected route

                        <select name="bus_route_id">
                            <option value="">All routes</option>

                            @foreach($advRoutes as $route)
                                <option value="{{ $route->id }}"
                                    @selected((string) old('bus_route_id') === (string) $route->id)>
                                    {{ $route->origin }} → {{ $route->destination }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        Affected trip

                        <select name="trip_id">
                            <option value="">All trips on selected route</option>

                            @foreach($advTrips as $trip)
                                <option value="{{ $trip->id }}"
                                        data-route="{{ $trip->bus_route_id }}"
                                    @selected((string) old('trip_id') === (string) $trip->id)>
                                    {{ \Carbon\Carbon::parse($trip->scheduled_departure)->format('M j · g:i A') }}
                                    · Bus {{ $trip->unit_number ?? '—' }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        Effective from

                        <input type="datetime-local"
                               name="starts_at"
                               value="{{ old('starts_at') }}">
                    </label>

                    <label>
                        Expires

                        <input type="datetime-local"
                               name="ends_at"
                               value="{{ old('ends_at') }}">
                    </label>
                </div>

                <p class="adv-note">
                    {!! $advIcon('info') !!}
                    <span>
                        Philippine time (PHT). Leave the effective time blank
                        to publish immediately.
                    </span>
                </p>

                <p class="adv-note">
                    {!! $advIcon('info') !!}
                    <span>
                        A cancellation advisory announces a change.
                        Cancel the actual trip separately in Trips &amp; Schedules.
                    </span>
                </p>

                <div class="adv-form-footer">
                    <button type="submit"
                            class="adv-btn"
                            name="intent"
                            value="draft">
                        Save draft
                    </button>

                    <button type="submit"
                            class="adv-btn adv-primary"
                            name="intent"
                            value="publish"
                            id="adv-publish">
                        Publish advisory
                    </button>
                </div>
            </form>
        </section>

        <section class="adv-panel" id="adv-preview-panel">
            <div class="adv-panel-head">
                <h2>Passenger preview</h2>
                <span class="adv-public-label">Public view</span>
            </div>

            <article class="adv-preview"
                     id="adv-preview"
                     data-priority="normal">
                <div class="adv-preview-top">
                    <div class="adv-preview-icon">
                        @foreach($advTypes as $value => $label)
                            <span data-preview-icon="{{ $value }}"
                                  @if($value !== 'general') hidden @endif>
                                {!! $advIcon($value) !!}
                            </span>
                        @endforeach
                    </div>

                    <div>
                        <div class="adv-badges">
                            <span class="adv-badge adv-type"
                                  id="adv-preview-type">
                                General
                            </span>

                            <span class="adv-badge adv-priority"
                                  id="adv-preview-priority">
                                Normal
                            </span>
                        </div>

                        <h3 id="adv-preview-title">Your advisory title</h3>
                    </div>
                </div>

                <p class="adv-message" id="adv-preview-body">Your announcement will appear here as you type.</p>

                <div class="adv-preview-route">
                    {!! $advIcon('pin') !!}

                    <div>
                        <div id="adv-preview-route">All routes</div>
                        <small id="adv-preview-trip">All trips</small>
                    </div>
                </div>

                <div class="adv-period">
                    <div>
                        {!! $advIcon('calendar') !!}

                        <div>
                            <small>Effective from</small>
                            <span id="adv-preview-start">Immediately</span>
                        </div>
                    </div>

                    <div>
                        {!! $advIcon('clock') !!}

                        <div>
                            <small>Expires</small>
                            <span id="adv-preview-end">Until archived</span>
                        </div>
                    </div>
                </div>
            </article>

            <p class="adv-note">
                {!! $advIcon('info') !!}
                <span>
                    Automatically hidden after expiration.
                    Advisories without an expiration remain until archived.
                </span>
            </p>

            <p class="adv-note" id="adv-preview-mode">
                Preview of the current form.
            </p>
        </section>
    </div>

    <section class="adv-panel adv-manage">
        <h2>Manage advisories</h2>

        <div class="adv-toolbar">
            <div class="adv-tabs"
                 role="tablist"
                 aria-label="Advisory status">
                @foreach($advStatusLabels as $value => $label)
                    <button type="button"
                            class="adv-tab"
                            role="tab"
                            data-tab="{{ $value }}"
                            aria-selected="{{ $value === 'active' ? 'true' : 'false' }}">
                        {{ $label }}

                        <span>
                            {{ $advisories->filter(fn ($a) => $advStatus($a) === $value)->count() }}
                        </span>
                    </button>
                @endforeach
            </div>

            <div class="adv-filters">
                <input type="search"
                       id="adv-search"
                       placeholder="Search advisories..."
                       aria-label="Search advisories">

                <select id="adv-filter-type"
                        aria-label="Filter advisory type">
                    <option value="">All types</option>

                    @foreach($advTypes as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="adv-table-wrap">
            <table class="adv-table">
                <thead>
                    <tr>
                        <th>Advisory</th>
                        <th>Type / Priority</th>
                        <th>Route / Trips</th>
                        <th>Effective period (PHT)</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($advisories as $a)
                        @php
                            $status = $advStatus($a);
                            $route = $advRoutes->firstWhere('id', $a->bus_route_id);
                            $trip = $advTrips->firstWhere('id', $a->trip_id);

                            $routeText = $route
                                ? $route->origin . ' → ' . $route->destination
                                : 'All routes';

                            $tripText = $trip
                                ? \Carbon\Carbon::parse($trip->scheduled_departure)
                                    ->format('M j · g:i A')
                                    . ' · Bus ' . ($trip->unit_number ?? '—')
                                : 'All trips';

                            $editPayload = [
                                'advisory_id' => $a->id,
                                'title' => $a->title,
                                'body' => $a->body,
                                'advisory_type' => $a->advisory_type,
                                'priority' => $a->priority,
                                'bus_route_id' => $a->bus_route_id ?? '',
                                'trip_id' => $a->trip_id ?? '',
                                'starts_at' => $advDateInput($a->starts_at),
                                'ends_at' => $advDateInput($a->ends_at),
                            ];
                        @endphp

                       <tr data-advisory-row
    data-status="{{ $status }}"
    data-type="{{ $a->advisory_type }}"
    data-priority="{{ $a->priority }}"
                            data-search="{{ strtolower($a->title . ' ' . $a->body . ' ' . $routeText) }}"
                            data-record="{{ json_encode($editPayload, JSON_UNESCAPED_UNICODE) }}"
                            @if($status !== 'active') hidden @endif>
                            <td>
                                <div class="adv-row-title">
                                    <span class="adv-row-icon">
                                        {!! $advIcon($a->advisory_type) !!}
                                    </span>

                                    <div>
                                        <strong>{{ $a->title }}</strong>

                                        <p>
                                            {{ \Illuminate\Support\Str::limit($a->body, 120) }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="adv-badge adv-type">
                                    {{ $advTypes[$a->advisory_type] ?? 'General' }}
                                </span>

                               <div>
    <span class="adv-list-priority">
        {{ $advPriorities[$a->priority] ?? 'Normal' }}
    </span>
</div>
                            </td>

                            <td>
                                {{ $routeText }}
                                <p>{{ $tripText }}</p>
                            </td>

                            <td>
                                {{ $advDateLabel($a->starts_at) ?? $advDateLabel($a->created_at) }}

                                <p>
                                    — {{ $advDateLabel($a->ends_at) ?? 'Until archived' }}
                                </p>
                            </td>

                            <td>
                                @php
    $isExpired = !$a->is_draft
        && $a->is_active
        && $a->ends_at
        && \Carbon\Carbon::parse($a->ends_at)->lte(now());
@endphp

<span class="adv-status {{ $isExpired ? 'expired' : $status }}">
    {{ $isExpired ? 'Expired' : $advStatusLabels[$status] }}
</span>
                            </td>

                            <td>
                                <div class="adv-row-actions">
                                    <button type="button"
                                            class="adv-link"
                                            data-edit>
                                        {!! $advIcon('edit') !!}
                                        Edit
                                    </button>

                                    <button type="button"
                                            class="adv-link"
                                            data-preview>
                                        {!! $advIcon('eye') !!}
                                        Preview
                                    </button>

                                    @if($status !== 'archived')
                                        <form method="post"
                                              action="/admin/advisories/{{ $a->id }}/hide"
                                              data-archive-form>
                                            @csrf

                                            <button type="submit"
                                                    class="adv-link">
                                                {!! $advIcon('archive') !!}
                                                Archive
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="adv-empty" id="adv-empty" hidden>
            No advisories match this view.
        </div>
    </section>
</div>

<script>
(() => {
    'use strict';

    const root = document.getElementById('smtc-advisories');

    if (!root || root.dataset.ready === 'true') return;

    root.dataset.ready = 'true';

    const form = root.querySelector('#adv-form');
    const field = name => form.elements.namedItem(name);

    const rows = [...root.querySelectorAll('[data-advisory-row]')];
    const tabs = [...root.querySelectorAll('[data-tab]')];

    const search = root.querySelector('#adv-search');
    const typeFilter = root.querySelector('#adv-filter-type');

    let currentTab = 'active';

    function text(id, value) {
        root.querySelector('#' + id).textContent = value;
    }

    function selectedLabel(select) {
        return select.selectedOptions[0]?.textContent.trim() || '';
    }

    function formatDate(value, fallback) {
        if (!value) return fallback;

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) return fallback;

        /*
         * datetime-local is entered in Philippine wall time.
         * Format without converting that entered wall time.
         */
        return date.toLocaleString('en-PH', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    function formData() {
        return {
            title: field('title').value,
            body: field('body').value,
            advisory_type: field('advisory_type').value,
            priority: field('priority').value,
            bus_route_id: field('bus_route_id').value,
            trip_id: field('trip_id').value,
            starts_at: field('starts_at').value,
            ends_at: field('ends_at').value
        };
    }

    function routeLabel(id) {
        const option = [...field('bus_route_id').options]
            .find(item => item.value === String(id ?? ''));

        return option?.textContent.trim() || 'All routes';
    }

    function tripLabel(id) {
        const option = [...field('trip_id').options]
            .find(item => item.value === String(id ?? ''));

        return id && option
            ? option.textContent.trim()
            : 'All trips';
    }

    function paintPreview(data, mode = 'Preview of the current form.') {
        const type = data.advisory_type || 'general';
        const priority = data.priority || 'normal';

        root.querySelector('#adv-preview').dataset.priority = priority;

        root.querySelectorAll('[data-preview-icon]').forEach(icon => {
            icon.hidden = icon.dataset.previewIcon !== type;
        });

        const typeOption = [...field('advisory_type').options]
            .find(option => option.value === type);

        const priorityOption = [...field('priority').options]
            .find(option => option.value === priority);

        text('adv-preview-type', typeOption?.textContent.trim() || 'General');
        text('adv-preview-priority', priorityOption?.textContent.trim() || 'Normal');

        text('adv-preview-title', data.title?.trim() || 'Your advisory title');

        text(
            'adv-preview-body',
            data.body?.trim() ||
            'Your announcement will appear here as you type.'
        );

        text('adv-preview-route', routeLabel(data.bus_route_id));
        text('adv-preview-trip', tripLabel(data.trip_id));

        text(
            'adv-preview-start',
            formatDate(data.starts_at, 'Immediately')
        );

        text(
            'adv-preview-end',
            formatDate(data.ends_at, 'Until archived')
        );

        text('adv-preview-mode', mode);
    }

    function filterTrips() {
        const routeId = field('bus_route_id').value;
        const select = field('trip_id');

        [...select.options].forEach(option => {
            if (!option.value) return;

            const available = Boolean(
                routeId && option.dataset.route === routeId
            );

            option.hidden = !available;
            option.disabled = !available;
        });

        const chosen = select.selectedOptions[0];

        if (chosen?.disabled || !routeId) {
            select.value = '';
        }

        select.disabled = !routeId;
    }

    function updateFormPreview() {
        paintPreview(formData());
    }

    function filterRows() {
        const term = search.value.trim().toLowerCase();
        const type = typeFilter.value;
        let visible = 0;

        rows.forEach(row => {
            const show =
                row.dataset.status === currentTab &&
                (!type || row.dataset.type === type) &&
                (!term || row.dataset.search.includes(term));

            row.hidden = !show;

            if (show) visible++;
        });

        root.querySelector('#adv-empty').hidden = visible > 0;
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            currentTab = tab.dataset.tab;

            tabs.forEach(button => {
                button.setAttribute(
                    'aria-selected',
                    String(button === tab)
                );
            });

            filterRows();
        });
    });

    search.addEventListener('input', filterRows);
    typeFilter.addEventListener('change', filterRows);

    field('bus_route_id').addEventListener('change', () => {
        field('trip_id').value = '';
        filterTrips();
        updateFormPreview();
    });

    form.addEventListener('input', updateFormPreview);
    form.addEventListener('change', updateFormPreview);

    function setEditingState() {
        const editing = Boolean(field('advisory_id').value);

        text(
            'adv-form-heading',
            editing ? 'Edit advisory' : 'Create advisory'
        );

        root.querySelector('#adv-new').hidden = !editing;

        text(
            'adv-publish',
            editing ? 'Publish changes' : 'Publish advisory'
        );
    }

    rows.forEach(row => {
        const record = () => JSON.parse(row.dataset.record);

        row.querySelector('[data-edit]').addEventListener('click', () => {
            const data = record();

            [
                'advisory_id',
                'title',
                'body',
                'advisory_type',
                'priority',
                'bus_route_id',
                'starts_at',
                'ends_at'
            ].forEach(name => {
                field(name).value = data[name] ?? '';
            });

            filterTrips();

            field('trip_id').value = String(data.trip_id ?? '');

            setEditingState();
            updateFormPreview();

            form.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

            field('title').focus({ preventScroll: true });
        });

        row.querySelector('[data-preview]').addEventListener('click', () => {
            paintPreview(
                record(),
                'Previewing a saved advisory. The form has not been changed.'
            );

            root.querySelector('#adv-preview-panel').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        });
    });

    root.querySelector('#adv-new').addEventListener('click', () => {
        form.reset();

        field('advisory_id').value = '';
        field('title').value = '';
        field('body').value = '';
        field('advisory_type').value = 'general';
        field('priority').value = 'normal';
        field('bus_route_id').value = '';
        field('trip_id').value = '';
        field('starts_at').value = '';
        field('ends_at').value = '';

        filterTrips();
        setEditingState();
        updateFormPreview();
    });

    root.querySelectorAll('[data-archive-form]').forEach(archiveForm => {
        archiveForm.addEventListener('submit', event => {
            if (!window.confirm('Archive this advisory?')) {
                event.preventDefault();
            }
        });
    });

    form.addEventListener('submit', event => {
        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        form.dataset.submitting = 'true';

        /*
         * Preserve the clicked submit button's name/value.
         * Do not disable it before the browser builds the request.
         */
        requestAnimationFrame(() => {
            form.querySelectorAll('button[type="submit"]').forEach(button => {
                button.disabled = true;
            });
        });
    });

    window.addEventListener('pageshow', () => {
        form.dataset.submitting = 'false';

        form.querySelectorAll('button[type="submit"]').forEach(button => {
            button.disabled = false;
        });
    });

    filterTrips();
    setEditingState();
    updateFormPreview();
    filterRows();
})();
</script>