(function () {
    'use strict';

    const money = new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP'
    });
            /* Sync passenger count, summary, and departure-card actions. */
    const paxSelect = document.querySelector(
        '.bf-search select[name="pax"]'
    );

    const paxSummary = document.getElementById('bf-summary-pax');

    const departureCards = Array.from(
        document.querySelectorAll('.bf-trip[data-trip-id]')
    );

    if (paxSelect) {
        function syncPassengerCount() {
            const pax = Number(paxSelect.value);

            if (!Number.isInteger(pax) || pax < 1 || pax > 25) {
                return;
            }

            if (paxSummary) {
                paxSummary.textContent =
                    pax + (pax === 1 ? ' Passenger' : ' Passengers');
            }

            departureCards.forEach(function (card) {
                const available = Number(card.dataset.available);
                const closed = card.dataset.closed === 'true';
                const canBook = card.dataset.canBook === 'true';

                const link = card.querySelector('[data-trip-select]');
                const message = card.querySelector(
                    '[data-trip-unavailable]'
                );

                if (!link || !message) return;

                const selectable =
                    canBook &&
                    !closed &&
                    Number.isFinite(available) &&
                    available >= pax;

                const url = new URL(link.href, location.href);
                url.searchParams.set('pax', String(pax));
                link.href = url.href;

                link.hidden = !selectable;
                message.hidden = selectable;

                card.classList.toggle(
                    'bf-trip-clickable',
                    selectable
                );

                if (selectable) {
                    link.removeAttribute('aria-disabled');
                    link.removeAttribute('tabindex');
                } else {
                    link.setAttribute('aria-disabled', 'true');
                    link.setAttribute('tabindex', '-1');
                }

                if (!canBook) {
                    message.textContent =
                        'Passenger account required';
                } else if (closed) {
                    message.textContent = 'Booking closed';
                } else if (available < 1) {
                    message.textContent = 'Fully booked';
                } else {
                    message.textContent = 'Not enough slots';
                }
            });
        }

        /*
         * Capture phase prevents the existing whole-card click handler
         * from opening a trip that cannot accommodate the group.
         */
        departureCards.forEach(function (card) {
            card.addEventListener('click', function (event) {
                const link = card.querySelector('[data-trip-select]');
                if (!link || !link.hidden) return;

                if (!(event.target instanceof Element)) return;

                const control = event.target.closest(
                    'a, button, input, select, textarea, label, ' +
                    'summary, [contenteditable], [role="button"]'
                );

                // Preserve unrelated controls inside the card.
                if (control && control !== link) return;

                event.preventDefault();
                event.stopImmediatePropagation();
            }, true);
        });

        paxSelect.addEventListener('change', syncPassengerCount);

        // Restore the correct state after browser Back/Forward.
        window.addEventListener('pageshow', syncPassengerCount);

        syncPassengerCount();
    }

    /* ROUTE SWAP */

    const route = document.getElementById('bf-route');
    const swap = document.getElementById('bf-swap');

    function reverseRoute() {
        if (!route) return null;

        const current = route.selectedOptions[0];
        if (!current) return null;

        return Array.from(route.options).find(function (option) {
            return option.dataset.origin === current.dataset.destination &&
                option.dataset.destination === current.dataset.origin;
        }) || null;
    }

    function updateSwap() {
        if (swap) {
            swap.hidden = !reverseRoute();
        }
    }

    if (route && swap) {
        route.addEventListener('change', updateSwap);

        swap.addEventListener('click', function () {
            const reverse = reverseRoute();

            if (reverse) {
                route.value = reverse.value;
                route.dispatchEvent(new Event('change', {
                    bubbles: true
                }));
            }
        });

        updateSwap();
    }

    /* PASSENGER DETAILS AND FARE PREVIEW */

    const passengerForm = document.getElementById('bf-passenger-form');

    if (passengerForm) {
        const regular = Number(passengerForm.dataset.regular);
        const discount = Number(passengerForm.dataset.discount);

        const shared = document.getElementById('bf-shared-contact');
        const contacts = Array.from(
            passengerForm.querySelectorAll('.bf-contact')
        );

        function syncContacts() {
            if (!shared || !shared.checked || !contacts.length) return;

            contacts.slice(1).forEach(function (input) {
                input.value = contacts[0].value;
            });
        }

        if (shared) {
            shared.addEventListener('change', syncContacts);
        }

        if (contacts[0]) {
            contacts[0].addEventListener('input', syncContacts);
        }

        function updateFare() {
            let total = 0;

            const list = document.getElementById('bf-fare-lines');
            const totalElement = document.getElementById('bf-total');

            if (list) list.replaceChildren();

            passengerForm.querySelectorAll('.bf-passenger')
                .forEach(function (panel, index) {
                    const type = panel.querySelector('.bf-fare-type');
                    const id = panel.querySelector('.bf-discount-id');

                    const discounted = type.value !== 'regular';
                    const amount = discounted ? discount : regular;

                    id.required = discounted;
                    id.disabled = !discounted;

                    total += amount;

                    if (list) {
                        const row = document.createElement('div');
                        row.className = 'bf-price-row';

                        const label = document.createElement('span');
                        label.textContent =
                            'Passenger ' + (index + 1) + ' · ' +
                            type.options[type.selectedIndex].text
                                .split('—')[0].trim();

                        const value = document.createElement('strong');
                        value.textContent = money.format(amount);

                        row.append(label, value);
                        list.append(row);
                    }
                });

            if (totalElement) {
                totalElement.textContent = money.format(total);
            }
        }

        passengerForm.querySelectorAll('.bf-fare-type')
            .forEach(function (input) {
                input.addEventListener('change', updateFare);
            });

        passengerForm.addEventListener('submit', syncContacts);
        updateFare();
    }

    /* SEAT SELECTION */

    const seatForm = document.getElementById('bf-seat-form');

    if (seatForm) {
        const required = Number(seatForm.dataset.pax);
        const blocked = seatForm.dataset.blocked === 'true';

        const seats = Array.from(
            seatForm.querySelectorAll('input[name="seats[]"]')
        );

        const button = document.getElementById('bf-seat-submit');
        const count = document.getElementById('bf-selection-count');
        const assignments = Array.from(
            document.querySelectorAll('#bf-assignments li')
        );

        function selectedSeats() {
            return seats.filter(function (input) {
                return input.checked && !input.disabled;
            });
        }

        function refreshSelection() {
            const selected = selectedSeats();

            if (count) {
                count.textContent =
                    selected.length + ' of ' + required + ' seats selected';
            }

            assignments.forEach(function (item, index) {
                item.textContent = item.dataset.name + ' — ' +
                    (selected[index]
                        ? 'Seat ' + selected[index].value
                        : 'Select a seat');
            });

            if (button) {
                button.disabled = blocked || selected.length !== required;
            }
        }

        seats.forEach(function (input) {
            input.addEventListener('change', function () {
                if (selectedSeats().length > required) {
                    input.checked = false;

                    if (count) {
                        count.textContent =
                            'You can select only ' + required + ' seats.';
                    }

                    return;
                }

                refreshSelection();
            });
        });

        refreshSelection();
    }

    /* PAYMENT QR LOADING */

    const qr = document.getElementById('bf-payment-qr');
    const qrError = document.getElementById('bf-qr-error');

    function showQrError() {
        if (qr) qr.hidden = true;
        if (qrError) qrError.hidden = false;
    }

    if (qr) {
        qr.addEventListener('error', showQrError);

        if (qr.complete && qr.naturalWidth === 0) {
            showQrError();
        }
    }

    /* RESERVATION EXPIRY */

    const hold = document.getElementById('bf-hold');
    const paymentForm = document.getElementById('bf-payment-form');

    if (hold && paymentForm) {
        const expiry = Number(hold.dataset.expires);
        const button = paymentForm.querySelector('button[type="submit"]');

        function updateHold() {
            const remaining = Math.max(
                0,
                Math.ceil((expiry - Date.now()) / 1000)
            );

            if (remaining === 0) {
                hold.textContent =
                    'Reservation expired. Please check your booking before paying.';

                if (button) button.disabled = true;
                return;
            }

            const minutes = Math.floor(remaining / 60);
            const seconds = String(remaining % 60).padStart(2, '0');

            hold.textContent =
                'Seat reservation expires in ' +
                minutes + ':' + seconds +
                '. Payment still requires SMTC verification.';
        }

        updateHold();

        const timer = window.setInterval(function () {
            updateHold();

            if (Date.now() >= expiry) {
                window.clearInterval(timer);
            }
        }, 1000);

        window.addEventListener('pageshow', updateHold);
    }

    /*
     * Forms submit normally.
     * No preventDefault() on booking or payment submission.
     */
})();