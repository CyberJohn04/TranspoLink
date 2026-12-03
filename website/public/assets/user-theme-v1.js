(() => {
    'use strict';

    const button = document.getElementById('user-theme-toggle');
    if (!button) return;

    const root = document.documentElement;
    const key = 'transpolink-user-theme';

    const update = () => {
        const dark = root.dataset.userTheme === 'dark';

        button.setAttribute('aria-pressed', String(dark));
        button.setAttribute(
            'aria-label',
            dark ? 'Switch to light mode' : 'Switch to dark mode'
        );
        button.title = dark ? 'Light mode' : 'Dark mode';
    };

    update();

    requestAnimationFrame(() => {
        document.body.classList.add('theme-ready');
    });

    button.addEventListener('click', () => {
        const next =
            root.dataset.userTheme === 'dark' ? 'light' : 'dark';

        const apply = () => {
            root.dataset.userTheme = next;

            try {
                localStorage.setItem(key, next);
            } catch (_) {}

            update();
        };

        if (
            document.startViewTransition &&
            !matchMedia('(prefers-reduced-motion: reduce)').matches
        ) {
            document.startViewTransition(apply);
        } else {
            apply();
        }
    });
})();