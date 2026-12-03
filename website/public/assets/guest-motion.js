(() => {
    'use strict';

    const root = document.documentElement;
    const hero = document.getElementById('tl-hero');

    if (!document.body.classList.contains('guest-ui') || !hero) return;
    if (root.dataset.guestReplayReady) return;
    if (!('IntersectionObserver' in window)) return;

    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const desktop = matchMedia(
        '(min-width: 761px) and (hover: hover) and (pointer: fine)'
    );

    const ENTER_RATIO = 0.16;
    const records = [];
    const byElement = new Map();
    const driftItems = [];
    const sections = [];

    let observer;
    let frame = 0;
    let previousY = scrollY;
    let direction = 'down';
    let marqueeTimer;

    const ticker = document.querySelector(
        '#tl-about .about-ticker-track'
    );

    function value(name, fallback) {
        const raw = getComputedStyle(root)
            .getPropertyValue(name).trim();

        const number = parseFloat(raw);
        return Number.isFinite(number) ? number : fallback;
    }

    /*
     * One record per target.
     * Existing text nodes, links and form elements are untouched.
     */
    function add(selector, options = {}) {
        document.querySelectorAll(selector).forEach((element, index) => {
            if (byElement.has(element)) return;

            const record = {
                element,
                visible: true,
                timer: null,
                delay: (options.delay || 0) +
                    index * (options.stagger || 0),
                wave: index * (options.wave || 0)
            };

            element.classList.add('gm-target');

            if (options.mask) element.classList.add('gm-mask');
            if (options.image) element.classList.add('gm-image');
            if (options.wipe) element.classList.add('gm-wipe');
            if (options.bus) element.classList.add('gm-bus');

            records.push(record);
            byElement.set(element, record);
        });
    }

    function clearEntering(record) {
        clearTimeout(record.timer);
        record.element.classList.remove('gm-entering');
    }

    function enter(record, instant = false) {
        if (record.visible && !instant) return;

        clearEntering(record);

        const element = record.element;
        record.visible = true;

        element.style.setProperty(
            '--gm-delay',
            instant || reduced.matches ? '0ms' : `${record.delay}ms`
        );

        element.classList.add('is-visible');

        if (!instant && !reduced.matches) {
            element.classList.add('gm-entering');

            record.timer = setTimeout(() => {
                clearEntering(record);

                element.closest('.features-bus-wrap')
                    ?.classList.add('gm-landed');
            }, value('--reveal-dur', 800) + record.delay + 80);
        } else {
            element.closest('.features-bus-wrap')
                ?.classList.add('gm-landed');
        }
    }

    function reset(record, throughTop = false) {
        if (reduced.matches) {
            enter(record, true);
            return;
        }

        clearEntering(record);

        const element = record.element;
        record.visible = false;

        element.style.setProperty('--gm-delay', '0ms');

        // Exit top: lift. Exit bottom: sink.
        const distance = throughTop
            ? value('--reveal-up', -40)
            : value('--reveal-dist', 60) + record.wave;

        element.style.setProperty('--gm-entry', `${distance}px`);
        element.style.setProperty(
            '--gm-bus-x',
            throughTop ? '50px' : '-70px'
        );

        element.classList.remove('is-visible');
        element.closest('.features-bus-wrap')
            ?.classList.remove('gm-landed');
    }

    /*
     * Use the element's layout box rather than its transformed
     * visual box. This avoids observer feedback from translate/scale.
     */
    function layoutBox(element) {
        let top = 0;
        let node = element;

        while (node) {
            top += node.offsetTop || 0;
            node = node.offsetParent;
        }

        return {
            top: top - scrollY,
            height: element.offsetHeight
        };
    }

    function evaluate(record, initial = false) {
        if (reduced.matches) {
            enter(record, true);
            return;
        }

        const box = layoutBox(record.element);
        const bottom = box.top + box.height;

        const visiblePixels = Math.max(
            0,
            Math.min(bottom, innerHeight) - Math.max(box.top, 0)
        );

        // Cap denominator so very tall elements can still enter.
        const ratio = visiblePixels /
            Math.max(1, Math.min(box.height, innerHeight));

        if (visiblePixels === 0) {
            reset(record, bottom <= 0);
            return;
        }

        // Preserve partially visible content on middle-page reload.
        if (initial) {
            enter(record, true);
            return;
        }

        // Hysteresis: enter at 16%; reset only at 0%.
        if (!record.visible && ratio >= ENTER_RATIO) {
            const fromTop = direction === 'up';

            record.element.style.setProperty(
                '--gm-entry',
                `${fromTop
                    ? value('--reveal-up', -40)
                    : value('--reveal-dist', 60) + record.wave}px`
            );

            enter(record);
        }
    }

    function rateMarquee(rate) {
        if (!ticker || reduced.matches) return;

        ticker.getAnimations().forEach(animation => {
            if (typeof animation.updatePlaybackRate === 'function') {
                animation.updatePlaybackRate(rate);
            }
        });
    }

    function addDrift(selector, speed) {
        document.querySelectorAll(selector).forEach(element => {
            element.classList.add('gm-drift');
            driftItems.push({ element, speed });
        });
    }

    function update() {
        frame = 0;

        const currentY = scrollY;
        const delta = currentY - previousY;

        if (Math.abs(delta) > 1) {
            direction = delta > 0 ? 'down' : 'up';
        }

        previousY = currentY;
        root.dataset.scrollDir = direction;

        records.forEach(record => evaluate(record));

        const allowDrift = desktop.matches && !reduced.matches;
        const strength = value('--parallax-strength', 18);

        driftItems.forEach(({ element, speed }) => {
            if (!allowDrift) {
                element.style.removeProperty('--gm-drift-y');
                return;
            }

            const section = element.closest('section') || element;
            const rect = section.getBoundingClientRect();

            if (rect.bottom <= 0 || rect.top >= innerHeight) return;

            const progress = Math.max(-1, Math.min(1,
                (innerHeight / 2 - (rect.top + rect.height / 2)) /
                Math.max(innerHeight, rect.height)
            ));

            element.style.setProperty(
                '--gm-drift-y',
                `${(-progress * strength * speed).toFixed(2)}px`
            );
        });

        if (desktop.matches && !reduced.matches && delta) {
            rateMarquee(1 + Math.min(Math.abs(delta) / 250, .35));

            clearTimeout(marqueeTimer);
            marqueeTimer = setTimeout(() => rateMarquee(1), 160);
        }
    }

    function schedule() {
        if (!frame) frame = requestAnimationFrame(update);
    }

    function initializePositions() {
        previousY = scrollY;
        records.forEach(record => evaluate(record, true));
        schedule();
    }

    try {
        root.classList.add('js', 'guest-motion');
        root.dataset.guestReplayReady = 'true';
        root.dataset.scrollDir = direction;

        const stagger = value('--stagger', 100);

        /* A — HERO */
        add('#tl-hero .tl-header');
        add('#tl-hero .tl-label', { delay: 100 });

        add('#tl-hero .tl-title > span', {
            mask: true,
            delay: 160,
            stagger: 120
        });

        add('#tl-hero .tl-tracking', { delay: 360 });
        add('#tl-hero .tl-search', { delay: 450 });
        add('#tl-hero .tl-bottom-copy', { delay: 550 });
        add('#tl-hero .tl-orb-position', { delay: 350 });
        add('#tl-hero .tl-advisory-position', { delay: 450 });

        /* B — MARQUEE */
        add('#tl-about .about-bus', { image: true, bus: true });
        add('#tl-about .about-stripes', { wipe: true });

        /* C — ABOUT */
        add('#tl-about .about-headline > .line', {
            mask: true,
            stagger: 120
        });

        add('#tl-about .about-eyebrow', { delay: 100 });
        add('#tl-about .about-copy p:last-child', { delay: 200 });

        /* D — LARGE BUS */
        add('#tl-features .features-title > .title-line', {
            mask: true,
            stagger: 120
        });

        add('#tl-features .features-bus', {
            image: true,
            mask: true
        });

        /* E — FEATURE CARDS */
        add('#tl-features .feature-card', {
            stagger,
            wave: 6
        });

        /* F — FOOTER */
        add('.guest-ui .footer-logo', { image: true });
        add('.guest-ui .footer-brand-name', { delay: 80 });
        add('.guest-ui .footer-description', { delay: 160 });
        add('.guest-ui .footer-slogan', { mask: true });
        add('.guest-ui .feedback-button', { delay: 200 });
        add('.guest-ui .footer-rule', { wipe: true });
        add('.guest-ui .footer-small-rule', { wipe: true });

        add('.guest-ui .footer-column h3', { stagger: 100 });
        add('.guest-ui .footer-column a', { stagger: 60 });

        add('.guest-ui .footer-scenery', {
            image: true,
            mask: true
        });

        add('.guest-ui .footer-bottom', { delay: 100 });

        // Separate wrappers prevent reveal/parallax conflicts.
        addDrift('#tl-hero .tl-copy', 1);
        addDrift('#tl-features .features-bus-wrap', .45);

        /*
         * One shared observer for reveal targets AND section loops.
         * It remains active for the lifetime of the page.
         */
        observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (byElement.has(entry.target)) {
                    schedule();
                    return;
                }

                entry.target.classList.toggle(
                    'gm-offscreen',
                    !entry.isIntersecting
                );
            });
        }, {
            threshold: [0, ENTER_RATIO]
        });

        records.forEach(record => {
            observer.observe(record.element);

            record.element.addEventListener('transitionend', event => {
                if (event.target === record.element &&
                    event.propertyName === 'opacity') {
                    clearEntering(record);
                }
            });

            // Keyboard focus must always reveal interactive content.
            record.element.addEventListener('focusin', () => {
                enter(record, true);
            });
        });

        document.querySelectorAll(
            '#tl-hero, #tl-about, #tl-features, #tl-footer'
        ).forEach(section => {
            sections.push(section);
            observer.observe(section);
        });

        /*
         * Set initial off-screen states before the next paint.
         * Mid-page refresh keeps visible content readable.
         */
        records.forEach(record => {
            record.element.style.transition = 'none';
            evaluate(record, true);
        });

        // Commit initial states, then enable transitions.
        void document.body.offsetHeight;

        records.forEach(record => {
            record.element.style.removeProperty('transition');
        });

        // At the top, replay the hero entrance on initial load.
        if (scrollY < 10 && !reduced.matches) {
            records.filter(record => hero.contains(record.element))
                .forEach(record => reset(record, false));

            requestAnimationFrame(() => {
                requestAnimationFrame(schedule);
            });
        }

        addEventListener('scroll', schedule, { passive: true });
        addEventListener('resize', schedule, { passive: true });
        addEventListener('load', initializePositions, { once: true });

        addEventListener('pageshow', event => {
            if (event.persisted) initializePositions();
        });

        reduced.addEventListener('change', () => {
            records.forEach(record => clearEntering(record));
            initializePositions();
        });

        desktop.addEventListener('change', schedule);
        schedule();
    } catch (error) {
        // Progressive enhancement: fail visibly.
        root.classList.remove('guest-motion');
        delete root.dataset.guestReplayReady;

        records.forEach(record => {
            clearEntering(record);
            record.element.classList.remove(
                'gm-target', 'gm-entering', 'is-visible'
            );
        });

        console.warn('Guest replay disabled:', error);
    }
})();