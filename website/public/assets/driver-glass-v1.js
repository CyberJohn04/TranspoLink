/*
 * Driver UI presentation only.
 * Existing app.js still handles GPS and trip submissions.
 */
(() => {
    'use strict';

    if (!document.body.classList.contains('driver-ui')) {
        return;
    }

    const panel = document.querySelector('.driver-gps');
    const status = panel?.querySelector('#gps-status');
    const start = panel?.querySelector('#gps-start');
    const stop = panel?.querySelector('#gps-stop');

    if (!panel || !status || !start || !stop) {
        return;
    }

    function sync() {
        const message = status.textContent || '';

        const active = /^Sharing your location/.test(message);

        const waiting =
            /^Waiting for browser location permission/.test(message);

        const retrying =
            /^GPS update failed/.test(message);

        const error =
            /denied|unavailable|needs HTTPS|Sharing stopped|stopped:|expired/i
                .test(message);

        panel.dataset.gpsState = active
            ? 'active'
            : waiting
                ? 'waiting'
                : retrying || error
                    ? 'error'
                    : 'paused';

        /*
         * A failed network update can still have
         * a running geolocation watcher.
         */
        stop.hidden = !(active || waiting || retrying);
        start.hidden = active || waiting || retrying;
        start.disabled = waiting;
    }

    new MutationObserver(sync).observe(status, {
        childList: true,
        subtree: true,
        characterData: true
    });

    sync();
})();