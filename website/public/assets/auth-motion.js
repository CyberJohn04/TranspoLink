/*
 * TranspoLink shared authentication motion.
 *
 * Runs on /login and /register.
 * Does not change input values, password types, validation,
 * submission, routes, or existing password-toggle handlers.
 */
(() => {
    'use strict';

    const root = document.documentElement;
    const form = document.getElementById('auth-form');

    if (!form || root.dataset.authMotionReady) return;

    const pathname = new URL(form.action, location.href)
        .pathname.replace(/\/+$/, '');

    if (!['/login', '/register'].includes(pathname)) return;

    const card = form.closest('.glass-card');

    if (!card || !('IntersectionObserver' in window)) return;

    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const desktop = matchMedia(
        '(min-width: 761px) and (hover: hover) and (pointer: fine)'
    );

    const bus = document.querySelector('.journey-bus');
    const pill = document.querySelector('.route-pill');

    const records = [];
    const lookup = new Map();
    const microAnimations = new Map();

    let active = true;
    let frame = 0;
    let previousY = scrollY;
    let direction = 'down';
    let submitting = false;
    let transitioning = false;
    let observer;
    let resizeObserver;

    function token(name, fallback) {
        const value = parseFloat(
            getComputedStyle(root).getPropertyValue(name)
        );

        return Number.isFinite(value) ? value : fallback;
    }

    function isFormProtected() {
        return submitting || card.contains(document.activeElement);
    }

    /*
     * Layout coordinates do not include our animated transforms.
     * This avoids visibility thresholds oscillating during reveals.
     */
    function geometry(element) {
        let top = 0;
        let node = element;

        while (node) {
            top += node.offsetTop;

            const parent = node.offsetParent;

            if (parent) top += parent.clientTop;
            node = parent;
        }

        const height = element.offsetHeight;
        const viewportTop = top - scrollY;

        return {
            top: viewportTop,
            bottom: viewportTop + height,
            height
        };
    }

    function visibility(element) {
        if (!element.getClientRects().length) {
            return { pixels: 0, ratio: 0, above: false };
        }

        const rect = geometry(element);

        const pixels = Math.max(
            0,
            Math.min(rect.bottom, innerHeight) - Math.max(rect.top, 0)
        );

        return {
            pixels,
            ratio: pixels / Math.max(1, Math.min(rect.height, innerHeight)),
            above: rect.bottom <= 0
        };
    }

    function clearHint(record) {
        clearTimeout(record.timer);
        record.element.classList.remove('am-entering');
    }

    function cancelMicro(element) {
        const animation = microAnimations.get(element);

        if (animation) {
            animation.cancel();
            microAnimations.delete(element);
        }
    }

    function micro(element, keyframes, duration = 200, delay = 0) {
        if (!element || !element.animate || reduced.matches) return;

        cancelMicro(element);

        const animation = element.animate(keyframes, {
            duration,
            delay,
            easing: 'cubic-bezier(.22, 1, .36, 1)',
            fill: 'none'
        });

        microAnimations.set(element, animation);

        animation.finished.catch(() => {}).finally(() => {
            if (microAnimations.get(element) === animation) {
                microAnimations.delete(element);
            }
        });
    }

    function shake(element) {
        micro(element, [
            { transform: 'translateX(0)' },
            { transform: 'translateX(-5px)' },
            { transform: 'translateX(4px)' },
            { transform: 'translateX(-2px)' },
            { transform: 'translateX(0)' }
        ], 350);
    }

    function routeDetails(delay) {
        pill?.querySelectorAll('.pin').forEach((pin, index) => {
            // Animate scale, retaining the pin's existing rotation.
            micro(pin, [
                { scale: '.85' },
                { scale: '1.12', offset: .65 },
                { scale: '1' }
            ], 300, delay + index * 75);
        });

        micro(pill?.querySelector('.route-arrow'), [
            { transform: 'translateX(0)' },
            { transform: 'translateX(3px)' },
            { transform: 'translateX(-2px)' },
            { transform: 'translateX(0)' }
        ], 400, delay + 150);
    }

    function reveal(record, instant = false, delay = 0) {
        const element = record.element;

        if (record.visible && !instant) return;

        clearHint(record);
        record.visible = true;

        element.style.setProperty('--am-delay', `${delay}ms`);
        element.classList.toggle('am-instant', instant);
        element.classList.add('am-visible');

        if (instant || reduced.matches) return;

        element.classList.add('am-entering');

        record.timer = setTimeout(
            () => clearHint(record),
            token('--reveal-dur', 800) + delay + 100
        );

        if (element === pill) {
            routeDetails(delay + token('--reveal-dur', 800));
        }
    }

    function conceal(record, above) {
        if (!record.visible) return;

        const element = record.element;

        clearHint(record);
        record.visible = false;

        element.classList.remove('am-instant');
        element.style.setProperty('--am-delay', '0ms');
        element.style.setProperty(
            '--am-y',
            `${above
                ? token('--reveal-up', -40)
                : token('--reveal-dist', 48)}px`
        );

        element.style.setProperty(
            '--am-x',
            record.bus ? (above ? '20px' : '-40px') : '0px'
        );

        element.classList.remove('am-visible');

        if (element === pill) {
            pill.querySelectorAll('.pin, .route-arrow')
                .forEach(cancelMicro);
        }
    }

    function add(element, options = {}) {
        if (!element || lookup.has(element)) return;

        const record = {
            element,
            visible: true,
            timer: 0,
            bus: Boolean(options.bus),
            delay: options.delay || 0
        };

        element.classList.add('am-target', 'am-visible');

        if (options.soft) element.classList.add('am-soft');
        if (options.mask) element.classList.add('am-mask');

        if (options.image) {
            element.style.setProperty('--am-start-scale', '.94');
        }

        records.push(record);
        lookup.set(element, record);
    }

    function addOne(selector, options = {}) {
        add(document.querySelector(selector), options);
    }

    /*
     * Refresh current positions, with hysteresis:
     * reveal at 16%; reset only when fully outside.
     */
    function update(initial = false) {
        frame = 0;

        if (!active) return;

        const delta = scrollY - previousY;

        if (Math.abs(delta) > 1) {
            direction = delta > 0 ? 'down' : 'up';
        }

        previousY = scrollY;
        root.dataset.scrollDir = direction;

        const protectedForm = isFormProtected();
        let batch = 0;

        records.forEach(record => {
            const element = record.element;
            const state = visibility(element);

            const protectedTarget =
                protectedForm && (element === card || card.contains(element));

            if (reduced.matches || protectedTarget || transitioning) {
                reveal(record, true);
                return;
            }

            if (state.pixels === 0) {
                conceal(record, state.above);
                return;
            }

            /*
             * On history restoration or refresh mid-page,
             * keep currently visible content visible immediately.
             */
            if (initial) {
                reveal(record, true);
                return;
            }

            if (!record.visible && state.ratio >= .16) {
                const delay = Math.min(batch++ * token('--stagger', 75), 300);

                reveal(record, false, delay);
            }
        });

        const pillVisible = pill && visibility(pill).pixels > 0;

        pill?.classList.toggle(
            'am-loop-running',
            Boolean(pillVisible) &&
                !reduced.matches &&
                !document.hidden &&
                !protectedForm
        );

        if (bus) {
            const strength =
                desktop.matches &&
                !reduced.matches &&
                !protectedForm &&
                !transitioning
                    ? token('--parallax-strength', 12)
                    : 0;

            const rect = geometry(bus);

            const progress = Math.max(-1, Math.min(1,
                (innerHeight / 2 - rect.top - rect.height / 2) /
                Math.max(innerHeight, rect.height)
            ));

            bus.style.setProperty(
                '--am-drift',
                `${(-progress * strength).toFixed(2)}px`
            );
        }
    }

    function schedule() {
        if (active && !frame) {
            frame = requestAnimationFrame(() => update());
        }
    }

    function invalid(input) {
        return input.getAttribute('aria-invalid') === 'true' ||
            input.classList.contains('is-invalid') ||
            input.classList.contains('error') ||
            Boolean(input.willValidate && !input.validity.valid);
    }

    function animateInvalid(input) {
        const target = input.closest('.input-shell') || input;
        shake(target);
    }

    /*
     * This checks existing browser/server validity only.
     * No password comparison or new validation rules are introduced.
     */
    function bindFormEffects() {
        form.querySelectorAll('input').forEach(input => {
            input.addEventListener('blur', () => {
                if (invalid(input)) animateInvalid(input);
            });
        });

        form.addEventListener('invalid', event => {
            animateInvalid(event.target);
            schedule();
        }, true);

        document.querySelectorAll('.password-toggle').forEach(button => {
            button.addEventListener('click', () => {
                micro(button.querySelector('svg'), [
                    {
                        opacity: .4,
                        transform: 'rotate(-12deg) scale(.88)'
                    },
                    {
                        opacity: 1,
                        transform: 'rotate(0deg) scale(1)'
                    }
                ]);
            });
        });

        form.querySelector('[name="remember"]')
            ?.addEventListener('change', event => {
                if (!event.target.checked) return;

                micro(event.target, [
                    { scale: '.9' },
                    { scale: '1.1', offset: .65 },
                    { scale: '1' }
                ], 250);
            });

        form.addEventListener('focusin', () => {
            // Synchronous reveal before keyboard/browser auto-scroll.
            records.forEach(record => {
                if (record.element === card ||
                    card.contains(record.element)) {
                    reveal(record, true);
                }
            });

            schedule();
        });

        form.addEventListener('focusout', schedule);

        /*
         * Native submission proceeds immediately.
         * No preventDefault, fetch, timeout or disabling the button.
         */
        form.addEventListener('submit', () => {
            submitting = true;
            card.classList.add('am-submitting');

            records.forEach(record => {
                if (record.element === card ||
                    card.contains(record.element)) {
                    reveal(record, true);
                }
            });
        });
    }

    function animateNotices() {
        card.querySelectorAll('.form-notice').forEach(notice => {
            micro(notice, [
                { opacity: .3, transform: 'translateY(-8px)' },
                { opacity: 1, transform: 'translateY(0)' }
            ], 300);
        });

        if (card.querySelector('.form-notice[role="alert"]')) {
            // Different target, so it does not cancel the banner reveal.
            shake(card);
        }
    }

    function handleTransition(event) {
        if (!event.viewTransition) return;

        transitioning = true;
        records.forEach(record => reveal(record, true));

        event.viewTransition.finished.catch(() => {}).finally(() => {
            transitioning = false;
            update(true);
        });
    }

    try {
        const stagger = 75;

        addOne('.auth-brand', { image: true, delay: 0 });

        document.querySelectorAll('.auth-header nav a')
            .forEach((element, index) => {
                add(element, { delay: 80 + index * 80 });
            });

        addOne('.journey-copy h1', {
            soft: true, mask: true, delay: 160
        });

        addOne('.journey-copy p', { soft: true, delay: 240 });
        addOne('.route-pill', { delay: 320 });

        addOne('.cooperative-mark', {
            image: true, mask: true, delay: 400
        });

        addOne('.journey-bus', {
            image: true, bus: true, delay: 440
        });

        addOne('.cooperative-caption', { delay: 500 });
        add(card, { delay: 120 });

        /*
         * DOM order automatically handles:
         * name, mobile, email, password, password hint,
         * confirmation, checkbox (Login), submit button.
         */
        const cardItems = [
            card.querySelector('#form-title'),
            card.querySelector('.form-intro'),
            ...form.querySelectorAll(
                '.field, .password-help, .remember, .submit-button'
            ),
            card.querySelector('.account-prompt'),
            card.querySelector('.browse-link')
        ].filter(Boolean);

        cardItems.forEach((element, index) => {
            add(element, {
                delay: 180 + Math.min(index, 6) * stagger
            });
        });

        addOne('.auth-footer', { delay: 180 });

        /*
         * ONE reveal observer; kept active for the page lifetime.
         * Scroll rAF supplements it with stable layout measurements.
         */
        observer = new IntersectionObserver(schedule, {
            threshold: [0, .16]
        });

        records.forEach(record => {
            observer.observe(record.element);

            record.element.addEventListener('transitionend', event => {
                if (event.target === record.element &&
                    event.propertyName === 'opacity') {
                    clearHint(record);
                }
            });
        });

        /*
         * Handles image/font/layout changes, including mobile rotation.
         * ResizeObserver is optional and is not a reveal observer.
         */
        if ('ResizeObserver' in window) {
            resizeObserver = new ResizeObserver(schedule);
            const page = document.querySelector('.auth-page');
            if (page) resizeObserver.observe(page);
        }

        bindFormEffects();

        addEventListener('scroll', schedule, { passive: true });
        addEventListener('resize', schedule, { passive: true });
        visualViewport?.addEventListener('resize', schedule, { passive: true });
        document.addEventListener('visibilitychange', schedule);

        addEventListener('pageshow', event => {
            submitting = false;
            card.classList.remove('am-submitting');

            if (event.persisted) {
                microAnimations.forEach(animation => animation.cancel());
                microAnimations.clear();
                update(true);
            } else {
                schedule();
            }
        });

        addEventListener('pagereveal', handleTransition);
        addEventListener('pageswap', handleTransition);

        reduced.addEventListener('change', () => {
            microAnimations.forEach(animation => animation.cancel());
            microAnimations.clear();
            records.forEach(clearHint);
            update(true);
        });

        desktop.addEventListener('change', schedule);
        document.fonts?.ready.then(schedule);

        root.dataset.authMotionReady = 'true';
        root.classList.add('js', 'auth-motion');

        /*
         * Prepare initial states synchronously.
         * Hidden states activate only after JS setup succeeds.
         */
        const freshEntrance = scrollY < 10 &&
            !reduced.matches &&
            !root.dataset.authSwap &&
            !isFormProtected();

        records.forEach(record => {
            record.element.classList.add('am-instant');

            const state = visibility(record.element);

            if (freshEntrance || state.pixels === 0) {
                conceal(record, state.above);
                record.element.classList.add('am-instant');
            }
        });

        void document.body.offsetHeight;

        if (freshEntrance) {
            records.forEach(record => {
                if (visibility(record.element).ratio >= .16) {
                    reveal(record, false, record.delay);
                }
            });
        } else {
            update(true);
        }

        animateNotices();
        schedule();
    } catch (error) {
        /*
         * Fail open: existing content and form remain usable.
         * Existing auth JS continues to own password visibility.
         */
        active = false;
        cancelAnimationFrame(frame);
        root.classList.remove('auth-motion');
        delete root.dataset.authMotionReady;

        records.forEach(record => {
            clearHint(record);
            record.element.classList.remove(
                'am-target', 'am-visible', 'am-entering', 'am-instant'
            );
        });

        microAnimations.forEach(animation => animation.cancel());

        console.warn('Authentication motion disabled:', error);
    }
})();