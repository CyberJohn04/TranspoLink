@if($phase === 1 && !$timetable)
<style>
.bf-selection-page .bf-layout > .bf-summary {
    position: sticky;
    top: 16px;
    align-self: start;
    max-height: calc(100vh - 32px);
    max-height: calc(100dvh - 32px);
    overflow-y: auto;
    overscroll-behavior: contain;
    scrollbar-width: thin;
}

.bf-selection-page .bf-trip[hidden],
.bf-selection-page [data-bs-hidden][hidden] {
    display: none !important;
}

html body.bf-selection-page .bf-card.bf-trip.bs-selected {
    border: 2px solid #dd6b12;
    background: #fff7ef !important;
    box-shadow: 0 5px 18px rgba(151, 72, 13, .12) !important;
    translate: none !important;
}

.bf-selection-page .bf-trip:focus-visible,
.bf-selection-page .bs-change:focus-visible {
    outline: 3px solid #176ae6;
    outline-offset: 4px;
}

.bf-selection-page .bs-selection-tools {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin: 0 0 16px;
}

.bf-selection-page .bs-selection-label {
    color: #1d7238;
    font-size: 13px;
    font-weight: 700;
}

.bf-selection-page .bs-change {
    min-height: 44px;
    padding: 10px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    background: #fff;
    color: #102947;
    font: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.bf-selection-page .bs-review {
    margin-top: 18px;
    color: #102947;
}

.bf-selection-page .bs-review h3 {
    margin: 0 0 12px;
    font-size: 15px;
}

.bf-selection-page .bs-review-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 12px;
    margin: 12px 0;
    font-size: 13px;
}

.bf-selection-page .bs-review-row strong {
    text-align: right;
    overflow-wrap: anywhere;
}

.bf-selection-page .bs-estimate {
    padding-top: 16px;
    margin-top: 16px;
    border-top: 1px solid #dce3ec;
}

.bf-selection-page .bs-estimate strong {
    font-size: 22px;
    color: #b84b08;
}

.bf-selection-page .bs-fare-note {
    color: #596a7e;
    font-size: 12px;
    line-height: 1.6;
}

.bf-selection-page .bs-proceed {
    display: flex;
    width: 100%;
    min-height: 48px;
    margin-top: 18px;
}

.bf-selection-page .bs-mobile-bar {
    display: none;
}

.bf-selection-page .bs-announcement {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip-path: inset(50%);
    white-space: nowrap;
}

html[data-user-theme="dark"]
body.bf-selection-page .bf-trip.bs-selected {
    background: #30271f !important;
}

@media (max-width: 760px) {
    .bf-selection-page .bf-layout > .bf-summary {
        position: static;
        max-height: none;
        overflow: visible;
        min-height: 0;
        padding: 18px;
    }

    .bf-selection-page .bf-summary-route {
        margin: 18px 0;
    }

    .bf-selection-page .bf-summary-divider {
        margin: 16px 0;
    }

    .bf-selection-page .bs-review .bs-proceed {
        display: none;
    }

    .bf-selection-page.bs-has-selection {
        padding-bottom: calc(
            110px + env(safe-area-inset-bottom)
        );
    }

    .bf-selection-page.bs-has-selection .bs-mobile-bar {
        position: fixed;
        inset: auto 0 0;
        z-index: 50;
        display: grid;
        grid-template-columns:
            minmax(0, 1fr)
            minmax(130px, .8fr);
        align-items: center;
        gap: 12px;
        padding:
            12px
            16px
            calc(12px + env(safe-area-inset-bottom));
        border-top: 1px solid #dce3ec;
        background: #fff;
        color: #102947;
        box-shadow: 0 -5px 20px rgba(16, 41, 71, .10);
    }

    .bf-selection-page .bs-mobile-copy {
        min-width: 0;
        font-size: 12px;
        line-height: 1.6;
    }

    .bf-selection-page .bs-mobile-copy strong {
        display: block;
        font-size: 18px;
        color: #102947;
    }

    .bf-selection-page .bs-mobile-bar .bs-proceed {
        margin: 0;
    }
}
</style>

<script>
(() => {
    'use strict';

    function initializeTripSelection() {
        if (
            document.body.dataset.bsSelectionReady === 'true'
        ) {
            return;
        }

        const search = document.querySelector(
            'form.bf-search'
        );

        const summary = document.querySelector(
            '.bf-layout > .bf-summary'
        );

        const main = document.querySelector('.bf-main');

        const cards = Array.from(
            document.querySelectorAll(
                '.bf-trip[data-trip-id]'
            )
        );

        const paxInput = search
            && search.querySelector('[name="pax"]');

        const heading = main
            && main.querySelector('h1');

        const hint = summary
            && summary.querySelector('.bf-summary-hint');

        const timeCell = summary
            && summary.querySelector(
                '.bf-facts > div:nth-child(2) dd'
            );

        if (
            !search ||
            !summary ||
            !main ||
            !cards.length ||
            !paxInput ||
            !heading ||
            !timeCell
        ) {
            return;
        }

        document.body.dataset.bsSelectionReady = 'true';
        document.body.classList.add('bf-selection-page');

        const originalHeading = heading.textContent;
        const originalTime = timeCell.textContent;

        const money = new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP'
        });

        let selected = null;
        let resultsStale = false;

        function node(tag, className, text) {
            const element = document.createElement(tag);

            if (className) {
                element.className = className;
            }

            if (text !== undefined) {
                element.textContent = text;
            }

            return element;
        }

        const announcement = node(
            'p',
            'bs-announcement'
        );

        announcement.setAttribute('role', 'status');
        announcement.setAttribute('aria-live', 'polite');

        main.prepend(announcement);

        const tools = node(
            'div',
            'bs-selection-tools'
        );

        tools.hidden = true;
        tools.dataset.bsHidden = '';

        tools.append(
            node(
                'span',
                'bs-selection-label',
                '✓ Selected departure trip'
            )
        );

        const change = node(
            'button',
            'bs-change',
            'Change trip'
        );

        change.type = 'button';
        tools.append(change);

        heading.after(tools);

        const review = node(
            'section',
            'bs-review'
        );

        review.hidden = true;
        review.dataset.bsHidden = '';

        review.setAttribute(
            'aria-label',
            'Selected trip fare estimate'
        );

        review.append(
            node('h3', '', 'Fare estimate')
        );

        function fact(label, className) {
            const row = node(
                'div',
                'bs-review-row ' + (className || '')
            );

            const value = node('strong');

            row.append(
                node('span', '', label),
                value
            );

            review.append(row);

            return value;
        }

        const unitFare = fact(
            'Regular fare / passenger'
        );

        const paxValue = fact('Passengers');

        const estimate = fact(
            'Estimated total',
            'bs-estimate'
        );

        review.append(
            node(
                'p',
                'bs-fare-note',
                'Based on regular fares. Eligible discounts ' +
                'are applied after passenger details. ' +
                'Seats are selected in the next steps.'
            )
        );

        const proceed = node(
            'a',
            'bf-button bs-proceed',
            'Proceed →'
        );

        review.append(proceed);
        summary.append(review);

        const mobile = node(
            'div',
            'bs-mobile-bar'
        );

        mobile.hidden = true;
        mobile.dataset.bsHidden = '';

        mobile.setAttribute(
            'aria-label',
            'Continue with selected trip'
        );

        const mobileCopy = node(
            'div',
            'bs-mobile-copy'
        );

        const mobileTime = node('span');
        const mobileTotal = node('strong');

        mobileCopy.append(
            mobileTime,
            mobileTotal
        );

        const mobileProceed = node(
            'a',
            'bf-button bs-proceed',
            'Proceed →'
        );

        mobile.append(
            mobileCopy,
            mobileProceed
        );

        document.body.append(mobile);

        function count() {
            const value = Number(paxInput.value);

            return Number.isInteger(value)
                && value >= 1
                && value <= 25
                    ? value
                    : 0;
        }

        function allowed(card) {
            return !resultsStale
                && card.dataset.canBook === 'true'
                && card.dataset.closed !== 'true'
                && count() > 0
                && Number(card.dataset.available) >= count()
                && Boolean(
                    card.querySelector('[data-trip-select]')
                );
        }

        function fare(card) {
            const price = card.querySelector(
                '.bf-fare strong'
            );

            return Number(
                (price ? price.textContent : '')
                    .replace(/[^0-9.]/g, '')
            );
        }

        function refreshAccess() {
            cards.forEach(card => {
                const enabled = allowed(card);

                card.tabIndex = enabled ? 0 : -1;

                card.classList.toggle(
                    'bf-trip-clickable',
                    enabled
                );

                const time = card.querySelector(
                    '.bf-trip-heading h2'
                )?.textContent.trim() || '';

                card.setAttribute(
                    'aria-label',
                    (
                        card === selected
                            ? 'Selected trip. '
                            : 'Departure trip. '
                    )
                    + time
                    + (
                        enabled
                            ? '. Press Enter to select or change this trip.'
                            : '. Not available for booking.'
                    )
                );
            });
        }

        function clearSelection(restoreFocus) {
            const previous = selected;

            selected = null;

            cards.forEach(card => {
                card.hidden = false;
                card.classList.remove('bs-selected');

                const link = card.querySelector(
                    '[data-trip-select]'
                );

                if (
                    link &&
                    link.dataset.bsOriginalText !== undefined
                ) {
                    link.textContent =
                        link.dataset.bsOriginalText;

                    link.removeAttribute('aria-pressed');
                }
            });

            document.body.classList.remove(
                'bs-has-selection'
            );

            heading.textContent = originalHeading;
            timeCell.textContent = originalTime;

            if (hint) {
                hint.hidden = false;
            }

            tools.hidden = true;
            review.hidden = true;
            mobile.hidden = true;

            proceed.removeAttribute('href');
            mobileProceed.removeAttribute('href');

            refreshAccess();

            announcement.textContent =
                'All departure trips are shown. ' +
                'Select a trip to continue.';

            if (
                restoreFocus &&
                previous &&
                allowed(previous)
            ) {
                previous.focus({
                    preventScroll: true
                });
            }
        }

        function select(card) {
            if (!allowed(card)) return;

            if (selected === card) {
                clearSelection(true);
                return;
            }

            const amount = fare(card);

            if (
                !Number.isFinite(amount) ||
                amount < 0
            ) {
                return;
            }

            selected = card;

            cards.forEach(item => {
                item.hidden = item !== card;

                item.classList.toggle(
                    'bs-selected',
                    item === card
                );
            });

            const link = card.querySelector(
                '[data-trip-select]'
            );

            if (
                link.dataset.bsOriginalText === undefined
            ) {
                link.dataset.bsOriginalText =
                    link.textContent;
            }

            link.textContent = '✓ Selected · Change';
            link.setAttribute('aria-pressed', 'true');

            const departure = card.querySelector(
                '.bf-trip-heading h2'
            )?.textContent.trim() || 'Selected trip';

            timeCell.textContent = departure;

            heading.textContent =
                'Selected Departure Trip';

            unitFare.textContent = money.format(amount);
            paxValue.textContent = String(count());

            estimate.textContent = money.format(
                amount * count()
            );

            mobileTime.textContent =
                departure + ' · Estimated total';

            mobileTotal.textContent = money.format(
                amount * count()
            );

            const url = new URL(
                link.href,
                location.href
            );

            url.searchParams.set(
                'pax',
                String(count())
            );

            proceed.href = url.href;
            mobileProceed.href = url.href;

            if (hint) {
                hint.hidden = true;
            }

            tools.hidden = false;
            review.hidden = false;
            mobile.hidden = false;

            document.body.classList.add(
                'bs-has-selection'
            );

            refreshAccess();

            announcement.textContent =
                departure
                + ' selected. Review the fare estimate, '
                + 'then choose Proceed. '
                + 'No seats have been reserved yet.';

            card.scrollIntoView({
                block: 'nearest',
                behavior: 'auto'
            });
        }

        cards.forEach(card => {
            /*
             * Capture stops the existing whole-card handler
             * from opening Passenger Details immediately.
             */
            card.addEventListener('click', event => {
                if (
                    !(event.target instanceof Element)
                ) {
                    return;
                }

                const control = event.target.closest(
                    'a, button, input, select, textarea, label'
                );

                if (
                    control &&
                    !control.matches('[data-trip-select]')
                ) {
                    return;
                }

                event.preventDefault();
                event.stopImmediatePropagation();

                if (event.button !== 0) return;

                if (
                    !control &&
                    window.getSelection()
                        ?.toString().trim()
                ) {
                    return;
                }

                select(card);
            }, true);

            card.addEventListener('keydown', event => {
                if (
                    event.target !== card ||
                    !['Enter', ' '].includes(event.key)
                ) {
                    return;
                }

                event.preventDefault();
                select(card);
            });
        });

        [proceed, mobileProceed].forEach(link => {
            link.addEventListener('click', event => {
                if (
                    !selected ||
                    !allowed(selected)
                ) {
                    event.preventDefault();
                    clearSelection(false);
                    return;
                }

                const original = selected.querySelector(
                    '[data-trip-select]'
                );

                const url = new URL(
                    original.href,
                    location.href
                );

                url.searchParams.set(
                    'pax',
                    String(count())
                );

                link.href = url.href;
            });
        });

        change.addEventListener('click', () => {
            clearSelection(true);
        });

        search.addEventListener('change', event => {
            if (
                event.target.matches(
                    '[name="route"], [name="date"]'
                )
            ) {
                resultsStale = true;
            }

            clearSelection(false);

            if (resultsStale) {
                announcement.textContent =
                    'Route or date changed. Choose Find Trips '
                    + 'to load matching departures.';
            }
        });

        search.addEventListener('submit', () => {
            clearSelection(false);
        });

        window.addEventListener('pageshow', () => {
            clearSelection(false);
        });

        refreshAccess();
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeTripSelection,
            { once: true }
        );
    } else {
        initializeTripSelection();
    }
})();
</script>
@endif
<style>
/* Full-height travel information: no internal scrollbar. */
body.bf-selection-page .bf-layout > .bf-summary {
    position: sticky;
    top: 16px;
    align-self: start;
    height: auto;
    min-height: 610px;
    max-height: none !important;
    overflow: visible !important;
    overscroll-behavior: auto;
    padding: 24px 20px;
}

/* Let the content determine the summary's full height. */
body.bf-selection-page .bs-review {
    overflow: visible;
}

body.bf-selection-page .bs-review .bs-proceed {
    margin-top: 22px;
    min-height: 50px;
}

/* Selected trip appearance, following the reference. */
html body.bf-selection-page .bf-card.bf-trip.bs-selected,
html body.bf-selection-page .bf-card.bf-trip.bs-selected:hover {
    position: relative;
    overflow: hidden;
    border: 2px solid #a8c9e6 !important;
    background: #fff8fa !important;
    box-shadow:
        0 3px 8px rgba(16, 41, 71, .12) !important;
    translate: none !important;
    transform: none !important;
}

/* White corner containing the green selection check. */
html body.bf-selection-page
.bf-card.bf-trip.bs-selected::before {
    content: "✓";
    position: absolute;
    top: 0;
    left: 0;
    z-index: 2;

    display: grid;
    place-items: center;

    width: 48px;
    height: 48px;
    padding: 0 7px 7px 0;

    border-bottom-right-radius: 38px;
    background: #ffffff;
    color: #43a657;

    font-family: Arial, sans-serif;
    font-size: 28px;
    font-weight: 700;
    line-height: 1;

    pointer-events: none;
}

/* Softer selected branding panel. */
html body.bf-selection-page
.bf-trip.bs-selected .bf-trip-brand,
html body.bf-selection-page
.bf-trip.bs-selected:hover .bf-trip-brand {
    background: #f5edef !important;
}

/* Keep the route strip subtle. */
html body.bf-selection-page
.bf-trip.bs-selected .bf-trip-route,
html body.bf-selection-page
.bf-trip.bs-selected:hover .bf-trip-route {
    background: #eee8e9 !important;
}

/*
 * The corner check indicates selection.
 * The selected card can still be clicked to show all trips.
 */
body.bf-selection-page
.bf-trip.bs-selected [data-trip-select] {
    display: none !important;
}

/* Keep Change trip, remove the duplicate status above the card. */
body.bf-selection-page .bs-selection-label {
    display: none;
}

body.bf-selection-page .bs-selection-tools {
    justify-content: flex-end;
    margin-bottom: 12px;
}

/* Mobile: natural summary height and existing bottom Proceed bar. */
@media (max-width: 760px) {
    body.bf-selection-page .bf-layout > .bf-summary {
        position: static;
        top: auto;
        min-height: 0;
        height: auto;
        max-height: none !important;
        overflow: visible !important;
        padding: 20px 18px;
    }

    html body.bf-selection-page
    .bf-card.bf-trip.bs-selected::before {
        width: 42px;
        height: 42px;
        font-size: 25px;
    }
}

/* Dark theme. */
html[data-user-theme="dark"]
body.bf-selection-page .bf-card.bf-trip.bs-selected,
html[data-user-theme="dark"]
body.bf-selection-page .bf-card.bf-trip.bs-selected:hover {
    background: #30282c !important;
    border-color: #8eacc8 !important;
}

html[data-user-theme="dark"]
body.bf-selection-page .bf-trip.bs-selected .bf-trip-brand,
html[data-user-theme="dark"]
body.bf-selection-page .bf-trip.bs-selected:hover .bf-trip-brand {
    background: #3b3035 !important;
}

html[data-user-theme="dark"]
body.bf-selection-page .bf-trip.bs-selected .bf-trip-route,
html[data-user-theme="dark"]
body.bf-selection-page .bf-trip.bs-selected:hover .bf-trip-route {
    background: #44373b !important;
}
</style>
<style>
/* Larger, clearer booking steps. */
html body .bf-steps {
    gap: 18px;
    padding: 20px;
}

html body .bf-steps ol {
    min-width: 0;
    gap: 16px;
    align-items: center;
}

html body .bf-steps li {
    min-width: 0;
    gap: 8px;
    color: #364152;
    font-size: 15px;
    line-height: 1.4;
}

html body .bf-steps li > strong {
    font-size: 15px;
    font-weight: 700;
}

html body .bf-steps li > span {
    flex: 0 0 32px;
    width: 32px;
    height: 32px;
    font-size: 15px;
    font-weight: 700;
}

html body .bf-steps li.current {
    color: #102947;
}

/* Back arrow inside a circle. */
html body .bf-steps > .bf-back {
    display: inline-flex;
    align-items: center;
    justify-content: flex-start;
    gap: 8px;
    min-height: 44px;
    color: #1456b8;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.4;
    text-decoration: none;
}

html body .bf-steps .bs-back-icon {
    display: block;
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
}

/* Available seats with an outlined seat icon. */
html body .bf-trip-bottom > .bs-seat-availability {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 32px;
    color: #102947;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.5;
}

html body .bs-seat-availability > svg {
    display: block;
    flex: 0 0 23px;
    width: 23px;
    height: 23px;
}

@media (min-width: 761px) and (max-width: 1100px) {
    html body .bf-steps {
        align-items: flex-start;
        gap: 14px;
        padding: 18px;
    }

    html body .bf-steps ol {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
}

@media (max-width: 760px) {
    html body .bf-steps {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 16px;
    }

    html body .bf-steps > .bf-back {
        align-self: flex-start;
        font-size: 15px;
    }

    html body .bf-steps ol {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 10px;
        width: 100%;
    }

    html body .bf-steps li {
        gap: 7px;
    }

    html body .bf-steps li > strong {
        font-size: 14px;
        font-weight: 700;
    }

    html body .bf-steps li > span {
        flex-basis: 29px;
        width: 29px;
        height: 29px;
        font-size: 14px;
    }

    html body .bf-trip-bottom > .bs-seat-availability {
        font-size: 13px;
    }
}

@media (max-width: 350px) {
    html body .bf-steps li > strong {
        font-size: 13px;
    }
}

/* Keep dark-theme text readable. */
html[data-user-theme="dark"] body .bf-steps li,
html[data-user-theme="dark"] body .bf-steps li.current,
html[data-user-theme="dark"] body .bs-seat-availability {
    color: #e5edf8;
}

html[data-user-theme="dark"] body .bf-steps > .bf-back {
    color: #94bfff;
}
</style>

<script>
(() => {
    'use strict';

    function improveBookingLabels() {
        const namespace = 'http://www.w3.org/2000/svg';

        function svg(className, markup) {
            const icon = document.createElementNS(
                namespace,
                'svg'
            );

            icon.setAttribute('viewBox', '0 0 32 32');
            icon.setAttribute('fill', 'none');
            icon.setAttribute('stroke', 'currentColor');
            icon.setAttribute('stroke-width', '1.6');
            icon.setAttribute('stroke-linecap', 'round');
            icon.setAttribute('stroke-linejoin', 'round');
            icon.setAttribute('aria-hidden', 'true');
            icon.setAttribute('focusable', 'false');

            if (className) {
                icon.setAttribute('class', className);
            }

            icon.innerHTML = markup;

            return icon;
        }

        document.querySelectorAll(
            '.bf-steps > a.bf-back'
        ).forEach(back => {
            if (back.querySelector('.bs-back-icon')) {
                return;
            }

            const icon = svg(
                'bs-back-icon',
                '<circle cx="16" cy="16" r="14.5"/>' +
                '<path d="M19 10.5 13.5 16 19 21.5"/>' +
                '<path d="M13.5 16H23"/>'
            );

            const label = document.createElement('span');
            label.textContent = 'Back';

            back.replaceChildren(icon, label);
            back.setAttribute(
                'aria-label',
                'Back to the previous booking step'
            );
        });

        document.querySelectorAll(
            '.bf-trip[data-trip-id]'
        ).forEach(card => {
            const available = Number(
                card.dataset.available
            );

            if (
                !Number.isInteger(available) ||
                available < 0
            ) {
                return;
            }

            const label = card.querySelector(
                '.bf-trip-bottom > span:first-child'
            );

            if (!label) return;

            const icon = svg(
                '',
                '<rect x="11" y="3" width="10" height="6" rx="2"/>' +
                '<path d="M10 12h12v9H10z"/>' +
                '<path d="M10 14H7v10h18V14h-3"/>' +
                '<path d="M7 24v5m18-5v5M10 29h12"/>'
            );

            const value = document.createElement('span');

            value.textContent =
                available
                + (available === 1
                    ? ' seat available'
                    : ' seats available');

            label.classList.add('bs-seat-availability');

            label.replaceChildren(icon, value);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            improveBookingLabels,
            { once: true }
        );
    } else {
        improveBookingLabels();
    }
})();
</script>