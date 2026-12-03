(() => {
    'use strict';

    const form = document.getElementById('auth-form');

    // Registration retains its existing behavior and appearance.
    if (!form || new URL(form.action, location.href).pathname !== '/login') {
        return;
    }

    const root = document.documentElement;
    const card = form.closest('.glass-card');

    if (!card || root.dataset.loginMotionReady) return;
    if (!('IntersectionObserver' in window)) return;

    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const desktop = matchMedia(
        '(min-width: 761px) and (hover: hover) and (pointer: fine)'
    );

    const records = [];
    const animations = new Set();
    const bus = document.querySelector('.journey-bus');
    const pill = document.querySelector('.route-pill');

    let frame = 0;
    let previousY = scrollY;
    let direction = 'down';
    let submitting = false;

    function number(name, fallback) {
        const result = parseFloat(
            getComputedStyle(root).getPropertyValue(name)
        );

        return Number.isFinite(result) ? result : fallback;
    }

    function add(selector, delay = 0, options = {}) {
        document.querySelectorAll(selector).forEach((element, index) => {
            // Respect elements intentionally hidden by mobile CSS.
            if (getComputedStyle(element).display === 'none') return;

            element.classList.add('lm-target');

            if (options.mask) element.classList.add('lm-mask');
            if (options.image) element.classList.add('lm-image');

            records.push({
                element,
                visible: true,
                timer: 0,
                delay: delay + index * number('--stagger', 80),
                bus: options.bus || false
            });
        });
    }

    function stopHint(record) {
        clearTimeout(record.timer);
        record.element.classList.remove('lm-entering');
    }

    function show(record, instant = false) {
        if (record.visible && !instant) return;

        stopHint(record);
        record.visible = true;

        record.element.style.setProperty(
            '--lm-delay',
            instant || reduced.matches ? '0ms' : `${record.delay}ms`
        );

        record.element.classList.add('is-visible');

        if (!instant && !reduced.matches) {
            record.element.classList.add('lm-entering');

            record.timer = setTimeout(
                () => stopHint(record),
                number('--reveal-dur', 800) + record.delay + 100
            );
        }
    }

    function hide(record, above) {
        stopHint(record);
        record.visible = false;

        const distance = number('--reveal-dist', 48);

        record.element.style.setProperty('--lm-delay', '0ms');
        record.element.style.setProperty(
            '--lm-y',
            `${above ? -distance * .7 : distance}px`
        );
        record.element.style.setProperty(
            '--lm-x',
            record.bus ? (above ? '30px' : '-45px') : '0px'
        );

        record.element.classList.remove('is-visible');
    }

    // Layout coordinates avoid transform-driven observer jitter.
    function box(element) {
        let top = 0;
        let current = element;

        while (current) {
            top += current.offsetTop || 0;
            current = current.offsetParent;
        }

        return {
            top: top - scrollY,
            height: element.offsetHeight
        };
    }

    function check(record, initial = false) {
        const element = record.element;

        const protectedForm = card.contains(element) &&
            (submitting || card.contains(document.activeElement));

        if (reduced.matches || protectedForm) {
            show(record, true);
            return;
        }

        const rect = box(element);
        const bottom = rect.top + rect.height;

        const pixels = Math.max(
            0,
            Math.min(bottom, innerHeight) - Math.max(rect.top, 0)
        );

        const ratio = pixels /
            Math.max(1, Math.min(rect.height, innerHeight));

        if (pixels === 0) {
            hide(record, bottom <= 0);
        } else if (initial) {
            show(record, true);
        } else if (!record.visible && ratio >= .16) {
            element.style.setProperty(
                '--lm-y',
                `${direction === 'up'
                    ? -number('--reveal-dist', 48) * .7
                    : number('--reveal-dist', 48)}px`
            );

            show(record);
        }
    }

    function update() {
        frame = 0;

        const delta = scrollY - previousY;

        if (Math.abs(delta) > 1) {
            direction = delta > 0 ? 'down' : 'up';
        }

        previousY = scrollY;
        root.dataset.scrollDir = direction;

        records.forEach(record => check(record));

        if (bus) {
            const strength = desktop.matches && !reduced.matches
                ? number('--parallax-strength', 12)
                : 0;

            const rect = box(bus);
            const progress = Math.max(-1, Math.min(1,
                (innerHeight / 2 - rect.top - rect.height / 2) /
                Math.max(innerHeight, rect.height)
            ));

            bus.style.setProperty(
                '--lm-drift',
                `${(-progress * strength).toFixed(2)}px`
            );
        }
    }

    function schedule() {
        if (!frame) frame = requestAnimationFrame(update);
    }

    function micro(element, frames, duration = 200) {
        if (!element || reduced.matches || !element.animate) return;

        // Prevent repeated clicks from stacking effects.
        animations.forEach(animation => {
            if (animation.effect?.target === element) {
                animation.cancel();
            }
        });

        const animation = element.animate(frames, {
            duration,
            easing: 'ease-out'
        });

        animations.add(animation);

        animation.finished.catch(() => {}).finally(() => {
            animations.delete(animation);
            animation.cancel();
        });
    }

    try {
        root.classList.add('js', 'login-motion');
        root.dataset.loginMotionReady = 'true';

        add('.auth-brand', 0, { image: true });
        add('.auth-header nav a', 80);

        // Preserve the original h1 text and its existing <br>.
        add('.journey-copy h1', 160, { mask: true });
        add('.journey-copy p', 240);
        add('.route-pill', 320);
        add('.cooperative-mark', 400, { image: true, mask: true });
        add('.journey-bus', 440, { image: true, bus: true });
        add('.cooperative-caption', 520);

        /*
         * Animate form contents individually.
         * The form card itself remains stationary while typing.
         */
        add('#form-title', 180);
        add('.form-intro', 260);
        add('#auth-form .field', 340);
        add('#auth-form .remember', 500);
        add('#auth-form .submit-button', 580);
        add('.account-prompt', 660);
        add('.browse-link', 740);
        add('.auth-footer', 160);

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.target === pill) {
                    pill.classList.toggle(
                        'lm-paused',
                        !entry.isIntersecting
                    );
                }
            });

            schedule();
        }, { threshold: [0, .16] });

        records.forEach(record => {
            observer.observe(record.element);

            record.element.addEventListener('transitionend', event => {
                if (event.target === record.element &&
                    event.propertyName === 'opacity') {
                    stopHint(record);
                }
            });

            record.element.addEventListener('focusin', () => {
                show(record, true);
            });
        });

        pill?.classList.add('lm-floating');

        // Establish positions without a flash of hidden content.
        records.forEach(record => {
            record.element.style.transition = 'none';
            check(record, true);
        });

        void document.body.offsetHeight;

        records.forEach(record => {
            record.element.style.removeProperty('transition');
        });

        // Protect autofocused/password-manager-focused inputs.
        if (scrollY < 10 && !reduced.matches) {
            records.forEach(record => {
                if (card.contains(record.element) &&
                    card.contains(document.activeElement)) return;

                hide(record, false);
            });

            requestAnimationFrame(() => requestAnimationFrame(schedule));
        }

        /* Existing password logic remains in auth-glass-v1.js. */
        document.querySelectorAll('.password-toggle').forEach(button => {
            button.addEventListener('click', () => {
                micro(button.querySelector('svg'), [
                    { opacity: .35, transform: 'rotate(-12deg) scale(.85)' },
                    { opacity: 1, transform: 'rotate(0deg) scale(1)' }
                ]);
            });
        });

        form.querySelector('[name="remember"]')
            ?.addEventListener('change', event => {
                if (!event.target.checked) return;

                micro(event.target, [
                    { transform: 'scale(.9)' },
                    { transform: 'scale(1.12)', offset: .6 },
                    { transform: 'scale(1)' }
                ], 250);
            });

        /*
         * Never prevent, delay or replace native form submission.
         * No changes to input values, type, validity or form action.
         */
        form.addEventListener('submit', () => {
            submitting = true;
            card.classList.add('lm-submitting');

            records.filter(record => card.contains(record.element))
                .forEach(record => show(record, true));
        });

        form.addEventListener('focusin', schedule);
        form.addEventListener('focusout', schedule);

        /*
         * Server errors remain visible immediately.
         * Animate the existing error box, never its wording.
         */
        const error = card.querySelector('.form-notice[role="alert"]');

        if (error) {
            micro(error, [
                { opacity: 0, transform: 'translateY(-8px)' },
                { opacity: 1, transform: 'translateY(0)' }
            ], reduced.matches ? 150 : 300);

            if (!reduced.matches) {
                micro(error, [
                    { transform: 'translateX(0)' },
                    { transform: 'translateX(-6px)' },
                    { transform: 'translateX(5px)' },
                    { transform: 'translateX(-3px)' },
                    { transform: 'translateX(0)' }
                ], 400);
            }
        }

        addEventListener('scroll', schedule, { passive: true });
        addEventListener('resize', schedule, { passive: true });

        addEventListener('pageshow', event => {
            submitting = false;
            card.classList.remove('lm-submitting');

            if (event.persisted) {
                records.forEach(record => check(record, true));
            }

            schedule();
        });

        reduced.addEventListener('change', () => {
            animations.forEach(animation => animation.cancel());
            records.forEach(record => {
                stopHint(record);
                check(record, true);
            });
            schedule();
        });

        desktop.addEventListener('change', schedule);
    } catch (error) {
        root.classList.remove('login-motion');
        delete root.dataset.loginMotionReady;

        records.forEach(record => {
            stopHint(record);
            record.element.classList.remove('lm-target');
        });

        console.warn('Login motion disabled:', error);
    }
})();