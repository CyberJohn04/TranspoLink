(() => {
    'use strict';

    /* MOBILE NAVIGATION */

    const more = document.querySelector('.mobile-more');
    const menu = document.getElementById('more-menu');

    more?.addEventListener('click', () => {
        if (!menu) return;

        menu.hidden = !menu.hidden;
        more.setAttribute('aria-expanded', String(!menu.hidden));
    });

    document.addEventListener('click', event => {
        if (
            menu &&
            more &&
            !menu.hidden &&
            !menu.contains(event.target) &&
            !more.contains(event.target)
        ) {
            menu.hidden = true;
            more.setAttribute('aria-expanded', 'false');
        }
    });

    const token = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    const safe = value => String(value ?? '').replace(
        /[&<>"']/g,
        character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[character])
    );

    /* DRIVER GPS SHARING */

    let watcher = null;
    let lastSent = 0;
    let inflight = false;

    const gps = document.querySelector('.gps-controls');
    const status = document.getElementById('gps-status');

    function setGpsStatus(message) {
        if (status) status.textContent = message;
    }

    function stop() {
        if (watcher !== null) {
            navigator.geolocation.clearWatch(watcher);
            watcher = null;
        }

        setGpsStatus(
            'GPS sharing paused. The previous location will be labeled stale.'
        );
    }

    function start() {
        if (!gps || watcher !== null) return;

        if (!window.isSecureContext) {
            setGpsStatus(
                'GPS needs HTTPS or localhost. An HTTP LAN IP will not work.'
            );
            return;
        }

        if (!navigator.geolocation) {
            setGpsStatus('Geolocation is unavailable on this device.');
            return;
        }

        setGpsStatus('Waiting for browser location permission…');

        watcher = navigator.geolocation.watchPosition(
            async position => {
                if (Date.now() - lastSent < 10000 || inflight) return;

                inflight = true;
                lastSent = Date.now();

                try {
                    const response = await fetch(
                        `/driver/trips/${gps.dataset.trip}/gps`,
                        {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({
                                latitude: position.coords.latitude,
                                longitude: position.coords.longitude,
                                accuracy: position.coords.accuracy
                            })
                        }
                    );

                    if ([401, 403, 419].includes(response.status)) {
                        stop();

                        setGpsStatus(
                            'Sharing stopped: trip ended, access changed, or session expired.'
                        );
                        return;
                    }

                    if (!response.ok) throw new Error('GPS update failed');

                    setGpsStatus(
                        `Sharing your location · last sent ${
                            new Date().toLocaleTimeString()
                        } · accuracy ±${
                            Math.round(position.coords.accuracy)
                        } m`
                    );
                } catch (_) {
                    setGpsStatus(
                        'GPS update failed. Check your internet connection; retrying with the next position.'
                    );
                } finally {
                    inflight = false;
                }
            },
            error => {
                stop();

                setGpsStatus(
                    error.code === 1
                        ? 'Location permission denied. Enable it in browser settings and try again.'
                        : 'Location is unavailable. Check device GPS and try again.'
                );
            },
            {
                enableHighAccuracy: true,
                maximumAge: 10000,
                timeout: 20000
            }
        );
    }

    document.getElementById('gps-start')?.addEventListener('click', start);
    document.getElementById('gps-stop')?.addEventListener('click', stop);

    try {
        if (
            gps &&
            sessionStorage.getItem('transpolink-start-gps') === gps.dataset.trip
        ) {
            sessionStorage.removeItem('transpolink-start-gps');
            start();
        }
    } catch (_) {
        // Manual GPS buttons remain available if storage is blocked.
    }

    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', event => {
            if (!confirm(form.dataset.confirm)) {
                event.preventDefault();
                return;
            }

            if (form.dataset.tripAction === 'start') {
                try {
                    sessionStorage.setItem(
                        'transpolink-start-gps',
                        form.dataset.tripId
                    );
                } catch (_) {}
            }

            if (form.dataset.tripAction === 'end') {
                stop();
            }
        });
    });

    window.addEventListener('pagehide', stop);

    /* MAP MARKER AND FULLSCREEN STYLES */

    const mapStyle = document.createElement('style');

    mapStyle.textContent = `
        .live-map:fullscreen {
            width: 100vw !important;
            height: 100vh !important;
            border-radius: 0 !important;
        }

        .map-fullscreen-button {
            width: 34px;
            height: 34px;
            border: 0;
            background: #fff;
            color: #1d3079;
            font-size: 22px;
            font-weight: bold;
            cursor: pointer;
        }

        .map-fullscreen-button:hover,
        .map-fullscreen-button:focus-visible {
            background: #fff2e8;
        }

        .tl-bus-map-icon {
            background: transparent !important;
            border: 0 !important;
        }

        .tl-bus-pin {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 104px;
            color: #14213d;
            font-family: inherit;
        }

        .tl-bus-pin-symbol {
            position: relative;
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            box-sizing: border-box;
            border: 2px solid #fff;
            border-radius: 15px;
            background: linear-gradient(145deg, #f98a26, #c45109);
            box-shadow: 0 4px 12px rgba(51, 31, 17, .25);
        }

        .tl-bus-pin-symbol::after {
            position: absolute;
            bottom: -6px;
            left: 50%;
            width: 10px;
            height: 10px;
            box-sizing: border-box;
            border-right: 2px solid #fff;
            border-bottom: 2px solid #fff;
            background: #c45109;
            transform: translateX(-50%) rotate(45deg);
            content: '';
        }

        .tl-bus-pin-symbol svg {
            display: block;
            width: 29px;
            height: 29px;
            fill: none;
            stroke: #fff;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .tl-bus-pin-label {
            position: relative;
            max-width: 104px;
            box-sizing: border-box;
            margin-top: 10px;
            padding: 5px 11px;
            overflow: hidden;
            border: 1px solid rgba(20, 33, 61, .12);
            border-radius: 999px;
            background: #fff;
            box-shadow: 0 3px 9px rgba(20, 33, 61, .17);
            color: #14213d;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.2;
            text-align: center;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .tl-bus-pin.is-stale .tl-bus-pin-symbol {
            background: #697386;
        }

        .tl-bus-pin.is-stale .tl-bus-pin-symbol::after {
            background: #697386;
        }

        .tl-bus-pin.is-stale .tl-bus-pin-label {
            color: #586174;
            border-style: dashed;
        }

        .tl-bus-map-icon:focus-visible {
            outline: none;
        }

        .tl-bus-map-icon:focus-visible .tl-bus-pin-symbol {
            outline: 3px solid #1e6fea;
            outline-offset: 4px;
        }
    `;

    document.head.appendChild(mapStyle);

    /* BUS NUMBER AND ICON */

    function busLabel(unit) {
        const value = String(unit ?? '').trim();

        if (!value) return 'Bus';

        if (/^\d+$/.test(value)) {
            return 'Bus ' + value.padStart(2, '0');
        }

        const match = value.match(/^bus[\s-]*(\d+)$/i);

        if (match) {
            return 'Bus ' + match[1].padStart(2, '0');
        }

        return value;
    }

    function createBusIcon(row) {
        const label = safe(busLabel(row.unit));

        return L.divIcon({
            className: 'tl-bus-map-icon',
            iconSize: [104, 80],
            iconAnchor: [52, 54],
            popupAnchor: [0, -55],

            html: `
                <div class="tl-bus-pin ${row.stale ? 'is-stale' : ''}">
                    <div class="tl-bus-pin-symbol" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false">
                            <rect
                                x="6" y="3"
                                width="20" height="24"
                                rx="5"
                            />
                            <path d="M11 7h10"/>
                            <rect
                                x="9" y="10"
                                width="14" height="8"
                                rx="2"
                            />
                            <path d="M10 27v3M22 27v3"/>
                            <path d="M3 11v6M29 11v6"/>
                            <circle cx="11" cy="23" r="1" fill="white"/>
                            <circle cx="21" cy="23" r="1" fill="white"/>
                        </svg>
                    </div>

                    <span class="tl-bus-pin-label" title="${label}">
                        ${label}
                    </span>
                </div>
            `
        });
    }

    function coordinates(row) {
        if (
            row.latitude === null ||
            row.longitude === null ||
            row.latitude === undefined ||
            row.longitude === undefined ||
            row.latitude === '' ||
            row.longitude === ''
        ) {
            return null;
        }

        const latitude = Number(row.latitude);
        const longitude = Number(row.longitude);

        if (
            !Number.isFinite(latitude) ||
            !Number.isFinite(longitude) ||
            latitude < -90 ||
            latitude > 90 ||
            longitude < -180 ||
            longitude > 180
        ) {
            return null;
        }

        return [latitude, longitude];
    }

    function accuracyText(value) {
        if (value === null || value === undefined || value === '') {
            return 'Not available';
        }

        const accuracy = Number(value);

        return Number.isFinite(accuracy) && accuracy >= 0
            ? '±' + Math.round(accuracy) + ' m'
            : 'Not available';
    }

    function mapWrapper(element) {
        return element.closest('.tracking-layout') || element.parentElement;
    }

    /* INITIALIZE EXISTING LIVE MAPS */

    const containers = [
        ...document.querySelectorAll('.live-map')
    ];

    const maps = containers.map(element => {
        if (!window.L) {
            element.innerHTML = `
                <div class="map-fallback">
                    Map assets unavailable.
                    Coordinates will still appear below.
                </div>
            `;

            return null;
        }

        const map = L.map(element, {
            scrollWheelZoom: false
        }).setView([11.22, 124.98], 10);

        let tileFailed = false;

        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                maxZoom: 18,
                attribution:
                    '&copy; <a href="https://www.openstreetmap.org/copyright">' +
                    'OpenStreetMap</a>'
            }
        )
            .on('tileerror', () => {
                if (tileFailed) return;

                tileFailed = true;
                element.dataset.tileFailed = '1';

                const summary = mapWrapper(element)?.querySelector(
                    '.map-status'
                );

                if (summary) {
                    summary.textContent =
                        'Map tiles could not load. Internet is required; ' +
                        'coordinates remain available below.';
                }
            })
            .addTo(map);

        return {
            map,
            markers: new Map(),
            fitted: false
        };
    });

    /* FULLSCREEN CONTROLS */

    if (containers.length && document.fullscreenEnabled && window.L) {
        containers.forEach((element, index) => {
            const mapData = maps[index];
            if (!mapData) return;

            const fullscreenControl = L.control({
                position: 'topright'
            });

            fullscreenControl.onAdd = function () {
                const control = L.DomUtil.create(
                    'div',
                    'leaflet-bar leaflet-control'
                );

                const button = L.DomUtil.create(
                    'button',
                    'map-fullscreen-button',
                    control
                );

                button.type = 'button';
                button.textContent = '⛶';
                button.title = 'View map in full screen';
                button.setAttribute('aria-label', button.title);

                L.DomEvent.disableClickPropagation(control);
                L.DomEvent.disableScrollPropagation(control);

                L.DomEvent.on(button, 'click', async event => {
                    L.DomEvent.stop(event);

                    try {
                        if (document.fullscreenElement === element) {
                            await document.exitFullscreen();
                        } else {
                            await element.requestFullscreen();
                        }
                    } catch (error) {
                        console.error(
                            'Unable to open full screen map:',
                            error
                        );
                    }
                });

                document.addEventListener('fullscreenchange', () => {
                    const isFullscreen =
                        document.fullscreenElement === element;

                    button.textContent = isFullscreen ? '×' : '⛶';
                    button.title = isFullscreen
                        ? 'Exit full screen'
                        : 'View map in full screen';

                    button.setAttribute('aria-label', button.title);

                    window.setTimeout(() => {
                        mapData.map.invalidateSize();
                    }, 100);
                });

                return control;
            };

            fullscreenControl.addTo(mapData.map);
        });
    }

    /* EXISTING LOCATION LIST */

    function renderLocationList(wrapper, rows) {
        const box = wrapper?.querySelector('.location-list');
        if (!box) return;

        if (wrapper.classList.contains('tracking-layout')) {
            const stale = rows.some(row => row.stale);

            const intro = `
                <div class="fleet-count">
                    <strong>${rows.length}</strong>
                    active trip${rows.length === 1 ? '' : 's'}
                </div>

                <div class="fleet-alert">
                    <span class="fleet-alert-icon" aria-hidden="true">◷</span>

                    <div>
                        <small>Location status</small><br>

                        <strong>${
                            stale
                                ? 'Stale location'
                                : rows.length
                                    ? 'Recent location'
                                    : 'Awaiting active trips'
                        }</strong>

                        <p>${
                            stale
                                ? 'This bus has not reported a new location for a while. Only active trips share locations.'
                                : rows.length
                                    ? 'Locations refresh every 15 seconds.'
                                    : 'No active bus locations to display.'
                        }</p>
                    </div>
                </div>

                ${
                    rows.length
                        ? '<p class="fleet-section-title">Active Trip</p>'
                        : ''
                }
            `;

            box.innerHTML = intro + rows.map((row, index) => {
                const position = coordinates(row);

                return `
                    <div class="fleet-trip">
                        <span class="fleet-trip-number" aria-hidden="true">
                            ${String(index + 1).padStart(2, '0')}
                        </span>

                        <div>
                            <strong>
                                ${safe(row.origin)} → ${safe(row.destination)}
                            </strong>

                            <span class="fleet-chip ${
                                row.stale ? '' : 'is-recent'
                            }">
                                ${
                                    row.stale
                                        ? 'Stale location'
                                        : 'Recent location'
                                }
                            </span>

                            <p class="fleet-detail">
                                Last location (Manila time)
                                <span>
                                    ${safe(
                                        row.updated_at ?? 'Awaiting driver GPS'
                                    )}
                                </span>
                            </p>

                            <p class="fleet-detail">
                                Coordinates
                                <span>${
                                    position
                                        ? position[0].toFixed(5) + ', ' +
                                          position[1].toFixed(5)
                                        : 'Not available'
                                }</span>
                            </p>

                            <p class="fleet-detail">
                                GPS accuracy
                                <span>${safe(accuracyText(row.accuracy))}</span>
                            </p>
                        </div>
                    </div>
                `;
            }).join('');

            return;
        }

        box.innerHTML = rows.map(row => {
            const position = coordinates(row);

            return `
                <div>
                    <strong>
                        ${safe(row.unit ?? 'Bus')}
                        · ${safe(row.origin)} → ${safe(row.destination)}
                    </strong><br>

                    <span class="${row.stale ? 'stale' : ''}">
                        ${
                            row.updated_at
                                ? `${row.stale ? 'Stale' : 'Recent'} location · ${
                                    safe(row.updated_at)
                                } (Manila)`
                                : 'Awaiting driver GPS'
                        }
                    </span>

                    ${
                        position
                            ? `<br>${position[0].toFixed(5)}, ${
                                position[1].toFixed(5)
                            } · accuracy ${safe(accuracyText(row.accuracy))}`
                            : ''
                    }
                </div>
            `;
        }).join('');
    }

    /* LIVE LOCATION REFRESH */

    let refreshing = false;

    async function refresh() {
        if (!containers.length || refreshing) return;

        refreshing = true;

        try {
            const response = await fetch('/locations', {
                headers: {
                    Accept: 'application/json'
                },
                cache: 'no-store'
            });

            if (!response.ok) {
                throw new Error('Unable to fetch locations');
            }

            const rows = await response.json();

            if (!Array.isArray(rows)) {
                throw new Error('Unexpected location response');
            }

            containers.forEach((element, index) => {
                const wrapper = mapWrapper(element);
                const summary = wrapper?.querySelector('.map-status');

                if (summary) {
                    summary.textContent =
                        (
                            element.dataset.tileFailed
                                ? 'Map tiles unavailable — check internet. '
                                : ''
                        ) +
                        (
                            rows.length
                                ? `${rows.length} active trip(s) · refreshed ${
                                    new Date().toLocaleTimeString()
                                }`
                                : 'No active buses sharing location. Check again after a driver starts a trip.'
                        );
                }

                renderLocationList(wrapper, rows);

                const data = maps[index];
                if (!data) return;

                const ids = new Set();
                const positions = [];

                for (const row of rows) {
                    const position = coordinates(row);
                    if (!position) continue;

                    const markerKey = String(row.id);
                    ids.add(markerKey);
                    positions.push(position);

                    const label = busLabel(row.unit);

                    const popup = `
                        <strong>${safe(label)}</strong><br>
                        ${safe(row.origin)} → ${safe(row.destination)}<br>
                        ${row.stale ? 'Stale location' : 'Recent location'}<br>
                        ${safe(row.updated_at ?? 'Awaiting driver GPS')}
                    `;

                    const iconState = JSON.stringify([
                        label,
                        Boolean(row.stale)
                    ]);

                    let marker = data.markers.get(markerKey);

                    if (marker) {
                        marker.setLatLng(position);
                        marker.setPopupContent(popup);

                        if (marker.tlIconState !== iconState) {
                            marker.setIcon(createBusIcon(row));
                            marker.tlIconState = iconState;

                            const markerElement = marker.getElement();

                            if (markerElement) {
                                markerElement.setAttribute('title', label);
                                markerElement.setAttribute(
                                    'aria-label',
                                    label
                                );
                            }
                        }
                    } else {
                        marker = L.marker(position, {
                            icon: createBusIcon(row),
                            title: label,
                            alt: label,
                            keyboard: true,
                            riseOnHover: true
                        })
                            .addTo(data.map)
                            .bindPopup(popup);

                        marker.tlIconState = iconState;

                        const markerElement = marker.getElement();

                        if (markerElement) {
                            markerElement.setAttribute('aria-label', label);
                        }

                        data.markers.set(markerKey, marker);
                    }
                }

                for (const [id, marker] of data.markers) {
                    if (!ids.has(id)) {
                        data.map.removeLayer(marker);
                        data.markers.delete(id);
                    }
                }

                // Fit once so refreshing does not interrupt user pan/zoom.
                if (positions.length && !data.fitted) {
                    data.map.fitBounds(positions, {
                        padding: [65, 65],
                        maxZoom: 13
                    });

                    data.fitted = true;
                }
            });
        } catch (_) {
            document.querySelectorAll('.map-status').forEach(element => {
                element.textContent =
                    'Unable to refresh locations. Displayed positions may ' +
                    'be outdated. Retrying shortly.';
            });
        } finally {
            refreshing = false;
        }
    }

    refresh();

    if (containers.length) {
        window.setInterval(refresh, 15000);
    }
})();