import { qs, qsa, prefersReducedMotion } from './core/dom.js';

function initHeader() {
    const header = qs('[data-site-header]');
    if (!header) return;
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

function initMenu() {
    const menuBtn = qs('[data-menu-toggle]');
    const menu = qs('[data-mobile-menu]');
    if (!menuBtn || !menu) return;

    const setOpen = (open) => {
        menu.hidden = !open;
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    menuBtn.addEventListener('click', () => setOpen(menu.hidden));
    qsa('[data-mobile-link]', menu).forEach((link) => link.addEventListener('click', () => setOpen(false)));
    window.addEventListener('resize', () => {
        if (window.innerWidth > 980) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hidden) {
            setOpen(false);
            menuBtn.focus();
        }
    });
}

function initLocaleLink() {
    const localeLink = qs('[data-locale-link]');
    if (!localeLink) return;
    localeLink.addEventListener('click', () => {
        const hash = window.location.hash.replace(/^#/, '');
        try {
            const url = new URL(localeLink.href, window.location.href);
            if (hash) url.searchParams.set('fragment', hash);
            else url.searchParams.delete('fragment');
            localeLink.href = url.toString();
        } catch (e) { /* keep plain link */ }
    });
}

function initActiveNav() {
    const navLinks = qsa('[data-nav-link]');
    const sections = qsa('main [data-section]');
    if (!navLinks.length || !sections.length || !('IntersectionObserver' in window)) return;

    const setActive = (id) => {
        navLinks.forEach((link) => {
            const match = (link.getAttribute('href') || '').endsWith(`#${id}`);
            link.classList.toggle('is-active', match);
            if (match) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) setActive(entry.target.id);
            });
        },
        { rootMargin: '-45% 0px -50% 0px', threshold: 0 },
    );
    sections.forEach((section) => observer.observe(section));
}

function revealNodes(nodes) {
    nodes.forEach((node) => node.classList.add('is-visible'));
}

function initReveal() {
    const nodes = qsa('.reveal');
    if (!nodes.length) return;

    if (prefersReducedMotion()) {
        revealNodes(nodes);
        return;
    }

    // Reveal anything on screen or already scrolled past so anchor jumps and
    // fast scrolling never leave content hidden.
    const check = () => {
        const limit = window.innerHeight * 0.94;
        nodes.forEach((node) => {
            if (node.classList.contains('is-visible')) return;
            const rect = node.getBoundingClientRect();
            if (rect.top < limit) node.classList.add('is-visible');
        });
    };

    let ticking = false;
    const onScroll = () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            ticking = false;
            check();
        });
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    requestAnimationFrame(check);
    window.setTimeout(check, 140);
}

function initTabs() {
    const tabs = qsa('[data-tab]');
    const panels = qsa('[data-panel]');
    if (!tabs.length || !panels.length) return;

    const select = (key, focus) => {
        tabs.forEach((tab) => {
            const active = tab.dataset.tab === key;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.tabIndex = active ? 0 : -1;
            if (active && focus) tab.focus();
        });
        panels.forEach((panel) => {
            const show = panel.dataset.panel === key;
            panel.hidden = !show;
            if (show) revealNodes(qsa('.reveal', panel).filter((n) => !n.closest('[hidden]')));
        });
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => select(tab.dataset.tab, false));
        tab.addEventListener('keydown', (event) => {
            const keys = ['ArrowRight', 'ArrowLeft', 'Home', 'End'];
            if (!keys.includes(event.key)) return;
            event.preventDefault();
            let next = index;
            if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
            if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
            if (event.key === 'Home') next = 0;
            if (event.key === 'End') next = tabs.length - 1;
            select(tabs[next].dataset.tab, true);
        });
    });

    // "See certificates" links open the certificate tab and scroll to it.
    qsa('[data-open-filter]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            select(link.dataset.openFilter, false);
            qs('#projects')?.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth', block: 'start' });
        });
    });
}

function initCertificatesToggle() {
    const toggle = qs('[data-certs-toggle]');
    const grid = qs('[data-certs-grid]');
    if (!toggle || !grid) return;

    const extras = qsa('[data-extra="true"]', grid);
    if (!extras.length) return;

    const openLabel = qs('[data-certs-toggle-open]', toggle);
    const closeLabel = qs('[data-certs-toggle-close]', toggle);

    toggle.addEventListener('click', () => {
        const expanded = toggle.getAttribute('aria-expanded') === 'true';
        const next = !expanded;

        extras.forEach((card) => {
            card.hidden = !next;
            if (next) card.classList.add('is-visible');
        });

        toggle.setAttribute('aria-expanded', next ? 'true' : 'false');
        if (openLabel) openLabel.hidden = next;
        if (closeLabel) closeLabel.hidden = !next;

        if (!next) {
            toggle.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth', block: 'center' });
        }
    });
}

function boot() {
    initHeader();
    initMenu();
    initLocaleLink();
    initActiveNav();
    initReveal();
    initTabs();
    initCertificatesToggle();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
