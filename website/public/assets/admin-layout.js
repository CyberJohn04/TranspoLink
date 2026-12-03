/* TranspoLink Admin layout
 * Shared sidebar/header across Admin pages.
 * Dashboard card arrangement applies only to Overview.
 */
(() => {
    'use strict';

    const body = document.body;

    if (!body || !body.classList.contains('admin-ui')) return;
    if (body.dataset.adminLayoutReady === 'true') return;

    const topbar = body.querySelector(':scope > .topbar');
    const shell = body.querySelector(':scope > .shell.with-sidebar');

    if (!topbar || !shell) return;

    const nav = shell.querySelector(':scope > .navigation.nav-admin');
    const main = shell.querySelector(':scope > main');

    if (!nav || !main) return;

    function pathname(url) {
        try {
            return new URL(url, window.location.href)
                .pathname.replace(/\/+$/, '') || '/';
        } catch {
            return '';
        }
    }

    const brand = topbar.querySelector(':scope > .brand');
    const controls = topbar.querySelector(':scope > .header-right');

    const logout = controls
        ? Array.from(controls.querySelectorAll(':scope > form'))
            .find(form => pathname(form.action) === '/logout')
        : null;

    if (!brand || !controls || !logout) return;

    const selectedLink =
        nav.querySelector('a.selected') ||
        Array.from(nav.querySelectorAll('a[href]')).find(
            link => pathname(link.href) === pathname(window.location.href)
        );

    const isOverview = selectedLink
        ? pathname(selectedLink.href) === '/dashboard'
        : pathname(window.location.href) === '/dashboard';

    /*
     * Use the existing navigation label.
     * On pages outside the main navigation, use their existing heading.
     */
    const selectedLabel = selectedLink
        ?.querySelector('.nav-long')
        ?.textContent.trim();

    const headingLabel = main.querySelector('h1')?.textContent.trim();

    const pageLabel = selectedLabel || headingLabel || 'Dashboard';

    /*
     * Overview elements are optional.
     * Their absence must not block the shared sidebar/header.
     */
    const hero = main.querySelector(':scope > .hero');
    const heroCopy = hero?.querySelector(':scope > div:first-child');
    const stats = main.querySelector(':scope > .stats');
    const actions = main.querySelector(':scope > .actions');
    const panels = main.querySelector(':scope > .grid.two');

    const cards = panels
        ? Array.from(panels.children).filter(
            element => element.classList.contains('card')
        )
        : [];

    const arrangeOverview = Boolean(
        isOverview &&
        heroCopy &&
        stats &&
        actions &&
        panels &&
        cards.length === 4
    );

    const desktop = window.matchMedia('(min-width: 1101px)');
    let enabled = false;

    /*
     * Mark original positions so tablet/mobile can restore
     * the original elements without cloning them.
     */
    function remember(element, label) {
        const marker = document.createComment(label);
        element.before(marker);

        return { element, marker };
    }

    function restore(slot) {
        if (slot?.marker.parentNode) {
            slot.marker.after(slot.element);
        }
    }

    const slots = {
        brand: remember(brand, 'Original Admin brand position'),
        nav: remember(nav, 'Original Admin navigation position'),
        logout: remember(logout, 'Original Admin logout position')
    };

    const actionSlot = arrangeOverview
        ? remember(actions, 'Original Overview actions position')
        : null;

    const cardSlots = arrangeOverview
        ? cards.map((card, index) =>
            remember(card, `Original Overview card ${index + 1}`)
        )
        : [];

    const sidebar = document.createElement('div');
    sidebar.className = 'admin-layout-sidebar';

    const leftColumn = document.createElement('div');
    leftColumn.className = 'admin-layout-column';

    const rightColumn = document.createElement('div');
    rightColumn.className = 'admin-layout-column';

    /*
     * Shared header breadcrumb:
     * Dashboard / current navigation label
     */
    const breadcrumb = document.createElement('nav');
    breadcrumb.className = 'admin-layout-breadcrumb';
    breadcrumb.setAttribute('aria-label', 'Breadcrumb');

    const dashboardLink = document.createElement('a');
    dashboardLink.href = '/dashboard';
    dashboardLink.textContent = 'Dashboard';

    const separator = document.createElement('span');
    separator.textContent = '/';
    separator.setAttribute('aria-hidden', 'true');

    const currentPage = document.createElement('span');
    currentPage.textContent = pageLabel;
    currentPage.setAttribute('aria-current', 'page');

    breadcrumb.append(dashboardLink, separator, currentPage);

    function notifyResize() {
        window.requestAnimationFrame(() => {
            window.dispatchEvent(new Event('resize'));
        });
    }

    function restoreFocus(element) {
        if (
            element &&
            element !== body &&
            element.isConnected &&
            document.activeElement !== element &&
            typeof element.focus === 'function'
        ) {
            element.focus({ preventScroll: true });
        }
    }

    function enable() {
        if (enabled) return;

        const focused = document.activeElement;

        try {
            /*
             * Shared shell: applies to every Admin page.
             * Move existing elements so their listeners and forms remain.
             */
            body.insertBefore(sidebar, topbar);
            sidebar.append(brand, nav, logout);
            topbar.insertBefore(breadcrumb, controls);

            /*
             * Only Overview receives the dashboard card arrangement.
             */
            if (arrangeOverview) {
                heroCopy.append(actions);

                leftColumn.append(cards[0], cards[3]);
                rightColumn.append(cards[1], cards[2]);

                panels.append(leftColumn, rightColumn);

                stats.classList.add('admin-layout-stats');
                panels.classList.add('admin-layout-panels');
                actions.classList.add('admin-layout-actions');
            }

            /*
             * Retain the existing CSS hook.
             * Despite its name, it now enables the shared Admin shell.
             */
            body.classList.add('admin-overview-layout');

            enabled = true;

            restoreFocus(focused);
            notifyResize();
        } catch (error) {
            disable();
            console.warn('Admin layout could not be applied:', error);
        }
    }

    function disable() {
        const focused = document.activeElement;

        restore(slots.brand);
        restore(slots.nav);
        restore(slots.logout);

        if (arrangeOverview) {
            restore(actionSlot);
            cardSlots.forEach(restore);

            stats.classList.remove('admin-layout-stats');
            panels.classList.remove('admin-layout-panels');
            actions.classList.remove('admin-layout-actions');
        }

        leftColumn.remove();
        rightColumn.remove();
        breadcrumb.remove();
        sidebar.remove();

        body.classList.remove('admin-overview-layout');

        enabled = false;

        restoreFocus(focused);
        notifyResize();
    }

    function syncLayout() {
        if (desktop.matches) {
            enable();
        } else if (enabled) {
            disable();
        }
    }

    body.dataset.adminLayoutReady = 'true';

    desktop.addEventListener('change', syncLayout);

    window.addEventListener('pageshow', () => {
        syncLayout();
        notifyResize();
    });

    syncLayout();
})();
