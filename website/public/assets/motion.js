(() => {
    'use strict';

    const body = document.body;

    if (!body.matches('.passenger-ui, .driver-ui, .admin-ui')) {
        return;
    }

    if (body.dataset.motionInitialized) return;
    body.dataset.motionInitialized = 'true';

    const root = document.documentElement;
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const themeKey = 'transpolink-user-theme';
    const toggle = document.getElementById('user-theme-toggle');

    const running = new Set();
    const counted = new WeakSet();
    const revealed = new WeakSet();

    let themeBusy = false;

    function token(name, fallback) {
        return getComputedStyle(root)
            .getPropertyValue(name).trim() || fallback;
    }

    function duration(name, fallback) {
        const value = token(name, `${fallback}ms`);
        const number = parseFloat(value);

        if (!Number.isFinite(number)) return fallback;

        return value.endsWith('ms') ? number : number * 1000;
    }

    async function animate(element, frames, options) {
        if (!element.animate) return;

        const animation = element.animate(frames, options);
        running.add(animation);

        try {
            await animation.finished;
        } catch (_) {
            // Cancellation is expected during reduced-motion changes.
        } finally {
            running.delete(animation);
            animation.cancel();
        }
    }

    /* -----------------------------------------------------
       Existing theme state and accessibility behavior
       ----------------------------------------------------- */

    function updateToggle() {
        if (!toggle) return;

        const dark = root.dataset.userTheme === 'dark';

        toggle.setAttribute('aria-pressed', String(dark));
        toggle.setAttribute(
            'aria-label',
            dark ? 'Switch to light mode' : 'Switch to dark mode'
        );

        toggle.title = dark ? 'Light mode' : 'Dark mode';
    }

    function applyTheme(theme) {
        root.dataset.userTheme = theme;

        try {
            localStorage.setItem(themeKey, theme);
        } catch (_) {}

        updateToggle();
    }

    updateToggle();
    body.classList.add('theme-ready');

    /*
     * The same number of polygon points is used in every frame.
     * Interpolating these points creates an uneven, changing edge.
     */
    function blobPolygon(x, y, radius, phase) {
        const points = [];
        const count = 64;

        for (let i = 0; i < count; i++) {
            const angle = i / count * Math.PI * 2;

            const wobble =
                1 +
                .075 * Math.sin(angle * 3 + phase) +
                .045 * Math.cos(angle * 5 - phase);

            const distance = radius * wobble;

            points.push(
                `${(x + Math.cos(angle) * distance).toFixed(2)}px ` +
                `${(y + Math.sin(angle) * distance).toFixed(2)}px`
            );
        }

        return `polygon(${points.join(',')})`;
    }

    function blobFrames(x, y) {
        const width = innerWidth;
        const height = innerHeight;

        const corner = Math.max(
            Math.hypot(x, y),
            Math.hypot(width - x, y),
            Math.hypot(x, height - y),
            Math.hypot(width - x, height - y)
        );

        // Overscan accounts for the inward parts of the wobble.
        const radius = corner * 1.3;

        return [
            { clipPath: blobPolygon(x, y, 0, 0), offset: 0 },
            {
                clipPath: blobPolygon(x, y, radius * .35, .9),
                offset: .4
            },
            {
                clipPath: blobPolygon(x, y, radius * .73, 1.8),
                offset: .75
            },
            {
                clipPath: blobPolygon(x, y, radius, 2.5),
                offset: 1
            }
        ];
    }

    async function fallbackTheme(next, frames) {
        const overlay = document.createElement('div');

        overlay.className = 'tl-motion-overlay';
        overlay.setAttribute('aria-hidden', 'true');
        overlay.style.background =
            next === 'dark' ? '#111a30' : '#e9f4ff';

        body.append(overlay);

        try {
            if (!reduced.matches) {
                await animate(overlay, frames, {
                    duration: duration('--dur-slow', 700),
                    easing: token('--ease-blob', 'ease-in-out'),
                    fill: 'both'
                });
            }

            applyTheme(next);

            await animate(
                overlay,
                [{ opacity: 1 }, { opacity: 0 }],
                { duration: 150, fill: 'both' }
            );
        } finally {
            overlay.remove();
        }
    }

    if (toggle) {
        toggle.addEventListener('click', async () => {
            if (themeBusy) return;
            themeBusy = true;

            const next =
                root.dataset.userTheme === 'dark' ? 'light' : 'dark';

            const rect = toggle.getBoundingClientRect();
            const x = rect.left + rect.width / 2;
            const y = rect.top + rect.height / 2;
            const frames = blobFrames(x, y);

            root.classList.add('tl-theme-transition');

            try {
                if (document.startViewTransition) {
                    const transition = document.startViewTransition(
                        () => applyTheme(next)
                    );

                    try {
                        await transition.ready;

                        await animate(
                            root,
                            reduced.matches
                                ? [{ opacity: 0 }, { opacity: 1 }]
                                : frames,
                            {
                                duration: reduced.matches
                                    ? 150
                                    : duration('--dur-slow', 700),
                                easing: reduced.matches
                                    ? 'ease'
                                    : token('--ease-blob', 'ease-in-out'),
                                pseudoElement: '::view-transition-new(root)',
                                fill: 'both'
                            }
                        );
                    } catch (_) {
                        transition.skipTransition();
                        applyTheme(next);
                    }

                    await transition.finished.catch(() => {});
                } else {
                    await fallbackTheme(next, frames);
                }

                if (!reduced.matches) {
                    // Existing CSS still chooses the sun/moon icon.
                    await animate(
                        toggle,
                        [
                            { transform: 'rotate(0deg) scale(1)' },
                            {
                                transform: 'rotate(90deg) scale(.86)',
                                offset: .5
                            },
                            { transform: 'rotate(180deg) scale(1)' }
                        ],
                        { duration: 350, easing: 'ease-in-out' }
                    );
                }
            } finally {
                root.classList.remove('tl-theme-transition');
                themeBusy = false;
            }
        });
    }

    /* -----------------------------------------------------
       Count-up: target only known numeric display elements.
       Original text is restored exactly at completion.
       ----------------------------------------------------- */

    function countUp(element) {
        if (reduced.matches || counted.has(element)) return;

        // Do not replace icons, nested HTML, inputs or live regions.
        if (element.children.length ||
            element.closest('[aria-live], input, select, textarea')) {
            return;
        }

        const original = element.textContent;

        const match = original.match(
            /^(\s*₱?\s*)(\d[\d,]*(?:\.\d+)?)(\s*(?:slots available)?\s*)$/
        );

        if (!match) return;

        // Numeric bus identifiers are not statistics.
        const stat = element.closest('.stat');

        if (stat && /Assigned Bus|Next Departure|Trip Status/i.test(
            stat.textContent
        )) {
            return;
        }

        const target = Number(match[2].replaceAll(',', ''));
        if (!Number.isFinite(target)) return;

        counted.add(element);

        const decimals = (match[2].split('.')[1] || '').length;
        const grouped = match[2].includes(',');
        const started = performance.now();
        const total = duration('--dur-count', 1200);

        // Preserve the real value for assistive technology.
        const previousLabel = element.getAttribute('aria-label');
        element.setAttribute('aria-label', original.trim());

        let lastWritten = original;

        function restoreLabel() {
            if (previousLabel === null) {
                element.removeAttribute('aria-label');
            } else {
                element.setAttribute('aria-label', previousLabel);
            }
        }

        function frame(now) {
            // Another script updated the data: stop immediately.
            if (!element.isConnected ||
                element.textContent !== lastWritten) {
                restoreLabel();
                return;
            }

            const progress = Math.min((now - started) / total, 1);

            if (progress === 1 || reduced.matches) {
                element.textContent = original;
                restoreLabel();
                return;
            }

            const eased = 1 - Math.pow(2, -10 * progress);
            const value = target * eased;

            const formatted = value.toLocaleString('en-US', {
                useGrouping: grouped,
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });

            lastWritten = match[1] + formatted + match[3];
            element.textContent = lastWritten;

            requestAnimationFrame(frame);
        }

        requestAnimationFrame(frame);
    }

    const counterSelector = [
        '.stat strong',
        '.fare strong',
        '.booking-card .row.muted > strong',
        '.trip-bottom > span'
    ].join(',');

    /* -----------------------------------------------------
       Reveal existing content once, as it enters the viewport.
       No permanently hidden content when JS is unavailable.
       ----------------------------------------------------- */

    const revealSelector = [
        '.topbar',
        '.hero',
        '.search',
        '.stat',
        'main .card',
        'main tbody tr'
    ].join(',');

    const elements = [...document.querySelectorAll(revealSelector)]
        .filter(element => {
            // Avoid animating an entire card and its table rows twice.
            if (element.matches('tr')) return true;

            const parent = element.parentElement;
            return !parent?.closest('.hero, .search, .stat, main .card');
        });

    async function reveal(element, delay = 0) {
        if (revealed.has(element)) return;
        revealed.add(element);

        element.classList.remove('tl-motion-wait');
        element.classList.add('tl-motion-running');

        const smallMotion = reduced.matches;

        const frames = smallMotion
            ? [{ opacity: 0 }, { opacity: 1 }]
            : [
                {
                    opacity: 0,
                    filter: `blur(${token('--motion-blur', '12px')})`,
                    transform:
                        `translateY(${token('--motion-distance', '14px')}) ` +
                        'scale(.98)'
                },
                {
                    opacity: 1,
                    filter: 'blur(0px)',
                    transform: 'translateY(0) scale(1)'
                }
            ];

        await animate(element, frames, {
            duration: smallMotion ? 150 : duration('--dur-base', 600),
            delay: smallMotion ? 0 : delay,
            easing: token('--ease-out', 'ease-out'),
            fill: 'both'
        });

        element.classList.remove('tl-motion-running');

        if (element.matches(counterSelector)) countUp(element);
        element.querySelectorAll(counterSelector).forEach(countUp);

        if (!smallMotion) {
            element.querySelectorAll('.badge, .payment-status')
                .forEach(chip => {
                    animate(
                        chip,
                        [
                            { opacity: 0, transform: 'scale(.92)' },
                            { opacity: 1, transform: 'scale(1)' }
                        ],
                        { duration: 220, easing: 'ease-out' }
                    );
                });
        }
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            const visible = entries
                .filter(entry => entry.isIntersecting)
                .sort((a, b) => {
                    const ar = a.boundingClientRect;
                    const br = b.boundingClientRect;
                    return Math.abs(ar.top - br.top) > 20
                        ? ar.top - br.top
                        : ar.left - br.left;
                });

            visible.forEach((entry, index) => {
                observer.unobserve(entry.target);

                const stagger = entry.target.matches('tr')
                    ? 40
                    : duration('--stagger', 70);

                reveal(entry.target, Math.min(index, 6) * stagger);
            });
        }, { threshold: .05 });

        elements.forEach(element => {
            element.classList.add('tl-motion-wait');
            observer.observe(element);
        });
    } else {
        elements.forEach(element => reveal(element));
    }

    /* -----------------------------------------------------
       Leaflet: observe only its SVG marker pane.
       Never transform marker paths or alter location updates.
       ----------------------------------------------------- */

    document.querySelectorAll('.live-map').forEach(map => {
        function updateMarkers() {
            map.querySelectorAll('path.leaflet-interactive')
                .forEach(marker => {
                    const recent =
                        marker.getAttribute('stroke')?.toLowerCase()
                        === '#006af5';

                    marker.classList.toggle(
                        'tl-motion-live-marker',
                        recent && !reduced.matches
                    );
                });
        }

        const observer = new MutationObserver(updateMarkers);

        observer.observe(map, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['stroke']
        });

        updateMarkers();
    });

    /* Restore visible content if the preference changes. */
    reduced.addEventListener('change', () => {
        if (!reduced.matches) return;

        running.forEach(animation => animation.cancel());

        document.querySelectorAll('.tl-motion-live-marker')
            .forEach(marker => {
                marker.classList.remove('tl-motion-live-marker');
            });
    });

    /* Back/forward cache must not restore hidden content. */
    addEventListener('pageshow', event => {
        if (!event.persisted) return;

        document.querySelectorAll('.tl-motion-wait')
            .forEach(element => reveal(element));
    });
})();